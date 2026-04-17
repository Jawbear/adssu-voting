<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoteController extends Controller
{
    public function showBallot(Election $election)
    {
        $user = auth()->user();

        if ($election->status !== 'active') {
            return redirect()->route('elections.index')->with('error', 'This election is not currently active.');
        }

        // Check program restriction
        if (!$election->isAccessibleBy($user)) {
            return redirect()->route('elections.index')->with('error', 'You are not eligible to vote in this election. It is restricted to specific programs.');
        }

        $hasVoted = Vote::where('voter_id', $user->id)
                        ->where('election_id', $election->id)
                        ->exists();

        $election->load('positions.candidates', 'programs');

        return view('elections.vote', compact('election', 'hasVoted'));
    }

    public function submitVote(Request $request, Election $election)
    {
        $user = auth()->user();

        // Check program restriction
        if (!$election->isAccessibleBy($user)) {
            return redirect()->route('elections.index')->with('error', 'You are not eligible to vote in this election.');
        }

        // Check if already voted
        $hasVoted = Vote::where('voter_id', $user->id)
                        ->where('election_id', $election->id)
                        ->exists();

        if ($hasVoted) {
            return redirect()->route('elections.index')->with('error', 'You have already voted in this election.');
        }

        $election->load('positions');

        $request->validate([
            'votes' => 'required|array',
            'votes.*' => 'required|exists:candidates,id',
        ]);

        DB::transaction(function () use ($request, $election, $user) {
            foreach ($request->votes as $positionId => $candidateId) {
                Vote::create([
                    'voter_id' => $user->id,
                    'election_id' => $election->id,
                    'position_id' => $positionId,
                    'candidate_id' => $candidateId,
                ]);
            }
        });

        return redirect()->route('elections.vote', $election)->with('success', '🎉 Your vote has been submitted successfully!');
    }

    public function results()
    {
        $user = auth()->user();

        if ($user->isVoter()) {
            // Voters see only closed elections they have program access to
            $elections = Election::with('programs')->where('status', 'closed')
                ->orderBy('created_at', 'desc')
                ->get()
                ->filter(function ($election) use ($user) {
                    return $election->isAccessibleBy($user);
                });
        } else {
            $elections = Election::with('programs')
                ->whereIn('status', ['active', 'closed'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('elections.results-index', compact('elections'));
    }

    public function showResults(Election $election)
    {
        $user = auth()->user();

        // Voters can only see closed election results
        if ($user->isVoter() && $election->status !== 'closed') {
            abort(403);
        }

        // Voters can only see results for elections they have program access to
        if ($user->isVoter() && !$election->isAccessibleBy($user)) {
            abort(403);
        }

        $election->load('programs');

        $results = DB::select("
            SELECT 
                p.id as position_id,
                p.title as position_title,
                c.id as candidate_id,
                c.full_name as candidate_name,
                c.party,
                COUNT(v.id) as vote_count
            FROM positions p
            LEFT JOIN candidates c ON c.position_id = p.id
            LEFT JOIN votes v ON v.candidate_id = c.id
            WHERE p.election_id = ?
            GROUP BY p.id, p.title, c.id, c.full_name, c.party
            ORDER BY p.display_order, vote_count DESC
        ", [$election->id]);

        $totalVoters = Vote::where('election_id', $election->id)->distinct('voter_id')->count('voter_id');

        // Program-aware eligible voter count
        if ($election->isOpenToAll()) {
            $eligibleVoters = \App\Models\User::where('role', 'voter')->where('status', 'active')->count();
        } else {
            $programIds = $election->programs()->pluck('programs.id');
            $eligibleVoters = \App\Models\User::where('role', 'voter')
                ->where('status', 'active')
                ->whereIn('program_id', $programIds)
                ->count();
        }

        $stats = [
            'total_voters' => $totalVoters,
            'eligible_voters' => $eligibleVoters,
            'turnout' => $eligibleVoters > 0 ? round(($totalVoters / $eligibleVoters) * 100, 1) : 0,
        ];

        // Group results by position
        $grouped = [];
        foreach ($results as $row) {
            $grouped[$row->position_title][] = $row;
        }

        return view('elections.results', compact('election', 'grouped', 'stats'));
    }
}
