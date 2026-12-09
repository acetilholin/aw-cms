<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddConfirmedToReservationsTable extends Migration
{
    public function up()
    {
        // The column may already have been added by hand.
        if (!Schema::hasColumn('reservations', 'confirmed')) {
            Schema::table('reservations', function (Blueprint $table) {
                $table->boolean('confirmed')->default(false);
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('reservations', 'confirmed')) {
            Schema::table('reservations', function (Blueprint $table) {
                $table->dropColumn('confirmed');
            });
        }
    }
}
