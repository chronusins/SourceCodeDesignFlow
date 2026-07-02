<x-guest-layout>
    <!-- Logo -->
    <div class="auth-logo">
        DESIGN<span>FLOW</span>
    </div>

    <!-- Heading -->
    <h1 class="auth-heading">Reset Password</h1>
    <p class="auth-subheading">Enter your email and we'll send you a reset link</p>

    <!-- Session Status -->
    @if(session('status'))
        <div class="auth-session-status">
            {{ session('status') }}
        </div>
    @endif

    <!-- Error Messages -->
    @if($errors->any())
        <div class="auth-error-alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="auth-input-group">
            <label for="email">Email</label>
            <input id="email"
                   class="auth-input"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   placeholder="Enter your email">
            <!-- Mail Icon -->
            <svg class="auth-input-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
            </svg>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="auth-submit-btn">
            Email Password Reset Link
        </button>
    </form>

    <!-- Bottom Link -->
    <div class="auth-bottom-link">
        <span>Remember your password?</span>
        <a href="{{ route('login') }}">Back to login</a>
    </div>
</x-guest-layout>
