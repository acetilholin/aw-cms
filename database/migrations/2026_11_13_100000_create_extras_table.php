<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExtrasTable extends Migration
{
    public function up()
    {
        Schema::create('extras', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->decimal('price', 8, 2)->default(0);
            $table->timestamps();
        });

        // Import the items that used to live in config/extras.php
        foreach (config('extras', []) as $extra) {
            DB::table('extras')->insert([
                'id' => $extra['id'],
                'name' => $extra['name'],
                'price' => $extra['price'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('extras');
    }
}
