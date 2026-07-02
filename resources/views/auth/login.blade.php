<x-guest-layout>
    <!-- Top Icon (Login-in icon) -->
    <div class="auth-icon-top">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
            <polyline points="10 17 15 12 10 7"></polyline>
            <line x1="15" y1="12" x2="3" y2="12"></line>
        </svg>
    </div>

    <!-- Headers -->
    <h1 class="auth-title">Sign in with email</h1>
    <p class="auth-subtitle">Bring your creative visions to life. Manage your design orders in one place.</p>

    <!-- Session Status -->
    @if(session('status'))
        <div class="mb-4 text-sm font-medium text-green-600" style="background: #dcfce7; padding: 12px; border-radius: 8px;">
            {{ session('status') }}
        </div>
    @endif

    <!-- Error Messages -->
    @if($errors->any())
        <div class="mb-4 text-sm font-medium text-red-600 text-left" style="background: #fee2e2; padding: 12px; border-radius: 8px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="input-group">
            <svg class="input-icon-left" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <input id="email"
                   class="auth-input"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="Email">
        </div>

        <!-- Password -->
        <div class="input-group" style="margin-bottom: 8px;">
            <!-- Lock Icon -->
            <svg class="input-icon-left" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            
            <input id="password"
                   class="auth-input"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="Password">
            
            <!-- Eye Icon (clickable) -->
            <svg id="eyeIconLogin" class="input-icon-right"
                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                 onclick="togglePasswordVisibility()">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
            </svg>
        </div>

        <!-- Forgot Password Link -->
        @if (Route::has('password.request'))
            <a class="forgot-pwd" href="{{ route('password.request') }}">
                Forgot password?
            </a>
        @else
            <div style="height: 24px;"></div>
        @endif
        
        <!-- Remember Me (Hidden, but submitted as checked by default, or just omitted to keep UI clean like reference) -->
        <input type="hidden" name="remember" value="on">

        <!-- Submit Button -->
        <button type="submit" class="auth-btn">
            Get Started
        </button>
    </form>

    <!-- Bottom Link (Replacement for social icons) -->
    <div class="auth-link-alt">
        <span>Or create account</span>
    </div>
    <a href="{{ route('register') }}" style="display: block; margin-top: 16px; font-weight: 600; color: #ffffff; text-decoration: none;">
        Sign Up Now
    </a>

    <script>
        function togglePasswordVisibility() {
            const field = document.getElementById('password');
            const icon = document.getElementById('eyeIconLogin');

            if (field.type === 'password') {
                field.type = 'text';
                // Eye icon (visible)
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                `;
            } else {
                field.type = 'password';
                // Eye-off icon (hidden)
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                `;
            }
        }
    </script>
</x-guest-layout>
