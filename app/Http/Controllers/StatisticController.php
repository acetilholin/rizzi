<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StatisticController extends Controller
{
    public $days = 30;

    public function index()
    {
        return view('auth.statistics');
    }

    /**
     * Visitors per day from the GA4 Data API (the old Universal Analytics API is shut down).
     */
    function interval(Request $request)
    {
        $from = date('Y-m-d', strtotime($request->datefrom));
        $to = date('Y-m-d', strtotime($request->dateto));

        $report = $this->ga4Report([
            'dateRanges' => [['startDate' => $from, 'endDate' => $to]],
            'dimensions' => [['name' => 'date']],
            'metrics' => [['name' => 'activeUsers']],
            'orderBys' => [['dimension' => ['dimensionName' => 'date']]],
            'limit' => 1000,
        ]);

        // GA4 returns only days with data: fill the gaps with 0
        $perDay = [];
        foreach ($report['rows'] ?? [] as $row) {
            $perDay[$row['dimensionValues'][0]['value']] = (int) $row['metricValues'][0]['value'];
        }

        $visitors = [];
        $dates = [];
        $totalVisitors = 0;
        for ($day = strtotime($from); $day <= strtotime($to); $day = strtotime('+1 day', $day)) {
            $count = $perDay[date('Ymd', $day)] ?? 0;
            $visitors[] = $count;
            $dates[] = date('d.m', $day);
            $totalVisitors += $count;
        }

        $days = max(count($visitors), 1);

        return [
            'visitors' => $visitors,
            'avg' => round($totalVisitors / $days, 1),
            'totalVisitors' => $totalVisitors,
            'dates' => $dates,
            'days' => $days
        ];
    }

    /**
     * Visitors on the site right now (GA4 realtime report), with their country and city.
     */
    function live(Request $request)
    {
        $body = [
            'dimensions' => [['name' => 'country'], ['name' => 'city']],
            'metrics' => [['name' => 'activeUsers']],
            'limit' => 100,
        ];

        // GA4 realtime covers the last 30 minutes by default; ?minutes=5 narrows it
        $minutes = (int) $request->query('minutes', 30);
        if ($minutes > 0 && $minutes < 30) {
            $body['minuteRanges'] = [['startMinutesAgo' => $minutes - 1, 'endMinutesAgo' => 0]];
        }

        $report = $this->ga4Report($body, 'runRealtimeReport');

        $total = 0;
        $locations = [];
        foreach ($report['rows'] ?? [] as $row) {
            $users = (int) $row['metricValues'][0]['value'];
            $city = $row['dimensionValues'][1]['value'];
            $locations[] = [
                'country' => $row['dimensionValues'][0]['value'],
                'city' => $city === '(not set)' ? '' : $city,
                'users' => $users,
            ];
            $total += $users;
        }

        usort($locations, function ($a, $b) {
            return $b['users'] <=> $a['users'];
        });

        return ['total' => $total, 'locations' => $locations];
    }

    private function ga4Report(array $body, $method = 'runReport')
    {
        $propertyId = config('analytics.property_id');
        if (empty($propertyId)) {
            abort(500, 'ANALYTICS_PROPERTY_ID is not set in .env');
        }

        $client = new \Google_Client();
        $client->setAuthConfig(config('analytics.service_account_credentials_json'));
        $client->addScope('https://www.googleapis.com/auth/analytics.readonly');

        $response = $client->authorize()->post(
            "https://analyticsdata.googleapis.com/v1beta/properties/{$propertyId}:{$method}",
            ['json' => $body]
        );

        return json_decode((string) $response->getBody(), true);
    }
}
