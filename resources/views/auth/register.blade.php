<x-auth-layout>
    <div class="auth-title animate-delay-100">{{ __('auth.register') }}</div>
    <div class="auth-subtitle animate-delay-200">Join Gym today</div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6 animate-delay-300">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="gym-label">{{ __('auth.name') }}</label>
            <input id="name" 
                   class="gym-input" 
                   type="text" 
                   name="name" 
                   :value="old('name')" 
                   required 
                   autofocus 
                   autocomplete="name"
                   placeholder="John Doe">
            @error('name')
                <div class="input-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="gym-label">{{ __('auth.email') }}</label>
            <input id="email" 
                   class="gym-input" 
                   type="email" 
                   name="email" 
                   :value="old('email')" 
                   required 
                   autocomplete="username"
                   placeholder="example@email.com">
            @error('email')
                <div class="input-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="gym-label">{{ __('auth.password') }}</label>
            <input id="password" 
                   class="gym-input"
                   type="password"
                   name="password"
                   required 
                   autocomplete="new-password"
                   placeholder="••••••••">
            @error('password')
                <div class="input-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="gym-label">{{ __('auth.confirm_password') }}</label>
            <input id="password_confirmation" 
                   class="gym-input"
                   type="password"
                   name="password_confirmation" 
                   required 
                   autocomplete="new-password"
                   placeholder="••••••••">
            @error('password_confirmation')
                <div class="input-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="gym-btn-primary">
            {{ __('auth.register') }}
        </button>

        <!-- Login Link -->
        <div class="text-center mt-6 mb-4">
            <span class="text-gray-400 text-sm">Already have an account?</span>
        </div>

        <div class="text-center">
            <a href="{{ route('login') }}" class="gym-btn-secondary">
                {{ __('auth.login') }}
            </a>
        </div>
    </form>
</x-auth-layout>
