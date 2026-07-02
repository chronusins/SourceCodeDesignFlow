<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'DesignFlow') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            * {
                box-sizing: border-box;
                font-family: 'Inter', 'Poppins', sans-serif;
            }
            body {
                margin: 0;
                padding: 0;
                min-height: 100vh;
                background: linear-gradient(135deg, #0d0019 0%, #1e0040 50%, #2d0060 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
                color: #ffffff;
            }
            .brand-logo {
                position: absolute;
                top: 40px;
                left: 48px;
                display: flex;
                align-items: center;
                gap: 8px;
                font-weight: 700;
                font-size: 1.15rem;
                color: #ffffff;
                text-decoration: none;
                font-family: 'Poppins', sans-serif;
            }
            .brand-logo-icon {
                background: rgba(139, 92, 246, 0.2);
                color: #a78bfa;
                width: 28px;
                height: 28px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 6px;
                border: 1px solid rgba(139, 92, 246, 0.5);
            }
            
            .auth-card {
                background: rgba(45, 27, 105, 0.55);
                backdrop-filter: blur(24px);
                border-radius: 28px;
                padding: 48px 40px;
                width: 100%;
                max-width: 440px;
                box-shadow: 0 24px 50px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(139, 92, 246, 0.3) inset;
                text-align: center;
                position: relative;
            }

            /* Common Auth Elements */
            .auth-icon-top {
                background: rgba(139, 92, 246, 0.2);
                width: 48px;
                height: 48px;
                border-radius: 12px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                margin-bottom: 24px;
                color: #c4b5fd;
                border: 1px solid rgba(139, 92, 246, 0.5);
            }

            .auth-title {
                font-family: 'Poppins', sans-serif;
                font-size: 1.5rem;
                font-weight: 700;
                margin-bottom: 8px;
                color: #ffffff;
                letter-spacing: -0.02em;
            }

            .auth-subtitle {
                font-size: 0.85rem;
                color: #a78bfa;
                line-height: 1.5;
                margin-bottom: 32px;
                padding: 0 16px;
            }

            .input-group {
                position: relative;
                margin-bottom: 16px;
                text-align: left;
            }

            .input-icon-left {
                position: absolute;
                left: 16px;
                top: 50%;
                transform: translateY(-50%);
                color: #9ca3af;
                width: 18px;
                height: 18px;
                pointer-events: none;
            }

            .input-icon-right {
                position: absolute;
                right: 16px;
                top: 50%;
                transform: translateY(-50%);
                color: #9ca3af;
                width: 18px;
                height: 18px;
                cursor: pointer;
                transition: color 0.2s;
            }

            .input-icon-right:hover {
                color: #c4b5fd;
            }

            .auth-input {
                width: 100%;
                background: rgba(13, 0, 25, 0.4);
                border: 1px solid rgba(139, 92, 246, 0.3);
                border-radius: 12px;
                padding: 14px 16px 14px 44px;
                font-size: 0.9rem;
                color: #ffffff;
                outline: none;
                transition: all 0.2s;
            }

            .auth-input:focus {
                background: rgba(13, 0, 25, 0.7);
                border-color: #8b5cf6;
                box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.2);
            }

            .auth-input::placeholder {
                color: #6b7280;
                font-weight: 500;
            }

            .forgot-pwd {
                display: block;
                text-align: right;
                font-size: 0.8rem;
                font-weight: 600;
                color: #c4b5fd;
                text-decoration: none;
                margin-top: 8px;
                margin-bottom: 24px;
                transition: color 0.2s;
            }

            .forgot-pwd:hover {
                color: #ffffff;
            }

            .auth-btn {
                width: 100%;
                background: linear-gradient(135deg, #7c3aed, #6d28d9);
                color: white;
                border: none;
                border-radius: 12px;
                padding: 16px;
                font-size: 0.95rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s;
                font-family: 'Inter', sans-serif;
                box-shadow: 0 4px 15px rgba(124, 58, 237, 0.4);
            }

            .auth-btn:hover {
                background: linear-gradient(135deg, #6d28d9, #5b21b6);
                transform: translateY(-1px);
                box-shadow: 0 6px 20px rgba(124, 58, 237, 0.6);
            }

            .auth-link-alt {
                margin-top: 24px;
                font-size: 0.85rem;
                color: #a78bfa;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
            }

            .auth-link-alt::before, .auth-link-alt::after {
                content: '';
                height: 1px;
                width: 30px;
                background: rgba(139, 92, 246, 0.3);
                display: inline-block;
            }

            .auth-link-alt a {
                color: #ffffff;
                font-weight: 600;
                text-decoration: none;
            }

            .auth-link-alt a:hover {
                text-decoration: underline;
            }

            .bottom-right-icon {
                position: absolute;
                bottom: 30px;
                right: 40px;
                background: rgba(45, 27, 105, 0.5);
                backdrop-filter: blur(10px);
                border-radius: 50%;
                width: 48px;
                height: 48px;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                border: 1px solid rgba(139, 92, 246, 0.3);
            }
        </style>
    </head>
    <body>
        <!-- Top Left Logo -->
        <a href="/" class="brand-logo">
            <div class="brand-logo-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
            </div>
            DesignFlow
        </a>

        <!-- Center Card -->
        <div class="auth-card">
            {{ $slot }}
        </div>

        <!-- Bottom Right Decorative Icon (like the reference) -->
        <div class="bottom-right-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#c4b5fd" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M2.13 15.57a10 10 0 1 0 3.43-12.83l-5.32 5.32"></path></svg>
        </div>
    </body>
</html>
