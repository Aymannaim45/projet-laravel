<x-auth-layout>
    <div class="auth-title animate-delay-100">Mot de passe oublié?</div>
    <div class="auth-subtitle animate-delay-200">Entrez votre email et nous vous enverrons un lien de réinitialisation</div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6 animate-delay-300">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="gym-label">Adresse Email</label>
            <input id="email" 
                   class="gym-input" 
                   type="email" 
                   name="email" 
                   :value="old('email')" 
                   required 
                   autofocus 
                   placeholder="exemple@email.com">
            @error('email')
                <div class="input-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="gym-btn-primary">
            Envoyer le lien de réinitialisation
        </button>

        <!-- Back to Login -->
        <div class="text-center">
            <a href="{{ route('login') }}" class="auth-link">
                Retour à la connexion
            </a>
        </div>
    </form>
</x-auth-layout>
