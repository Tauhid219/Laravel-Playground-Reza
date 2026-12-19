<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Concept: a migration that lives inside a module.
 *
 * Generated with:
 *   php artisan make:migration create_hello_greetings_table --path=modules/HelloModule/Database/Migrations
 * `php artisan migrate` finds it because HelloModuleServiceProvider calls loadMigrationsFrom().
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 📘 CONCEPT: Table name prefix — all modules share one database, so prefixing
        // with the module ("hello_") avoids two modules both wanting a "greetings" table.
        Schema::create('hello_greetings', function (Blueprint $table) {
            $table->id();
            $table->string('message');
            $table->string('author');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hello_greetings');
    }
};
