<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use App\Models\Abonnement;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date');
        $search = $request->get('search');
        
        $payments = Payment::with(['user', 'processedByAdmin'])
            ->when($date, function ($query, $date) {
                $query->whereDate('payment_date', $date);
            })
            ->when($search, function ($query, $search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhere('payment_method', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%");
            })
            ->orderBy('payment_date', 'desc')
            ->paginate(15);
            
        $totalRevenue = $payments->sum('amount');
        
        return view('admin.payments.index', compact('payments', 'totalRevenue', 'date', 'search'));
    }
    
    public function create()
    {
        $users = User::where('role', 'user')->get();
        $abonnements = Abonnement::all();
        
        return view('admin.payments.create', compact('users', 'abonnements'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        
        $validated['processed_by_admin_id'] = auth()->id();
        $validated['status'] = 'completed';
        
        Payment::create($validated);
        
        return redirect()->route('admin.payments.index')->with('success', 'Payment recorded successfully');
    }
    
    public function show(Payment $payment)
    {
        $payment->load(['user', 'processedByAdmin']);
        
        return view('admin.payments.show', compact('payment'));
    }
    
    public function edit(Payment $payment)
    {
        $users = User::where('role', 'user')->get();
        
        return view('admin.payments.edit', compact('payment', 'users'));
    }
    
    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'payment_date' => 'required|date',
            'status' => 'required|string',
            'notes' => 'nullable|string',
        ]);
        
        $payment->update($validated);
        
        return redirect()->route('admin.payments.index')->with('success', 'Payment updated successfully');
    }
    
    public function destroy(Payment $payment)
    {
        $payment->delete();
        
        return redirect()->route('admin.payments.index')->with('success', 'Payment deleted successfully');
    }
    
    public function exportPdf(Request $request)
    {
        // Implementation for PDF export
        return redirect()->back()->with('info', 'PDF export feature coming soon');
    }
    
    public function exportExcel(Request $request)
    {
        // Implementation for Excel export
        return redirect()->back()->with('info', 'Excel export feature coming soon');
    }
}
