@extends('auth-master.master')
@section('content')
    <x-navbar title="Statistiche" users="users" stats="" offers="Offerte" gallery="galleria"></x-navbar>
    <div class="container">
        <div class="row">
            <div id="live" class="col-12 mt-5">
                <div class="live-card">
                    <div class="live-head">
                        <span class="live-title"><span class="green-dot"></span> Visitatori ora</span>
                        <span class="live-total" id="live-total">&ndash;</span>
                    </div>
                    <ul class="live-list" id="live-list">
                        <li class="live-empty">Caricamento&hellip;</li>
                    </ul>
                </div>
            </div>
            <div id="chart" class="col-12 mt-5">
                <chart></chart>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var total = document.getElementById('live-total');
            var list = document.getElementById('live-list');

            function esc(text) {
                var el = document.createElement('div');
                el.textContent = text;
                return el.innerHTML;
            }

            function render(data) {
                total.textContent = data.total;
                if (!data.locations.length) {
                    list.innerHTML = '<li class="live-empty">Nessun visitatore in questo momento</li>';
                    return;
                }
                list.innerHTML = data.locations.map(function (l) {
                    var place = esc(l.country) + (l.city ? ' <span class="live-city">&middot; ' + esc(l.city) + '</span>' : '');
                    return '<li><span>' + place + '</span><span class="live-count">' + l.users + '</span></li>';
                }).join('');
            }

            function load() {
                fetch('{{ route('liveVisitors') }}', {
                    headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
                    credentials: 'same-origin'
                })
                    .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
                    .then(render)
                    .catch(function () {
                        total.textContent = '–';
                        list.innerHTML = '<li class="live-empty">Dati non disponibili</li>';
                    });
            }

            load();
            setInterval(load, 30000);
        });
    </script>
@endsection
