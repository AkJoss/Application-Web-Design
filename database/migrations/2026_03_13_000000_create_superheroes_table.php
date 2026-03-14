<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSuperheroesTable extends Migration
{
    public function up()
    {
        Schema::create('superheroes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_real');
            $table->string('nombre_superheroe');
            $table->string('foto_url');
            $table->text('informacion_adicional');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('superheroes');
    }
}