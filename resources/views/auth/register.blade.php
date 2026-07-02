<x-guest-layout>
    <!-- Top Icon (Register-in icon) -->
    <div class="auth-icon-top">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="8.5" cy="7" r="4"></circle>
            <line x1="20" y1="8" x2="20" y2="14"></line>
            <line x1="23" y1="11" x2="17" y2="11"></line>
        </svg>
    </div>

    <!-- Heading -->
    <h1 class="auth-title">Create Account</h1>
    <p class="auth-subtitle">Join the creative community today</p>

    <!-- Error Messages -->
    @if($errors->any())
        <div class="auth-error-alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="input-group">
            <svg class="input-icon-left" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
            <input id="name"
                   class="auth-input"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   autofocus
                   autocomplete="name"
                   placeholder="Full Name">
        </div>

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
                   autocomplete="username"
                   placeholder="Email">
        </div>

        <!-- Password -->
        <div class="input-group">
            <svg class="input-icon-left" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            <input id="password"
                   class="auth-input"
                   type="password"
                   name="password"
                   required
                   autocomplete="new-password"
                   placeholder="Create a password"
                   oninput="checkPasswordStrength(this.value)">
            <!-- Eye Icon -->
            <svg id="eyeIcon1" class="input-icon-right"
                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                 onclick="togglePasswordVisibility('password', 'eyeIcon1')">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
            </svg>
        </div>

        <!-- Password Strength Indicator -->
        <div id="strengthContainer" style="display:none; margin-bottom: 1rem; margin-top: -0.5rem;">
            <div style="display: flex; gap: 4px; margin-bottom: 4px;">
                <div id="bar1" class="strength-bar" style="height: 5px; flex: 1; border-radius: 100px; transition: all 0.3s;"></div>
                <div id="bar2" class="strength-bar" style="height: 5px; flex: 1; border-radius: 100px; transition: all 0.3s;"></div>
                <div id="bar3" class="strength-bar" style="height: 5px; flex: 1; border-radius: 100px; transition: all 0.3s;"></div>
                <div id="bar4" class="strength-bar" style="height: 5px; flex: 1; border-radius: 100px; transition: all 0.3s;"></div>
            </div>
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <span id="strengthLabel" style="font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;"></span>
                <span id="strengthTip" style="font-size: 0.7rem; color: #9ca3af;"></span>
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="input-group">
            <svg class="input-icon-left" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            <input id="password_confirmation"
                   class="auth-input"
                   type="password"
                   name="password_confirmation"
                   required
                   autocomplete="new-password"
                   placeholder="Confirm password"
                   oninput="checkConfirmMatch()">
            <!-- Eye Icon -->
            <svg id="eyeIcon2" class="input-icon-right"
                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                 onclick="togglePasswordVisibility('password_confirmation', 'eyeIcon2')">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
            </svg>
        </div>

        <!-- Match indicator -->
        <div id="matchIndicator" style="display:none; font-size: 0.75rem; font-weight: 600; margin-top: -0.5rem; margin-bottom: 1rem;"></div>

        <!-- Submit Button -->
        <button type="submit" class="auth-submit-btn">
            Register
        </button>
    </form>

    <!-- Bottom Link -->
    <div class="auth-link-alt" style="margin-top: 16px;">
        <span>Already have an account?</span>
    </div>
    <a href="{{ route('login') }}" style="display: block; margin-top: 16px; font-weight: 600; color: #ffffff; text-decoration: none;">
        Sign In Now
    </a>

    <script>
        function togglePasswordVisibility(fieldId, iconId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(iconId);

            if (field.type === 'password') {
                field.type = 'text';
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                `;
            } else {
                field.type = 'password';
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                `;
            }
        }

        function checkPasswordStrength(password) {
            const container = document.getElementById('strengthContainer');
            const label = document.getElementById('strengthLabel');
            const tip = document.getElementById('strengthTip');
            const bars = [
                document.getElementById('bar1'),
                document.getElementById('bar2'),
                document.getElementById('bar3'),
                document.getElementById('bar4'),
            ];

            if (!password.length) {
                container.style.display = 'none';
                return;
            }
            container.style.display = 'block';

            let score = 0;
            if (password.length >= 8)  score++;
            if (password.length >= 12) score++;
            if (/[A-Z]/.test(password) && /[a-z]/.test(password)) score++;
            if (/[0-9]/.test(password)) score++;
            if (/[^A-Za-z0-9]/.test(password)) score++;
            score = Math.min(score, 4);

            const levels = [
                { color: '#ef4444', label: 'Very Weak', tip: 'Use at least 8 characters' },
                { color: '#f97316', label: 'Weak',      tip: 'Add uppercase & numbers' },
                { color: '#eab308', label: 'Fair',      tip: 'Add symbols for better security' },
                { color: '#22c55e', label: 'Strong',    tip: 'Great password!' },
                { color: '#6366f1', label: 'Very Strong', tip: 'Excellent! 💜' },
            ];

            const lvl = levels[score] || levels[0];

            bars.forEach((bar, i) => {
                if (i < score) {
                    bar.style.background = lvl.color;
                    bar.style.boxShadow = `0 0 6px ${lvl.color}80`;
                } else {
                    bar.style.background = '#e5e7eb';
                    bar.style.boxShadow = 'none';
                }
            });

            label.textContent = lvl.label;
            label.style.color = lvl.color;
            tip.textContent = lvl.tip;

            checkConfirmMatch();
        }

        function checkConfirmMatch() {
            const pw = document.getElementById('password').value;
            const confirm = document.getElementById('password_confirmation').value;
            const el = document.getElementById('matchIndicator');

            if (!confirm.length) { el.style.display = 'none'; return; }
            el.style.display = 'block';

            if (pw === confirm) {
                el.textContent = '✓ Passwords match';
                el.style.color = '#22c55e';
            } else {
                el.textContent = '✗ Passwords do not match';
                el.style.color = '#ef4444';
            }
        }
    </script>
</x-guest-layout>
