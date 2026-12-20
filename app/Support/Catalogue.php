<?php

namespace App\Support;

class Catalogue
{
    public static function side(string $value): string
    {
        return $value === 'women' ? 'women' : 'men';
    }

    public static function scoped(string $side, string $event, string $season): array
    {
        $gender = $side === 'women' ? 'female' : 'male';
        $matches = [];
        foreach (self::all() as $match) {
            if ($match['gender'] !== $gender) {
                continue;
            }
            if ($event !== '' && $match['event'] !== $event) {
                continue;
            }
            if ($season !== '' && $match['season'] !== $season) {
                continue;
            }
            $matches[] = $match;
        }

        return $matches;
    }

    public static function events(string $side): array
    {
        return self::unique($side, 'event');
    }

    public static function seasons(string $side): array
    {
        return self::unique($side, 'season');
    }

    public static function glance(array $matches): array
    {
        $teams = [];
        $players = [];
        $firstRuns = [];
        foreach ($matches as $match) {
            foreach ($match['teams'] as $team) {
                $teams[$team] = true;
            }
            foreach ($match['xi'] as $names) {
                foreach ($names as $name) {
                    $players[$name] = true;
                }
            }
            if (isset($match['innings'][0])) {
                $firstRuns[] = $match['innings'][0]['runs'];
            }
        }

        $average = null;
        if ($firstRuns !== []) {
            $average = round(array_sum($firstRuns) / count($firstRuns), 1);
        }

        return [
            'matches' => count($matches),
            'teams' => count($teams),
            'players' => count($players),
            'average' => $average,
        ];
    }

    public static function teams(array $matches): array
    {
        $rows = [];
        foreach ($matches as $match) {
            foreach ($match['teams'] as $team) {
                if (! isset($rows[$team])) {
                    $rows[$team] = [
                        'name' => $team,
                        'matches' => 0,
                        'innings' => 0,
                        'runs' => 0,
                        'wickets' => 0,
                    ];
                }
                $rows[$team]['matches']++;
            }
            foreach ($match['innings'] as $innings) {
                $team = $innings['team'];
                if (! isset($rows[$team])) {
                    continue;
                }
                $rows[$team]['innings']++;
                $rows[$team]['runs'] += $innings['runs'];
                $rows[$team]['wickets'] += $innings['wickets'];
            }
        }

        $rows = array_values($rows);
        usort($rows, fn (array $a, array $b) => $b['runs'] <=> $a['runs']);

        return $rows;
    }

    public static function team(array $matches, string $name): ?array
    {
        $played = [];
        foreach ($matches as $match) {
            if (! in_array($name, $match['teams'], true)) {
                continue;
            }
            $innings = null;
            foreach ($match['innings'] as $item) {
                if ($item['team'] === $name) {
                    $innings = $item;
                    break;
                }
            }
            $played[] = [
                'match' => $match,
                'innings' => $innings,
                'xi' => $match['xi'][$name] ?? [],
            ];
        }
        if ($played === []) {
            return null;
        }

        return [
            'name' => $name,
            'played' => $played,
        ];
    }

    public static function players(array $matches, string $view): array
    {
        $rows = [];
        foreach ($matches as $match) {
            foreach ($match['xi'] as $team => $names) {
                foreach ($names as $name) {
                    $row = &self::row($rows, $name, $team);
                    $row['inns']++;
                    unset($row);
                }
            }
            $teams = $match['teams'];
            foreach ($match['innings'] as $innings) {
                $batting = $innings['team'];
                $bowling = $teams[0] === $batting ? ($teams[1] ?? '') : $teams[0];
                foreach ($innings['batting'] as $name => $stat) {
                    $row = &self::row($rows, $name, $batting);
                    $row['runs'] += $stat['runs'];
                    $row['balls'] += $stat['balls'];
                    $row['outs'] += $stat['outs'];
                    unset($row);
                }
                if ($bowling === '') {
                    continue;
                }
                foreach ($innings['bowling'] as $name => $stat) {
                    $row = &self::row($rows, $name, $bowling);
                    $row['wickets'] += $stat['wickets'];
                    $row['bowler_runs'] += $stat['runs'];
                    $row['legal'] += $stat['legal'];
                    unset($row);
                }
            }
        }

        $list = [];
        foreach ($rows as $row) {
            if ($view === 'bowling' && $row['legal'] === 0 && $row['wickets'] === 0) {
                continue;
            }
            $row['strike'] = $row['balls'] > 0 ? round($row['runs'] / $row['balls'] * 100, 1) : null;
            $row['economy'] = $row['legal'] > 0 ? round($row['bowler_runs'] / $row['legal'] * 6, 1) : null;
            $list[] = $row;
        }

        usort($list, function (array $a, array $b) use ($view) {
            if ($view === 'bowling') {
                return [$b['wickets'], $a['economy'] ?? 999] <=> [$a['wickets'], $b['economy'] ?? 999];
            }

            return [$b['runs'], $b['strike'] ?? -1] <=> [$a['runs'], $a['strike'] ?? -1];
        });

        return $list;
    }

    public static function all(): array
    {
        static $cache = null;
        if ($cache !== null) {
            return $cache;
        }

        $folder = base_path('data/cricsheet');
        if (! is_dir($folder)) {
            return $cache = [];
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
        usort($matches, fn (array $a, array $b) => $b['date'] <=> $a['date']);

        return $cache = $matches;
    }

    private static function unique(string $side, string $key): array
    {
        $values = [];
        foreach (self::scoped($side, '', '') as $match) {
            $values[$match[$key]] = true;
        }
        $list = array_keys($values);
        sort($list);

        return $list;
    }

    private static function &row(array &$rows, string $name, string $team): array
    {
        $key = $name.'|'.$team;
        if (! isset($rows[$key])) {
            $rows[$key] = [
                'name' => $name,
                'team' => $team,
                'inns' => 0,
                'runs' => 0,
                'balls' => 0,
                'outs' => 0,
                'wickets' => 0,
                'bowler_runs' => 0,
                'legal' => 0,
            ];
        }

        return $rows[$key];
    }

    private static function one(string $file): ?array
    {
        $raw = file_get_contents($file);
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
        foreach ($data['innings'] ?? [] as $item) {
            $team = (string) ($item['team'] ?? '');
            if ($team === '') {
                continue;
            }
            $runs = 0;
            $wickets = 0;
            $batting = [];
            $bowling = [];
            foreach ($item['overs'] ?? [] as $over) {
                foreach ($over['deliveries'] ?? [] as $delivery) {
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
                }
            }
            $innings[] = [
                'team' => $team,
                'runs' => $runs,
                'wickets' => $wickets,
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
