<?php

namespace App\Support;

class CricsheetParser
{
    public static function parse(string $file): ?array
    {
        $raw = @file_get_contents($file);
        if ($raw === false) {
            return null;
        }

        $data = json_decode($raw, true);
        if (! is_array($data) || ! isset($data['info'])) {
            return null;
        }

        $info = $data['info'];
        $teams = array_values($info['teams'] ?? []);
        if ($teams === []) {
            return null;
        }

        $players = $info['players'] ?? [];
        $xi = [];
        foreach ($teams as $team) {
            $xi[$team] = array_values(array_map('strval', array_slice($players[$team] ?? [], 0, 11)));
        }

        $innings = [];
        foreach ($data['innings'] ?? [] as $index => $item) {
            $team = (string) ($item['team'] ?? '');
            if ($team === '') {
                continue;
            }

            $runs = 0;
            $wickets = 0;
            $ballCount = 0;
            $balls = [];
            $batting = [];
            $bowling = [];

            foreach ($item['overs'] ?? [] as $over) {
                $overNo = (int) ($over['over'] ?? 0);
                foreach ($over['deliveries'] ?? [] as $ballIndex => $delivery) {
                    $ballCount++;
                    $batter = (string) ($delivery['batter'] ?? '');
                    $bowler = (string) ($delivery['bowler'] ?? '');
                    $batterRuns = (int) ($delivery['runs']['batter'] ?? 0);
                    $total = (int) ($delivery['runs']['total'] ?? 0);
                    $extras = $delivery['extras'] ?? [];
                    $wide = (int) ($extras['wides'] ?? 0) > 0;
                    $noBall = (int) ($extras['noballs'] ?? 0) > 0;
                    $byes = (int) ($extras['byes'] ?? 0) + (int) ($extras['legbyes'] ?? 0);
                    $runs += $total;

                    if ($batter !== '') {
                        $batting[$batter] ??= ['runs' => 0, 'balls' => 0, 'outs' => 0];
                        $batting[$batter]['runs'] += $batterRuns;
                        if (! $wide) {
                            $batting[$batter]['balls']++;
                        }
                    }
                    if ($bowler !== '') {
                        $bowling[$bowler] ??= ['runs' => 0, 'legal' => 0, 'wickets' => 0];
                        $bowling[$bowler]['runs'] += max(0, $total - $byes);
                        if (! $wide && ! $noBall) {
                            $bowling[$bowler]['legal']++;
                        }
                    }
                    foreach ($delivery['wickets'] ?? [] as $wicket) {
                        $wickets++;
                        $out = (string) ($wicket['player_out'] ?? '');
                        if ($out !== '' && isset($batting[$out])) {
                            $batting[$out]['outs']++;
                        }
                        $kind = (string) ($wicket['kind'] ?? '');
                        if ($bowler !== '' && ! in_array($kind, ['run out', 'retired hurt', 'obstructing the field'], true)) {
                            $bowling[$bowler]['wickets']++;
                        }
                    }
                    if (count($balls) < 6) {
                        $balls[] = [
                            'ball' => ($overNo + 1).'.'.($ballIndex + 1),
                            'batter' => $batter,
                            'bowler' => $bowler,
                        ];
                    }
                }
            }

            $innings[] = [
                'innings_no' => $index + 1,
                'team' => $team,
                'runs' => $runs,
                'wickets' => $wickets,
                'ball_count' => $ballCount,
                'batted' => $ballCount > 0,
                'balls' => $balls,
                'batting' => $batting,
                'bowling' => $bowling,
            ];
        }

        $date = (string) ($info['dates'][0] ?? '');
        $event = $info['event']['name'] ?? 'Other';

        return [
            'id' => pathinfo($file, PATHINFO_FILENAME),
            'gender' => (string) ($info['gender'] ?? ''),
            'event' => (string) $event,
            'date' => $date,
            'season' => strlen($date) >= 4 ? substr($date, 0, 4) : '',
            'venue' => (string) ($info['venue'] ?? ''),
            'teams' => $teams,
            'title' => $teams[0].' v '.($teams[1] ?? ''),
            'xi' => $xi,
            'innings' => $innings,
        ];
    }
}
