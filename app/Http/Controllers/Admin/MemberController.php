<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $members = User::where('role', 'user')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('cin', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('admin.members.index', compact('members', 'search'));
    }
    
    public function create()
    {
        return view('admin.members.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'telephone' => 'nullable|string|max:20',
            'cin' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
            'status' => 'nullable|in:active,inactive',
        ]);
        
        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'user';
        $validated['created_by_admin_id'] = auth()->id();
        
        try {
            $user = User::create($validated);
            
            return redirect()
                ->route('admin.members.index')
                ->with('success', "Member '{$user->name}' created successfully.");
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error creating member: ' . $e->getMessage());
        }
    }
    
    public function show(User $member)
    {
        return view('admin.members.show', compact('member'));
    }
    
    public function edit(User $member)
    {
        return view('admin.members.edit', compact('member'));
    }
    
    public function update(Request $request, User $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $member->id,
            'telephone' => 'nullable|string|max:20',
            'cin' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
            'status' => 'nullable|string|in:active,inactive',
        ]);
        
        $member->update($validated);
        
        return redirect()->route('admin.members.index')->with('success', 'Member updated successfully');
    }
    
    public function destroy(User $member)
    {
        $member->delete();
        
        return redirect()->route('admin.members.index')->with('success', 'Member deleted successfully');
    }
}
