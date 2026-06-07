<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Program;
use App\Models\AuditLog;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class ElectionController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isVoter()) {
            // Only show active elections that the voter's program has access to
            $elections = Election::with('programs')->where('status', 'active')
                ->orderBy('created_at', 'desc')
                ->get()
                ->filter(function ($election) use ($user) {
                    return $election->isAccessibleBy($user);
                });

            return view('elections.voter-index', compact('elections'));
        }

        $elections = Election::with('programs')->orderBy('created_at', 'desc')->get();
        $programs = Program::orderBy('college')->orderBy('name')->get();
        return view('elections.index', compact('elections', 'programs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:200',
            'description' => 'nullable',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'program_ids' => 'nullable|array',
            'program_ids.*' => 'exists:programs,id',
        ]);

        $election = Election::create([
            'title' => $request->title,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'pending',
        ]);

        // Attach selected programs (if any — empty means open to all)
        if ($request->program_ids) {
            $election->programs()->attach($request->program_ids);
        }

        AuditLog::log('election.created', 'Created election: ' . $election->title, $election);

        return redirect()->route('elections.index')->with('success', 'Election created successfully!');
    }

    public function show(Election $election)
    {
        $election->load('positions.candidates', 'programs');
        $programs = Program::orderBy('college')->orderBy('name')->get();
        return view('elections.show', compact('election', 'programs'));
    }

    public function update(Request $request, Election $election)
    {
        $request->validate([
            'title' => 'required|max:200',
            'description' => 'nullable',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:pending,active,closed',
            'program_ids' => 'nullable|array',
            'program_ids.*' => 'exists:programs,id',
        ]);

        $originalStatus = $election->status;

        $election->update($request->only('title', 'description', 'start_date', 'end_date', 'status'));

        // Sync programs (empty array = open to all)
        $election->programs()->sync($request->program_ids ?? []);

        // Send email notifications on status change
        if ($originalStatus !== $election->status) {
            $notifier = app(NotificationService::class);
            if ($election->status === 'active') {
                $notifier->sendElectionActivated($election);
            } elseif ($election->status === 'closed') {
                $notifier->sendResultsPublished($election);
            }
        }

        AuditLog::log('election.updated', 'Updated election: ' . $election->title, $election);

        return redirect()->route('elections.index')->with('success', 'Election updated successfully!');
    }

    public function destroy(Election $election)
    {
        $title = $election->title;
        $election->delete();

        AuditLog::log('election.deleted', 'Deleted election: ' . $title);

        return redirect()->route('elections.index')->with('success', 'Election deleted successfully!');
    }

    public function dashboard()
    {
        return redirect()->route('elections.index');
    }
}
