<?php

namespace App\Http\Controllers;

use App\Support\Catalogue;
use Illuminate\Http\Request;

class BrowseController extends Controller
{
    public function competition(Request $request)
    {
        if ($request->hasAny(['match', 'team', 'player', 'match_id', 'ask'])) {
            return redirect()->route('matchups', array_filter(
                $request->query(),
                fn ($value) => $value !== null && $value !== ''
            ));
        }

        return view('browse.competition', $this->pack($request, 'competition'));
    }

    public function teams(Request $request)
    {
        $data = $this->pack($request, 'teams');
        $data['rows'] = Catalogue::teams($data['matches']);

        return view('browse.teams', $data);
    }

    public function team(Request $request, string $team)
    {
        $data = $this->pack($request, 'teams');
        $found = Catalogue::team($data['matches'], $team);
        if ($found === null) {
            abort(404);
        }
        $data['team'] = $found;

        return view('browse.team', $data);
    }

    public function players(Request $request)
    {
        $data = $this->pack($request, 'players');
        $view = $request->query('view') === 'bowling' ? 'bowling' : 'batting';
        $data['view'] = $view;
        $data['rows'] = Catalogue::players($data['matches'], $view);

        return view('browse.players', $data);
    }

    public function leaderboards(Request $request)
    {
        $data = $this->pack($request, 'leaderboards');
        $view = $request->query('view') === 'bowling' ? 'bowling' : 'batting';
        $data['view'] = $view;
        $data['rows'] = Catalogue::players($data['matches'], $view);

        return view('browse.leaderboards', $data);
    }

    private function pack(Request $request, string $page): array
    {
        $side = Catalogue::side((string) $request->query('side', 'men'));
        $competition = trim((string) $request->query('competition', ''));
        $season = trim((string) $request->query('season', ''));
        $matches = Catalogue::scoped($side, $competition, $season);

        return [
            'page' => $page,
            'side' => $side,
            'competition' => $competition,
            'season' => $season,
            'events' => Catalogue::events($side),
            'seasons' => Catalogue::seasons($side),
            'matches' => $matches,
            'glance' => Catalogue::glance($matches),
        ];
    }
}
