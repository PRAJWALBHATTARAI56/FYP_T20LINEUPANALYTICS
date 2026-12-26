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
        $group = Catalogue::side((string) $request->input('side', $request->query('side', 'men')));

        if ($request->isMethod('post')) {
            $request->session()->put('comparison', [
                'match' => (string) $request->input('match', ''),
                'team' => (string) $request->input('team', ''),
                'player' => (string) $request->input('player', ''),
                'ask' => trim((string) $request->input('ask', '')),
                'competition' => trim((string) $request->input('competition', '')),
                'season' => trim((string) $request->input('season', '')),
            ]);

            return redirect()->route('matchups', $group === 'women' ? ['side' => 'women'] : [], 303);
        }

        if ($request->hasAny(['match', 'team', 'player', 'ask', 'competition', 'season'])) {
            $current = $request->session()->get('comparison', []);
            foreach (['match', 'team', 'player', 'ask', 'competition', 'season'] as $key) {
                if ($request->exists($key)) {
                    $current[$key] = trim((string) $request->query($key, ''));
                }
            }
            if ($request->exists('match') && ! $request->exists('competition') && ! $request->exists('season')) {
                $current['competition'] = '';
                $current['season'] = '';
            }
            $request->session()->put('comparison', $current);

            return redirect()->route('matchups', $group === 'women' ? ['side' => 'women'] : [], 303);
        }

        $choice = $request->session()->get('comparison', []);
        $competition = trim((string) ($choice['competition'] ?? ''));
        $season = trim((string) ($choice['season'] ?? ''));
        $matches = Catalogue::choices($group, $competition, $season);
        if ($group !== 'women' && $competition === '' && $season === '') {
            $matches = array_merge(SampleMatches::all(), $matches);
        }

        if ($matches === []) {
            return view('browse.unavailable', [
                'page' => 'matchups',
                'side' => $group,
                'title' => 'Matchups',
                'message' => $group === 'women' ? 'No women\'s matches are available for this filter.' : 'No matches are available for this filter.',
            ]);
        }

        $selectedId = (string) ($choice['match'] ?? $matches[0]['id']);
        $ids = array_column($matches, 'id');
        if (! in_array($selectedId, $ids, true)) {
            $selectedId = (string) $matches[0]['id'];
        }

        $match = $this->loadMatch($selectedId, $group);
        $error = null;
        if ($match === null) {
            $match = $this->loadMatch((string) $matches[0]['id'], $group);
        }

        if ($match === null) {
            return view('browse.unavailable', [
                'page' => 'matchups',
                'side' => $group,
                'title' => 'Matchups',
                'message' => 'No matches are available to compare.',
            ]);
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
        $match['ball_count'] = $side['ball_count'];
        $match['batted'] = $side['batted'];
        $match['card'] = $side['batting'] ?? [];
        $match['attack'] = $side['bowling'] ?? [];
        $match['scoreboard'] = $match['scoreboard'] ?? [];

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
            'competition' => $competition,
            'season' => $season,
            'events' => Catalogue::events($group),
            'seasons' => Catalogue::seasons($group),
        ]);
    }

    private function loadMatch(string $id, string $group): ?array
    {
        foreach (SampleMatches::all() as $sample) {
            if ($sample['id'] === $id) {
                return $group === 'women' ? null : $sample;
            }
        }

        $match = CricsheetMatches::find($id);
        if ($match === null) {
            return null;
        }

        $gender = $group === 'women' ? 'female' : 'male';
        if (($match['gender'] ?? '') !== $gender) {
            return null;
        }

        return $match;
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
                'ball_count' => 0,
                'batted' => true,
                'batting' => [],
                'bowling' => [],
            ],
        ];
        $match['scoreboard'] = [[
            'team' => 'Sample XI',
            'runs' => $match['base']['runs'],
            'wickets' => $match['base']['wickets'],
            'ball_count' => 0,
            'innings_no' => 1,
        ]];
        $match['date'] = '';
        $match['venue'] = '';
        $match['event'] = 'Saved example';

        return $match;
    }

    private function reply(string $asked, array $player, ?string $standIn, array $match, ?array $after, ?array $difference): string
    {
        $question = strtolower(trim($asked));
        $name = $player['name'];
        $base = $match['base'];

        if (($match['source'] ?? '') === 'cricsheet') {
            $place = $standIn === null
                ? 'The match does not name a bench, so the place is left open.'
                : $standIn.' comes in.';
            if (! ($match['batted'] ?? true)) {
                return $name.' is in the '.$match['batting'].' XI. This team did not bat in the match, so there is no innings total.';
            }

            $fileLine = $name.' is taken out of the '.$match['batting'].' XI. '.$place.' The innings on the match is '.$base['runs'].' for '.$base['wickets'].'.';

            if ($question === '' || $question === 'who') {
                if ($standIn === null) {
                    return $name.' is taken out of the '.$match['batting'].' XI. No replacement is listed for this match, so the place stays empty.';
                }

                return $standIn.' comes in for '.$name.'. '.$standIn.' is the next listed '.$player['role'].'.';
            }

            if ($question === 'runs') {
                return 'The innings on the match is '.$base['runs'].' runs. There is no after-figure for '.$name.' removed.';
            }

            if ($question === 'wickets') {
                return 'The innings on the match is '.$base['wickets'].' wickets. There is no after-figure for '.$name.' removed.';
            }

            return $fileLine;
        }

        if ($after === null) {
            return 'I do not have an example figure for '.$name.'. Pick A. Sharma, J. Basnet or F. Lama on sample 1, or R. Oli, A. BK or W. Ghale on sample 2.';
        }

        $runsLine = $this->changeLine($difference['runs'], 'run', 'runs');
        $wicketsLine = $this->changeLine($difference['wickets'], 'wicket', 'wickets');

        if ($question === '') {
            return 'If '.$name.' is unavailable, '.$standIn.' comes in. The sample goes from '.$base['runs'].' for '.$base['wickets'].' to '.$after['runs'].' for '.$after['wickets'].'. That is '.$runsLine.' and '.$wicketsLine.'.';
        }

        if ($question === 'who') {
            return $standIn.' comes in for '.$name.'. '.$standIn.' is the next listed '.$player['role'].'.';
        }

        if ($question === 'runs') {
            return 'Original XI is '.$base['runs'].' runs. With '.$name.' removed it is '.$after['runs'].', so '.$runsLine.'.';
        }

        if ($question === 'wickets') {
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
