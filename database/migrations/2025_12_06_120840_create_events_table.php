<?php

// database/migrations/2025_12_09_000000_create_events_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('event_name');
            $table->text('description');
            $table->string('venue')->nullable()->change();
            $table->date('date');
            $table->time('time');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
