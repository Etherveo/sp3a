<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
public function index(Request $request)
    {
        $query = Incident::with(['user', 'alsintan', 'transaction']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('full_name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('sort')) {
            if ($request->sort === 'terlama') {
                $query->oldest();
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        $incidents = $query->get();

        return view('admin.incident.index', compact('incidents'));
    }

    public function show(Incident $incident)
    {
        $incident->load(['user', 'alsintan', 'transaction']);
        return view('admin.incident.show', compact('incident'));
    }

    public function update(Request $request, Incident $incident)
    {
        $validated = $request->validate([
            'status' => 'required|in:reviewed,resolved',
            'admin_reply' => 'required|string', 
        ]);

        $incident->update($validated);

        return redirect()->route('admin.incident.index')
                         ->with('success', 'Tanggapan insiden berhasil dikirim dan status diperbarui.');
    }
}