<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Asset;
use App\Models\User;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::with(['user', 'asset'])
            ->latest()
            ->paginate(15);
        return view('admin.assignments.index', compact('assignments'));
    }

    public function create()
    {
        $employees = User::where('role', 'employee')->get();
        $assets = Asset::where('available_quantity', '>', 0)->get();
        return view('admin.assignments.create', compact('employees', 'assets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'asset_id' => 'required|exists:assets,id',
            'quantity' => 'required|integer|min:1',
            'assigned_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $asset = Asset::findOrFail($validated['asset_id']);

        if ($asset->available_quantity < $validated['quantity']) {
            return back()->with('error', 'Not enough assets available.');
        }

        Assignment::create($validated);

        $asset->decrement('available_quantity', $validated['quantity']);

        return redirect()->route('admin.assignments.index')
            ->with('success', 'Asset assigned successfully.');
    }

    public function returnAsset(Assignment $assignment)
    {
        if ($assignment->status === 'returned') {
            return back()->with('error', 'Asset already returned.');
        }

        $assignment->update([
            'status' => 'returned',
            'return_date' => now(),
        ]);

        $assignment->asset->increment('available_quantity', $assignment->quantity);

        return back()->with('success', 'Asset returned successfully.');
    }
}