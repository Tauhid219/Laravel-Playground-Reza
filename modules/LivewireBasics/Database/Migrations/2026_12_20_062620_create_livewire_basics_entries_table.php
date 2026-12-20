<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('livewire_basics_entries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('message');
            // Which form created the entry, so the list can show "classic" or "livewire".
            $table->string('source', 20);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livewire_basics_entries');
    }
};
