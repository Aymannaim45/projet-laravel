@extends('layouts.admin')

@section('header', 'Payment Details')

@section('content')
<div class="admin-panel animate-fade-in-up">
    <div class="admin-panel-header">
        <span>Payment #{{ $payment->id }}</span>
    </div>
    <div class="admin-panel-content">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Payment Information -->
            <div>
                <h3 class="text-lg font-semibold text-white mb-4">Payment Information</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Amount</label>
                        <p class="text-white font-semibold">{{ number_format($payment->amount, 0, '.', ' ') }} DH</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Payment Method</label>
                        <p class="text-white capitalize">{{ $payment->payment_method }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Status</label>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                            @if($payment->status === 'completed' || $payment->status === 'PAID' || $payment->status === 'PAYÉ') bg-green-500/20 text-green-400 border border-green-500/30
                            @elseif($payment->status === 'pending') bg-yellow-500/20 text-yellow-400 border border-yellow-500/30
                            @else bg-red-500/20 text-red-400 border border-red-500/30 @endif">
                            @if($payment->status === 'PAID' || $payment->status === 'PAYÉ') Payé
                            @else {{ ucfirst($payment->status) }}
                            @endif
                        </span>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Payment Date</label>
                        <p class="text-white">{{ $payment->payment_date->format('d/m/Y') }}</p>
                    </div>
                    @if($payment->notes)
                        <div>
                            <label class="block text-sm font-medium text-gray-400">Notes</label>
                            <p class="text-white">{{ $payment->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- User Information -->
            <div>
                <h3 class="text-lg font-semibold text-white mb-4">User Information</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Name</label>
                        <p class="text-white">{{ $payment->user->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Email</label>
                        <p class="text-white">{{ $payment->user->email }}</p>
                    </div>
                    @if($payment->user->telephone)
                        <div>
                            <label class="block text-sm font-medium text-gray-400">Phone</label>
                            <p class="text-white">{{ $payment->user->telephone }}</p>
                        </div>
                    @endif
                    @if($payment->processedByAdmin)
                        <div>
                            <label class="block text-sm font-medium text-gray-400">Processed By</label>
                            <p class="text-white">{{ $payment->processedByAdmin->name }} ({{ $payment->processedByAdmin->email }})</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="mt-6 flex justify-end space-x-4">
            <a href="{{ route('admin.payments.index') }}" 
               class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                Back to Payments
            </a>
            <a href="{{ route('admin.payments.edit', $payment->id) }}" 
               class="px-4 py-2 bg-gym-orange text-white rounded-lg hover:bg-gym-orange-dark transition-colors">
                Edit Payment
            </a>
        </div>
    </div>
</div>
@endsection
