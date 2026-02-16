<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Abonnement;
use Illuminate\Http\Request;

class AbonnementController extends Controller
{
    public function index()
    {
        $abonnements = Abonnement::orderBy('name')->get();
        return view('admin.abonnements.index', compact('abonnements'));
    }

    public function create()
    {
        return view('admin.abonnements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|string|max:50',
            'max_members' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        // Convert duration string to days
        $durationMap = [
            '1 mois' => 30,
            '3 mois' => 90,
            '6 mois' => 180,
            '1 an' => 365,
            '2 ans' => 730,
        ];
        
        $validated['duration_days'] = $durationMap[$validated['duration']] ?? 30;
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;
        
        // Remove the original duration field
        unset($validated['duration']);

        Abonnement::create($validated);
        return redirect()->route('admin.abonnements.index')->with('success', 'Abonnement créé avec succès!');
    }

    public function show(string $id)
    {
        $abonnement = Abonnement::findOrFail($id);
        return view('admin.abonnements.show', compact('abonnement'));
    }

    public function edit(string $id)
    {
        $abonnement = Abonnement::findOrFail($id);
        return view('admin.abonnements.edit', compact('abonnement'));
    }

    public function update(Request $request, string $id)
    {
        $abonnement = Abonnement::findOrFail($id);
        
        // Debug: Log all request data
        \Log::info('=== ABONNEMENT UPDATE DEBUG ===');
        \Log::info('Request data:', $request->all());
        \Log::info('Abonnement ID: ' . $id);
        \Log::info('Current abonnement data:', $abonnement->toArray());
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|string|max:50',
            'max_members' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        // Convert duration string to days (same as store method)
        $durationMap = [
            '1 mois' => 30,
            '3 mois' => 90,
            '6 mois' => 180,
            '1 an' => 365,
            '2 ans' => 730,
        ];
        
        $validated['duration_days'] = $durationMap[$validated['duration']] ?? 30;
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;
        
        // Remove the original duration field
        unset($validated['duration']);
        
        \Log::info('Validated data for update:', $validated);
        
        $result = $abonnement->update($validated);
        
        \Log::info('Update result: ' . ($result ? 'SUCCESS' : 'FAILED'));
        \Log::info('Updated abonnement data:', $abonnement->fresh()->toArray());
        \Log::info('=== END DEBUG ===');

        return redirect()->route('admin.abonnements.index')->with('success', 'Abonnement mis à jour avec succès!');
    }

    public function destroy(string $id)
    {
        $abonnement = Abonnement::findOrFail($id);
        $abonnement->delete();
        return redirect()->route('admin.abonnements.index')->with('success', 'Abonnement deleted successfully!');
    }
}
