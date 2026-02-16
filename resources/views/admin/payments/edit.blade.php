@extends('layouts.admin')

@section('header', 'Edit Payment')

@section('content')
<div class="admin-panel animate-fade-in-up">
    <div class="admin-panel-header">
        <span>Edit Payment #{{ $payment->id }}</span>
    </div>
    <div class="admin-panel-content">
        <form method="POST" action="{{ route('admin.payments.update', $payment->id) }}" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">User</label>
                    <select name="user_id" required class="w-full px-3 py-2 bg-gym-gray border border-gray-600 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-gym-orange focus:border-transparent focus:text-gray-900">
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $payment->user_id == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Amount (DH)</label>
                    <input type="number" name="amount" step="0.01" min="0" required 
                           class="w-full px-3 py-2 bg-gym-gray border border-gray-600 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-gym-orange focus:border-transparent focus:text-gray-900"
                           value="{{ old('amount', $payment->amount) }}">
                    @error('amount')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Payment Method</label>
                    <select name="payment_method" required class="w-full px-3 py-2 bg-gym-gray border border-gray-600 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-gym-orange focus:border-transparent focus:text-gray-900">
                        <option value="cash" {{ $payment->payment_method == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="card" {{ $payment->payment_method == 'card' ? 'selected' : '' }}>Credit Card</option>
                        <option value="bank_transfer" {{ $payment->payment_method == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        <option value="check" {{ $payment->payment_method == 'check' ? 'selected' : '' }}>Check</option>
                    </select>
                    @error('payment_method')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Payment Date</label>
                    <input type="date" name="payment_date" required 
                           class="w-full px-3 py-2 bg-gym-gray border border-gray-600 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-gym-orange focus:border-transparent focus:text-gray-900"
                           value="{{ old('payment_date', $payment->payment_date->format('Y-m-d')) }}">
                    @error('payment_date')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Status</label>
                    <select name="status" required class="w-full px-3 py-2 bg-gym-gray border border-gray-600 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-gym-orange focus:border-transparent focus:text-gray-900">
                        <option value="completed" {{ $payment->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="pending" {{ $payment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="cancelled" {{ $payment->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Notes</label>
                    <textarea name="notes" rows="3" 
                              class="w-full px-3 py-2 bg-gym-gray border border-gray-600 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-gym-orange focus:border-transparent focus:text-gray-900"
                              placeholder="Optional notes...">{{ old('notes', $payment->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.payments.index') }}" 
                   class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-gym-orange text-white rounded-lg hover:bg-gym-orange-dark transition-colors">
                    Update Payment
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
