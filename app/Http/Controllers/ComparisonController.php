<?php

namespace App\Http\Controllers;

use App\Support\SampleMatches;
use Illuminate\Http\Request;

class ComparisonController extends Controller
{
    public function index(Request $request)
    {
        $matches = SampleMatches::all();
        $typed = trim((string) $request->query('match_id', ''));
        $selectedId = $typed !== '' ? $typed : (string) $request->query('match', $matches[0]['id']);

        $match = null;
        foreach ($matches as $item) {
            if ($item['id'] === $selectedId) {
                $match = $item;
                break;
            }
        }

        $error = null;
        if ($match === null) {
            $error = 'No sample match with id '.$selectedId.'.';
            $match = $matches[0];
        }

        $playerName = (string) $request->query('player', $match['xi'][0]['name']);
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

        $standIn = $match['bench'][$player['role']];
        $original = array_column($match['xi'], 'name');
        $edited = [];
        foreach ($match['xi'] as $item) {
            $edited[] = $item['name'] === $player['name'] ? $standIn : $item['name'];
        }

        $after = $match['after'][$player['name']] ?? null;
        $difference = null;
        if ($after === null) {
            $error = $error ?: 'This page has an example figure only for some names in the XI.';
        } else {
            $difference = [
                'runs' => $after['runs'] - $match['base']['runs'],
                'wickets' => $after['wickets'] - $match['base']['wickets'],
            ];
        }

        $asked = trim((string) $request->query('ask', ''));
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
        ]);
    }

    private function reply(string $asked, array $player, string $standIn, array $match, ?array $after, ?array $difference): string
    {
        $question = strtolower($asked);
        $name = $player['name'];
        $base = $match['base'];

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
