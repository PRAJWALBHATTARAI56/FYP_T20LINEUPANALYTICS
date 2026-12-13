<?php

namespace App\Support;

class CricsheetMatches
{
    public static function all(): array
    {
        $folder = base_path('data/cricsheet');
        if (! is_dir($folder)) {
            return [];
        }

        $files = glob($folder.'/*.json') ?: [];
        sort($files);
        $matches = [];
        foreach ($files as $file) {
            $parsed = self::one($file);
            if ($parsed !== null) {
                $matches[] = $parsed;
            }
        }

        return $matches;
    }

    private static function one(string $file): ?array
    {
        $raw = file_get_contents($file);
        if ($raw === false) {
            return null;
        }

        $data = json_decode($raw, true);
        if (! is_array($data) || ! isset($data['info'], $data['innings'][0])) {
            return null;
        }

        $info = $data['info'];
        $teams = array_values($info['teams'] ?? []);
        $players = $info['players'] ?? [];
        if ($teams === []) {
            return null;
        }

        $sides = [];
        foreach ($teams as $team) {
            $xi = [];
            foreach (array_slice($players[$team] ?? [], 0, 11) as $name) {
                $xi[] = ['name' => (string) $name, 'role' => ''];
            }
            if ($xi === []) {
                continue;
            }
            $sides[$team] = [
                'xi' => $xi,
                'runs' => 0,
                'wickets' => 0,
                'balls' => [],
                'ball_count' => 0,
                'batted' => false,
            ];
        }
        if ($sides === []) {
            return null;
        }

        foreach ($data['innings'] as $innings) {
            $team = (string) ($innings['team'] ?? '');
            if (! isset($sides[$team]) || $sides[$team]['batted']) {
                continue;
            }
            $runs = 0;
            $wickets = 0;
            $ballCount = 0;
            $balls = [];
            foreach ($innings['overs'] ?? [] as $over) {
                $overNo = (int) ($over['over'] ?? 0);
                foreach ($over['deliveries'] ?? [] as $index => $delivery) {
                    $ballCount++;
                    $runs += (int) ($delivery['runs']['total'] ?? 0);
                    $wickets += count($delivery['wickets'] ?? []);
                    if (count($balls) < 6) {
                        $balls[] = [
                            'ball' => ($overNo + 1).'.'.($index + 1),
                            'batter' => (string) ($delivery['batter'] ?? ''),
                            'bowler' => (string) ($delivery['bowler'] ?? ''),
                        ];
                    }
                }
            }
            $sides[$team]['runs'] = $runs;
            $sides[$team]['wickets'] = $wickets;
            $sides[$team]['balls'] = $balls;
            $sides[$team]['ball_count'] = $ballCount;
            $sides[$team]['batted'] = true;
        }

        $names = array_keys($sides);
        $date = $info['dates'][0] ?? '';

        return [
            'id' => pathinfo($file, PATHINFO_FILENAME),
            'title' => $names[0].' v '.($names[1] ?? '').', '.$date,
            'source' => 'cricsheet',
            'sides' => $sides,
            'bench' => [],
            'after' => [],
        ];
    }
}
