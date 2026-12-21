<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MakeOfferDatesNullable extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE offers MODIFY date_from DATE NULL DEFAULT NULL, MODIFY date_to DATE NULL DEFAULT NULL');
    }

    public function down()
    {
        DB::statement('ALTER TABLE offers MODIFY date_from DATE NOT NULL, MODIFY date_to DATE NOT NULL');
    }
}
