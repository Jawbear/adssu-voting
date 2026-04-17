<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'position_id' => 'required|exists:positions,id',
            'full_name' => 'required|max:100',
            'party' => 'nullable|max:100',
            'platform' => 'nullable',
        ]);

        $candidate = Candidate::create($request->only('position_id', 'full_name', 'party', 'platform'));

        $electionId = $candidate->position->election_id;
        return redirect()->route('elections.show', $electionId)->with('success', 'Candidate added successfully!');
    }

    public function destroy(Candidate $candidate)
    {
        $electionId = $candidate->position->election_id;
        $candidate->delete();
        return redirect()->route('elections.show', $electionId)->with('success', 'Candidate deleted successfully!');
    }
}
