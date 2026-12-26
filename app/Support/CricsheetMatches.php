<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class CricsheetMatches
{
    public static function find(string $id): ?array
    {
        if (! preg_match('/^[0-9]+$/', $id)) {
            return null;
        }

        $match = DB::table('matches')->where('id', $id)->first();
        if ($match === null) {
            return null;
        }

        $teams = [(string) $match->team_one, (string) $match->team_two];
        $sides = [];
        foreach ($teams as $team) {
            $xi = [];
            $names = DB::table('match_players')
                ->where('match_id', $id)
                ->where('team', $team)
                ->orderBy('position')
                ->pluck('name');
            foreach ($names as $name) {
                $xi[] = ['name' => (string) $name, 'role' => ''];
            }
            if ($xi === []) {
                continue;
            }
            $sides[$team] = [
                'xi' => $xi,
                'runs' => 0,
                'wickets' => 0,
                'ball_count' => 0,
                'batted' => false,
                'innings_no' => 0,
                'batting' => [],
                'bowling' => [],
            ];
        }
        if ($sides === []) {
            return null;
        }

        $scoreboard = [];
        $inningsCards = [];
        $innings = DB::table('innings')->where('match_id', $id)->orderBy('innings_no')->get();
        foreach ($innings as $item) {
            $team = (string) $item->team;
            $scoreboard[] = [
                'team' => $team,
                'runs' => (int) $item->runs,
                'wickets' => (int) $item->wickets,
                'ball_count' => (int) $item->ball_count,
                'innings_no' => (int) $item->innings_no,
            ];
            $bowlingTeam = $teams[0] === $team ? ($teams[1] ?? '') : $teams[0];
            $xi = $sides[$team]['xi'] ?? [];
            $inningsCards[] = [
                'innings_no' => (int) $item->innings_no,
                'team' => $team,
                'bowling_team' => $bowlingTeam,
                'runs' => (int) $item->runs,
                'wickets' => (int) $item->wickets,
                'batted' => (bool) $item->batted,
                'batting' => self::battingCard((int) $item->id, $xi),
                'bowling' => self::bowlingCard((int) $item->id),
            ];
            if (! isset($sides[$team]) || $sides[$team]['batted']) {
                continue;
            }
            $sides[$team]['runs'] = (int) $item->runs;
            $sides[$team]['wickets'] = (int) $item->wickets;
            $sides[$team]['ball_count'] = (int) $item->ball_count;
            $sides[$team]['batted'] = (bool) $item->batted;
            $sides[$team]['innings_no'] = (int) $item->innings_no;
            $sides[$team]['batting'] = self::battingCard((int) $item->id, $sides[$team]['xi']);
            $sides[$team]['bowling'] = self::bowlingCard((int) $item->id);
        }

        return [
            'id' => (string) $match->id,
            'title' => $teams[0].' v '.$teams[1],
            'date' => (string) $match->date,
            'venue' => (string) $match->venue,
            'event' => (string) $match->event,
            'season' => (string) $match->season,
            'source' => 'cricsheet',
            'gender' => (string) $match->gender,
            'sides' => $sides,
            'scoreboard' => $scoreboard,
            'innings_cards' => $inningsCards,
            'bench' => [],
            'after' => [],
        ];
    }

    private static function battingCard(int $inningsId, array $xi): array
    {
        $rows = DB::table('batting_figures')
            ->where('innings_id', $inningsId)
            ->get(['player', 'runs', 'balls', 'outs']);
        $byName = [];
        foreach ($rows as $row) {
            $byName[(string) $row->player] = $row;
        }

        $card = [];
        $seen = [];
        foreach ($xi as $item) {
            $name = $item['name'];
            if (! isset($byName[$name])) {
                continue;
            }
            $card[] = self::battingRow($byName[$name]);
            $seen[$name] = true;
        }
        foreach ($byName as $name => $row) {
            if (! isset($seen[$name])) {
                $card[] = self::battingRow($row);
            }
        }

        return $card;
    }

    private static function battingRow(object $row): array
    {
        $runs = (int) $row->runs;
        $balls = (int) $row->balls;

        return [
            'name' => (string) $row->player,
            'runs' => $runs,
            'balls' => $balls,
            'how' => ((int) $row->outs) > 0 ? 'out' : 'not out',
            'strike' => $balls > 0 ? round($runs / $balls * 100, 1) : null,
        ];
    }

    private static function bowlingCard(int $inningsId): array
    {
        $rows = DB::table('bowling_figures')
            ->where('innings_id', $inningsId)
            ->orderByDesc('wickets')
            ->orderBy('runs')
            ->get(['player', 'runs', 'legal', 'wickets']);

        $card = [];
        foreach ($rows as $row) {
            $legal = (int) $row->legal;
            $runs = (int) $row->runs;
            $card[] = [
                'name' => (string) $row->player,
                'overs' => intdiv($legal, 6).'.'.($legal % 6),
                'runs' => $runs,
                'wickets' => (int) $row->wickets,
                'economy' => $legal > 0 ? round($runs / $legal * 6, 1) : null,
            ];
        }

        return $card;
    }
}
