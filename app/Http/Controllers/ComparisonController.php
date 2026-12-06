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
        ]);
    }
}
