<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The original's tables, with the original names and columns. Only item,
 * users and user_level are used: as the original README says, the plan was
 * a bigger app (the backstock tables come from the warehouse app this demo
 * was based on), and the class ran out of time.
 *
 * Item numbers are the company's own codes, so they're strings, not
 * auto-incrementing ids. They and usernames compare case-insensitively,
 * as they did in MySQL.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_level', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 20);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 80);
            $table->string('username', 20)->collation('nocase')->unique();
            $table->string('password', 255);
            $table->rememberToken();
            $table->unsignedInteger('user_level_id');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('user_level_id')->references('id')->on('user_level');
        });

        Schema::create('item', function (Blueprint $table) {
            $table->string('id', 10)->collation('nocase')->primary();
            $table->string('name', 80);
            $table->string('slot_location', 8);
            $table->string('pack', 20);
            $table->timestamps();
        });

        Schema::create('backstock', function (Blueprint $table) {
            $table->string('id', 10)->collation('nocase')->primary();
            $table->timestamps();
        });

        Schema::create('item_backstock', function (Blueprint $table) {
            $table->string('item_id', 255)->collation('nocase');
            $table->string('backstock_id', 10)->collation('nocase');
            $table->integer('quantity');
            $table->dateTime('receive_date');
            $table->timestamps();
            $table->primary(['item_id', 'backstock_id']);
        });

        Schema::create('log', function (Blueprint $table) {
            $table->increments('id');
            $table->string('item_id', 10);
            $table->string('item_name', 80);
            $table->string('item_pack', 10);
            $table->string('move_type', 30);
            $table->unsignedInteger('user_id');
            $table->string('from_location', 20);
            $table->string('to_location', 20);
            $table->integer('quantity');
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users');
        });

        // Laravel's own: logins are kept in the database.
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        foreach (['sessions', 'log', 'item_backstock', 'backstock', 'item', 'users', 'user_level'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
