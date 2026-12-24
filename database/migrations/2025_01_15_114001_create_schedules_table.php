<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchedulesTable extends Migration
{
    public function up()
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Clé étrangère vers users
            $table->foreignId('classe_id')->nullable()->constrained()->onDelete('cascade'); // Clé étrangère vers classes
            $table->string('day'); // Jour de la semaine
            $table->time('time'); // Heure
            $table->string('session')->nullable(); // Session
            $table->timestamps(); // created_at et updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('schedules');
    }
}

