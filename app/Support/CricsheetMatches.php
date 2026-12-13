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
        $innings = $data['innings'][0];
        $batting = (string) ($innings['team'] ?? '');
        $teams = $info['teams'] ?? [];
        $players = $info['players'] ?? [];
        $xiNames = $players[$batting] ?? [];
        if ($batting === '' || $xiNames === []) {
            return null;
        }

        $bowling = '';
        foreach ($teams as $team) {
            if ($team !== $batting) {
                $bowling = (string) $team;
                break;
            }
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

        $xi = [];
        foreach (array_slice($xiNames, 0, 11) as $name) {
            $xi[] = ['name' => (string) $name, 'role' => ''];
        }

        $date = $info['dates'][0] ?? '';
        $id = pathinfo($file, PATHINFO_FILENAME);

        return [
            'id' => $id,
            'title' => $batting.' v '.$bowling.', '.$date,
            'source' => 'cricsheet',
            'batting' => $batting,
            'bowling' => $bowling,
            'xi' => $xi,
            'other_xi' => array_map('strval', array_slice($players[$bowling] ?? [], 0, 11)),
            'bench' => [],
            'base' => ['runs' => $runs, 'wickets' => $wickets],
            'after' => [],
            'balls' => $balls,
            'ball_count' => $ballCount,
        ];
    }
}
