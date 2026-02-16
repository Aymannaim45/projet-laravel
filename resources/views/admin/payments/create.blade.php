@extends('layouts.admin')

@section('header', 'Create Payment')

@section('content')
<div class="admin-panel animate-fade-in-up">
    <div class="admin-panel-header">
        <span>Create New Payment</span>
    </div>
    <div class="admin-panel-content">
        <form method="POST" action="{{ route('admin.payments.store') }}" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">User</label>
                    <select name="user_id" required class="w-full px-3 py-2 bg-gym-gray border border-gray-600 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-gym-orange focus:border-transparent focus:text-gray-900">
                        <option value="">Select User</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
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
                           placeholder="0.00">
                    @error('amount')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Payment Method</label>
                    <select name="payment_method" required class="w-full px-3 py-2 bg-gym-gray border border-gray-600 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-gym-orange focus:border-transparent focus:text-gray-900">
                        <option value="cash">Cash</option>
                        <option value="card">Credit Card</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="check">Check</option>
                    </select>
                    @error('payment_method')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Payment Date</label>
                    <input type="date" name="payment_date" required 
                           class="w-full px-3 py-2 bg-gym-gray border border-gray-600 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-gym-orange focus:border-transparent focus:text-gray-900"
                           value="{{ old('payment_date', now()->format('Y-m-d')) }}">
                    @error('payment_date')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Notes</label>
                    <textarea name="notes" rows="3" 
                              class="w-full px-3 py-2 bg-gym-gray border border-gray-600 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-gym-orange focus:border-transparent focus:text-gray-900"
                              placeholder="Optional notes...">{{ old('notes') }}</textarea>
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
                    Create Payment
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
