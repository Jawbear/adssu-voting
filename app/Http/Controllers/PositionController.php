<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\Election;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'election_id' => 'required|exists:elections,id',
            'title' => 'required|max:100',
            'description' => 'nullable',
            'max_votes' => 'nullable|integer|min:1',
        ]);

        Position::create([
            'election_id' => $request->election_id,
            'title' => $request->title,
            'description' => $request->description,
            'max_votes' => $request->max_votes ?? 1,
            'display_order' => Position::where('election_id', $request->election_id)->count() + 1,
        ]);

        return redirect()->route('elections.show', $request->election_id)->with('success', 'Position added successfully!');
    }

    public function destroy(Position $position)
    {
        $electionId = $position->election_id;
        $position->delete();
        return redirect()->route('elections.show', $electionId)->with('success', 'Position deleted successfully!');
    }
}
