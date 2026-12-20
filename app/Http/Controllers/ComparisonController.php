<?php

namespace App\Http\Controllers;

use App\Support\Catalogue;
use App\Support\CricsheetMatches;
use App\Support\SampleMatches;
use App\Support\StandIn;
use Illuminate\Http\Request;

class ComparisonController extends Controller
{
    public function index(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->session()->put('comparison', [
                'match' => (string) $request->input('match', ''),
                'team' => (string) $request->input('team', ''),
                'player' => (string) $request->input('player', ''),
                'match_id' => trim((string) $request->input('match_id', '')),
                'ask' => trim((string) $request->input('ask', '')),
            ]);

            return redirect()->route('matchups', [], 303);
        }

        $group = Catalogue::side((string) $request->query('side', 'men'));
        if ($request->hasAny(['match', 'team', 'player', 'match_id', 'ask'])) {
            $current = $request->session()->get('comparison', []);
            foreach (['match', 'team', 'player', 'match_id', 'ask'] as $key) {
                if ($request->exists($key)) {
                    $current[$key] = trim((string) $request->query($key, ''));
                }
            }
            $request->session()->put('comparison', $current);

            return redirect()->route('matchups', $group === 'women' ? ['side' => 'women'] : [], 303);
        }

        if ($group === 'women') {
            return view('browse.unavailable', [
                'page' => 'matchups',
                'side' => 'women',
                'title' => 'Matchups',
                'message' => 'No women\'s matches are in this folder, so there is no lineup to compare.',
            ]);
        }

        $choice = $request->session()->get('comparison', []);

        $matches = array_merge(CricsheetMatches::all(), SampleMatches::all());
        $typed = trim((string) ($choice['match_id'] ?? ''));
        $selectedId = $typed !== '' ? $typed : (string) ($choice['match'] ?? $matches[0]['id']);

        $match = null;
        foreach ($matches as $item) {
            if ($item['id'] === $selectedId) {
                $match = $item;
                break;
            }
        }

        $error = null;
        if ($match === null) {
            $error = 'No match with id '.$selectedId.'.';
            $match = $matches[0];
        }

        $match = $this->withSides($match);
        $teamNames = array_keys($match['sides']);
        $team = (string) ($choice['team'] ?? $teamNames[0]);
        if (! isset($match['sides'][$team])) {
            $team = $teamNames[0];
        }
        $side = $match['sides'][$team];
        $otherName = '';
        foreach ($teamNames as $name) {
            if ($name !== $team) {
                $otherName = $name;
                break;
            }
        }

        $match['batting'] = $team;
        $match['bowling'] = $otherName;
        $match['xi'] = $side['xi'];
        $match['other_xi'] = $otherName === '' ? [] : array_column($match['sides'][$otherName]['xi'], 'name');
        $match['base'] = ['runs' => $side['runs'], 'wickets' => $side['wickets']];
        $match['balls'] = $side['balls'];
        $match['ball_count'] = $side['ball_count'];
        $match['batted'] = $side['batted'];

        $playerName = (string) ($choice['player'] ?? $match['xi'][0]['name']);
        $player = null;
        foreach ($match['xi'] as $item) {
            if ($item['name'] === $playerName) {
                $player = $item;
                break;
            }
        }
        if ($player === null) {
            $player = $match['xi'][0];
        }

        $standIn = StandIn::forRole($player['role'], $match['bench'] ?? []);
        $original = array_column($match['xi'], 'name');
        $edited = [];
        foreach ($match['xi'] as $item) {
            if ($item['name'] === $player['name']) {
                if ($standIn !== null) {
                    $edited[] = $standIn;
                }
                continue;
            }
            $edited[] = $item['name'];
        }

        $after = $match['after'][$player['name']] ?? null;
        $difference = null;
        $fromFile = ($match['source'] ?? '') === 'cricsheet';
        if ($after === null && ! $fromFile) {
            $error = $error ?: 'This page has an example figure only for some names in the XI.';
        } elseif ($after !== null) {
            $difference = [
                'runs' => $after['runs'] - $match['base']['runs'],
                'wickets' => $after['wickets'] - $match['base']['wickets'],
            ];
        }

