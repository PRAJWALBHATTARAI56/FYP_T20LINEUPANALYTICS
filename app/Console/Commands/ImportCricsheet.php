<?php

namespace App\Console\Commands;

use App\Support\CricsheetParser;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportCricsheet extends Command
{
    protected $signature = 'cricsheet:import';

    protected $description = 'Read the Cricsheet JSON files into SQLite';

    public function handle(): int
    {
        $folder = base_path('data/cricsheet');
        $files = glob($folder.'/*.json') ?: [];
        sort($files);

        if ($files === []) {
            $this->error('No JSON files in data/cricsheet.');

            return self::FAILURE;
        }

        DB::statement('PRAGMA foreign_keys = OFF');
        DB::table('innings_balls')->delete();
        DB::table('bowling_figures')->delete();
        DB::table('batting_figures')->delete();
        DB::table('innings')->delete();
        DB::table('match_players')->delete();
        DB::table('matches')->delete();
        DB::statement('PRAGMA foreign_keys = ON');

        $saved = 0;
        foreach ($files as $file) {
            $parsed = CricsheetParser::parse($file);
            if ($parsed === null || count($parsed['teams']) < 2) {
                continue;
            }

            DB::transaction(function () use ($parsed) {
                DB::table('matches')->insert([
                    'id' => $parsed['id'],
                    'gender' => $parsed['gender'],
                    'event' => $parsed['event'],
                    'date' => $parsed['date'],
                    'season' => $parsed['season'],
                    'venue' => $parsed['venue'],
                    'team_one' => $parsed['teams'][0],
                    'team_two' => $parsed['teams'][1],
                    'title' => $parsed['title'],
                ]);

                $playerRows = [];
                foreach ($parsed['xi'] as $team => $names) {
                    foreach ($names as $position => $name) {
                        $playerRows[] = [
                            'match_id' => $parsed['id'],
                            'team' => $team,
                            'name' => $name,
                            'position' => $position + 1,
                        ];
                    }
                }
                if ($playerRows !== []) {
                    DB::table('match_players')->insert($playerRows);
                }

                foreach ($parsed['innings'] as $innings) {
                    $inningsId = DB::table('innings')->insertGetId([
                        'match_id' => $parsed['id'],
                        'innings_no' => $innings['innings_no'],
                        'team' => $innings['team'],
                        'runs' => $innings['runs'],
                        'wickets' => $innings['wickets'],
                        'ball_count' => $innings['ball_count'],
                        'batted' => $innings['batted'],
                    ]);

                    $battingRows = [];
                    foreach ($innings['batting'] as $player => $stat) {
                        $battingRows[] = [
                            'match_id' => $parsed['id'],
                            'innings_id' => $inningsId,
                            'team' => $innings['team'],
                            'player' => $player,
                            'runs' => $stat['runs'],
                            'balls' => $stat['balls'],
                            'outs' => $stat['outs'],
                        ];
                    }
                    if ($battingRows !== []) {
                        DB::table('batting_figures')->insert($battingRows);
                    }

                    $bowlingTeam = $parsed['teams'][0] === $innings['team']
                        ? $parsed['teams'][1]
                        : $parsed['teams'][0];
                    $bowlingRows = [];
                    foreach ($innings['bowling'] as $player => $stat) {
                        $bowlingRows[] = [
                            'match_id' => $parsed['id'],
                            'innings_id' => $inningsId,
                            'team' => $bowlingTeam,
                            'player' => $player,
                            'runs' => $stat['runs'],
                            'legal' => $stat['legal'],
                            'wickets' => $stat['wickets'],
                        ];
                    }
                    if ($bowlingRows !== []) {
                        DB::table('bowling_figures')->insert($bowlingRows);
                    }

                    $ballRows = [];
                    foreach ($innings['balls'] as $ballNo => $ball) {
                        $ballRows[] = [
                            'match_id' => $parsed['id'],
                            'innings_id' => $inningsId,
                            'team' => $innings['team'],
                            'ball' => $ball['ball'],
                            'batter' => $ball['batter'],
                            'bowler' => $ball['bowler'],
                            'ball_no' => $ballNo + 1,
                        ];
                    }
                    if ($ballRows !== []) {
                        DB::table('innings_balls')->insert($ballRows);
                    }
                }
            });

            $saved++;
            if ($saved % 500 === 0) {
                $this->info($saved.' matches saved.');
            }
        }

        $this->info($saved.' matches saved to SQLite.');

        return self::SUCCESS;
    }
}
