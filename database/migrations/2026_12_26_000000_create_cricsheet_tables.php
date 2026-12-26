<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('gender');
            $table->string('event');
            $table->string('date');
            $table->string('season');
            $table->string('venue');
            $table->string('team_one');
            $table->string('team_two');
            $table->string('title');
            $table->index(['gender', 'event', 'season']);
            $table->index('date');
        });

        Schema::create('match_players', function (Blueprint $table) {
            $table->id();
            $table->string('match_id');
            $table->string('team');
            $table->string('name');
            $table->unsignedTinyInteger('position');
            $table->foreign('match_id')->references('id')->on('matches')->cascadeOnDelete();
            $table->index(['match_id', 'team']);
            $table->index(['name', 'team']);
        });

        Schema::create('innings', function (Blueprint $table) {
            $table->id();
            $table->string('match_id');
            $table->unsignedTinyInteger('innings_no');
            $table->string('team');
            $table->unsignedSmallInteger('runs');
            $table->unsignedTinyInteger('wickets');
            $table->unsignedSmallInteger('ball_count');
            $table->boolean('batted');
            $table->foreign('match_id')->references('id')->on('matches')->cascadeOnDelete();
            $table->index(['match_id', 'innings_no']);
        });

        Schema::create('batting_figures', function (Blueprint $table) {
            $table->id();
            $table->string('match_id');
            $table->unsignedBigInteger('innings_id');
            $table->string('team');
            $table->string('player');
            $table->unsignedSmallInteger('runs');
            $table->unsignedSmallInteger('balls');
            $table->unsignedTinyInteger('outs');
            $table->foreign('match_id')->references('id')->on('matches')->cascadeOnDelete();
            $table->foreign('innings_id')->references('id')->on('innings')->cascadeOnDelete();
            $table->index(['player', 'team']);
        });

        Schema::create('bowling_figures', function (Blueprint $table) {
            $table->id();
            $table->string('match_id');
            $table->unsignedBigInteger('innings_id');
            $table->string('team');
            $table->string('player');
            $table->unsignedSmallInteger('runs');
            $table->unsignedSmallInteger('legal');
            $table->unsignedTinyInteger('wickets');
            $table->foreign('match_id')->references('id')->on('matches')->cascadeOnDelete();
            $table->foreign('innings_id')->references('id')->on('innings')->cascadeOnDelete();
            $table->index(['player', 'team']);
        });

        Schema::create('innings_balls', function (Blueprint $table) {
            $table->id();
            $table->string('match_id');
            $table->unsignedBigInteger('innings_id');
            $table->string('team');
            $table->string('ball');
            $table->string('batter');
            $table->string('bowler');
            $table->unsignedTinyInteger('ball_no');
            $table->foreign('match_id')->references('id')->on('matches')->cascadeOnDelete();
            $table->foreign('innings_id')->references('id')->on('innings')->cascadeOnDelete();
            $table->index(['match_id', 'team']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('innings_balls');
        Schema::dropIfExists('bowling_figures');
        Schema::dropIfExists('batting_figures');
        Schema::dropIfExists('innings');
        Schema::dropIfExists('match_players');
        Schema::dropIfExists('matches');
    }
};