        $asked = trim((string) ($choice['ask'] ?? ''));
        $reply = $this->reply($asked, $player, $standIn, $match, $after, $difference);

        return view('comparison', [
            'matches' => $matches,
            'match' => $match,
            'typedId' => $typed,
            'player' => $player,
            'standIn' => $standIn,
            'original' => $original,
            'edited' => $edited,
            'after' => $after,
            'difference' => $difference,
            'error' => $error,
            'asked' => $asked,
            'reply' => $reply,
            'teams' => $teamNames,
            'team' => $team,
            'side' => $group,
            'page' => 'matchups',
        ]);
    }

    private function withSides(array $match): array
    {
        if (isset($match['sides'])) {
            return $match;
        }

        $match['sides'] = [
            'Sample XI' => [
                'xi' => $match['xi'],
                'runs' => $match['base']['runs'],
                'wickets' => $match['base']['wickets'],
                'balls' => [],
                'ball_count' => 0,
                'batted' => true,
            ],
        ];

        return $match;
    }

    private function reply(string $asked, array $player, ?string $standIn, array $match, ?array $after, ?array $difference): string
    {
        $question = strtolower($asked);
        $name = $player['name'];
        $base = $match['base'];

        if (($match['source'] ?? '') === 'cricsheet') {
            $place = $standIn === null
                ? 'The file does not name a bench, so the place is left open.'
                : $standIn.' comes in.';
            if (! ($match['batted'] ?? true)) {
                return $name.' is in the '.$match['batting'].' XI. This team did not bat in the file, so there is no innings total.';
            }

            $fileLine = $name.' is taken out of the '.$match['batting'].' XI. '.$place.' The innings on the file is '.$base['runs'].' for '.$base['wickets'].'.';

            if ($question === '' || str_contains($question, 'who') || str_contains($question, 'stand') || str_contains($question, 'replace')) {
                return $fileLine;
            }

            if (str_contains($question, 'run')) {
                return 'The first innings on the file is '.$base['runs'].' runs. I have not filled in a figure for '.$name.' removed.';
            }

            if (str_contains($question, 'wicket')) {
                return 'The first innings on the file is '.$base['wickets'].' wickets. I have not filled in a figure for '.$name.' removed.';
            }

            return 'I can say who is out, the runs on the file, or the wickets on the file.';
        }

        if ($after === null) {
            return 'I do not have an example figure for '.$name.'. Pick A. Sharma, J. Basnet or F. Lama on sample 1, or R. Oli, A. BK or W. Ghale on sample 2.';
        }

        $runsLine = $this->changeLine($difference['runs'], 'run', 'runs');
        $wicketsLine = $this->changeLine($difference['wickets'], 'wicket', 'wickets');

        if ($question === '') {
            return 'If '.$name.' is unavailable, '.$standIn.' comes in. The sample goes from '.$base['runs'].' for '.$base['wickets'].' to '.$after['runs'].' for '.$after['wickets'].'. That is '.$runsLine.' and '.$wicketsLine.'.';
        }

        if (str_contains($question, 'who') || str_contains($question, 'stand') || str_contains($question, 'replace')) {
            return $standIn.' comes in for '.$name.'. '.$standIn.' is the next listed '.$player['role'].'.';
        }

        if (str_contains($question, 'run')) {
            return 'Original XI is '.$base['runs'].' runs. With '.$name.' removed it is '.$after['runs'].', so '.$runsLine.'.';
        }

        if (str_contains($question, 'wicket')) {
            return 'Original XI is '.$base['wickets'].' wickets. With '.$name.' removed it is '.$after['wickets'].', so '.$wicketsLine.'.';
        }

        return 'I can answer who comes in, the runs, or the wickets. This is only the saved example for this innings.';
    }

    private function changeLine(int $value, string $one, string $many): string
    {
        if ($value === 0) {
            return 'the same '.$many;
        }

        $word = abs($value) === 1 ? $one : $many;
        $way = $value < 0 ? 'fewer' : 'more';

        return abs($value).' '.$word.' '.$way;
    }
}
