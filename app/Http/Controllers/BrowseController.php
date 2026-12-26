<?php

namespace App\Http\Controllers;

use App\Support\Catalogue;
use Illuminate\Http\Request;

class BrowseController extends Controller
{
    public function competition(Request $request)
    {
        if ($request->hasAny(['match', 'team', 'player', 'ask'])) {
            return redirect()->route('matchups', array_filter(
                $request->query(),
                fn ($value) => $value !== null && $value !== ''
            ));
        }

        $data = $this->pack($request, 'competition');
        $pager = $this->pager($data['matches'], $request, 40);
        $data['pageMatches'] = $pager['rows'];
        $data = array_merge($data, $pager);

        return view('browse.competition', $data);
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
        $pager = $this->pager($found['played'], $request, 8);
        $found['played'] = $pager['rows'];
        $data['team'] = $found;
        $data = array_merge($data, $pager);

        return view('browse.team', $data);
    }

    public function players(Request $request)
    {
        $data = $this->pack($request, 'players');
        $view = $request->query('view') === 'bowling' ? 'bowling' : 'batting';
        $data['view'] = $view;
        $pager = $this->pager(Catalogue::players($data['matches'], $view), $request, 40);
        $data['rows'] = $pager['rows'];
        $data = array_merge($data, $pager);

        return view('browse.players', $data);
    }

    public function leaderboards(Request $request)
    {
        $data = $this->pack($request, 'leaderboards');
        $view = $request->query('view') === 'bowling' ? 'bowling' : 'batting';
        $data['view'] = $view;
        $pager = $this->pager(Catalogue::players($data['matches'], $view), $request, 50);
        $data['rows'] = $pager['rows'];
        $data['rankOffset'] = $pager['from'] > 0 ? $pager['from'] - 1 : 0;
        $data = array_merge($data, $pager);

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

    private function pager(array $rows, Request $request, int $perPage): array
    {
        $total = count($rows);
        $pages = max(1, (int) ceil($total / $perPage));
        $pageNo = max(1, min($pages, (int) $request->query('page', 1)));
        $offset = ($pageNo - 1) * $perPage;

        return [
            'rows' => array_slice($rows, $offset, $perPage),
            'pageNo' => $pageNo,
            'pages' => $pages,
            'total' => $total,
            'from' => $total === 0 ? 0 : $offset + 1,
            'to' => min($total, $offset + $perPage),
        ];
    }
}
