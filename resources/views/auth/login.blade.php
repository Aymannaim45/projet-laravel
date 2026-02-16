<x-auth-layout>
    <div class="auth-title animate-delay-100">{{ __('auth.login') }}</div>
    <div class="auth-subtitle animate-delay-200">Access your Gym account</div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6 animate-delay-300">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="gym-label">{{ __('auth.email') }}</label>
            <input id="email" 
                   class="gym-input" 
                   type="email" 
                   name="email" 
                   :value="old('email')" 
                   required 
                   autofocus 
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
                   autocomplete="current-password"
                   placeholder="••••••••">
            @error('password')
                <div class="input-error">{{ $message }}</div>
            @enderror
        </div>

        
        <!-- Submit Button -->
        <button type="submit" class="gym-btn-primary">
            {{ __('auth.login') }}
        </button>

        <!-- Forgot Password -->
        <div class="text-center">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="auth-link">
                    {{ __('auth.forgot_password') }}
                </a>
            @endif
        </div>

        <!-- Register Link -->
        <div class="text-center mt-6 mb-4">
            <span class="text-gray-400 text-sm">Don't have an account yet?</span>
        </div>

        <div class="text-center">
            <a href="{{ route('register') }}" class="gym-btn-secondary">
                {{ __('auth.register') }}
            </a>
        </div>
    </form>
</x-auth-layout>
