<x-auth-layout>
    <div class="auth-title animate-delay-100">Réinitialiser le mot de passe</div>
    <div class="auth-subtitle animate-delay-200">Choisissez votre nouveau mot de passe</div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-6 animate-delay-300">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" class="gym-label">Adresse Email</label>
            <input id="email" 
                   class="gym-input" 
                   type="email" 
                   name="email" 
                   :value="old('email', $request->email)" 
                   required 
                   autofocus 
                   autocomplete="username"
                   placeholder="exemple@email.com">
            @error('email')
                <div class="input-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="gym-label">Nouveau mot de passe</label>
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
            <label for="password_confirmation" class="gym-label">Confirmer le mot de passe</label>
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
            Réinitialiser le mot de passe
        </button>

        <!-- Back to Login -->
        <div class="text-center">
            <a href="{{ route('login') }}" class="auth-link">
                Retour à la connexion
            </a>
        </div>
    </form>
</x-auth-layout>
