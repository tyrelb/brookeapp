<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Clients never log in, so their email needn't be unique: a family often shares
 * one inbox. Keep a plain index for lookups and search instead.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Add the new index first: MySQL won't drop an index the user_id foreign key relies on.
        Schema::table('clients', function (Blueprint $table) {
            $table->index(['user_id', 'email']);
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->unique(['user_id', 'email']);
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'email']);
        });
    }
};
