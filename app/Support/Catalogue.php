<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class Catalogue
{
    public static function side(string $value): string
    {
        return $value === 'women' ? 'women' : 'men';
    }

    public static function scoped(string $side, string $event, string $season): array
    {
        $gender = $side === 'women' ? 'female' : 'male';
        $query = DB::table('matches')->where('gender', $gender)->orderByDesc('date')->orderByDesc('id');
        if ($event !== '') {
            $query->where('event', $event);
        }
        if ($season !== '') {
            $query->where('season', $season);
        }

        return self::hydrate($query->get()->all());
    }

    public static function events(string $side): array
    {
        return self::unique($side, 'event');
    }

    public static function seasons(string $side): array
    {
        return self::unique($side, 'season');
    }

    public static function choices(string $side, string $event = '', string $season = ''): array
    {
        $gender = $side === 'women' ? 'female' : 'male';
        $query = DB::table('matches')
            ->where('gender', $gender)
            ->orderByDesc('date')
            ->orderByDesc('id');
        if ($event !== '') {
            $query->where('event', $event);
        }
        if ($season !== '') {
            $query->where('season', $season);
        }
        $rows = $query->get(['id', 'title', 'date', 'season', 'gender', 'event']);

        $list = [];
        foreach ($rows as $row) {
            $list[] = [
                'id' => (string) $row->id,
                'title' => (string) $row->title,
                'date' => (string) $row->date,
                'season' => (string) $row->season,
                'gender' => (string) $row->gender,
            ];
        }

        return $list;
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
        $ids = array_column($matches, 'id');
        if ($ids === []) {
            return [];
        }

        $rows = [];
        foreach (array_chunk($ids, 400) as $chunk) {
            $xi = DB::table('match_players')->whereIn('match_id', $chunk)->get(['name', 'team']);
            foreach ($xi as $item) {
                $row = &self::row($rows, (string) $item->name, (string) $item->team);
                $row['inns']++;
                unset($row);
            }

            $batting = DB::table('batting_figures')
                ->whereIn('match_id', $chunk)
                ->select('player', 'team', DB::raw('SUM(runs) as runs'), DB::raw('SUM(balls) as balls'), DB::raw('SUM(outs) as outs'))
                ->groupBy('player', 'team')
                ->get();
            foreach ($batting as $item) {
                $row = &self::row($rows, (string) $item->player, (string) $item->team);
                $row['runs'] += (int) $item->runs;
                $row['balls'] += (int) $item->balls;
                $row['outs'] += (int) $item->outs;
                unset($row);
            }

            $bowling = DB::table('bowling_figures')
                ->whereIn('match_id', $chunk)
                ->select('player', 'team', DB::raw('SUM(runs) as runs'), DB::raw('SUM(legal) as legal'), DB::raw('SUM(wickets) as wickets'))
                ->groupBy('player', 'team')
                ->get();
            foreach ($bowling as $item) {
                $row = &self::row($rows, (string) $item->player, (string) $item->team);
                $row['wickets'] += (int) $item->wickets;
                $row['bowler_runs'] += (int) $item->runs;
                $row['legal'] += (int) $item->legal;
                unset($row);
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

        return $cache = self::hydrate(
            DB::table('matches')->orderByDesc('date')->orderByDesc('id')->get()->all()
        );
    }

    private static function unique(string $side, string $key): array
    {
        $gender = $side === 'women' ? 'female' : 'male';
        $values = DB::table('matches')->where('gender', $gender)->distinct()->orderBy($key)->pluck($key)->all();

        return array_values(array_map('strval', $values));
    }

    private static function hydrate(array $rows): array
    {
        if ($rows === []) {
            return [];
        }

        $ids = [];
        $matches = [];
        foreach ($rows as $row) {
            $id = (string) $row->id;
            $ids[] = $id;
            $teams = [(string) $row->team_one, (string) $row->team_two];
            $matches[$id] = [
                'id' => $id,
                'gender' => (string) $row->gender,
                'event' => (string) $row->event,
                'date' => (string) $row->date,
                'season' => (string) $row->season,
                'venue' => (string) $row->venue,
                'teams' => $teams,
                'title' => (string) $row->title,
                'xi' => [
                    $teams[0] => [],
                    $teams[1] => [],
                ],
                'innings' => [],
            ];
        }

        foreach (array_chunk($ids, 400) as $chunk) {
            $players = DB::table('match_players')
                ->whereIn('match_id', $chunk)
                ->orderBy('position')
                ->get(['match_id', 'team', 'name']);
            foreach ($players as $player) {
                $id = (string) $player->match_id;
                $team = (string) $player->team;
                if (! isset($matches[$id]['xi'][$team])) {
                    $matches[$id]['xi'][$team] = [];
                }
                $matches[$id]['xi'][$team][] = (string) $player->name;
            }

            $innings = DB::table('innings')
                ->whereIn('match_id', $chunk)
                ->orderBy('innings_no')
                ->get(['match_id', 'team', 'runs', 'wickets']);
            foreach ($innings as $item) {
                $matches[(string) $item->match_id]['innings'][] = [
                    'team' => (string) $item->team,
                    'runs' => (int) $item->runs,
                    'wickets' => (int) $item->wickets,
                ];
            }
        }

        $list = [];
        foreach ($ids as $id) {
            $list[] = $matches[$id];
        }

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
}
