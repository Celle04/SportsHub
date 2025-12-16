<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_create_participants_table.php
    public function up()
        {
            Schema::create('participants', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('club');
                $table->string('year_section');
                $table->date('joined');
                $table->string('avatar')->nullable(); // store image path
                $table->timestamps();
            });
        }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
