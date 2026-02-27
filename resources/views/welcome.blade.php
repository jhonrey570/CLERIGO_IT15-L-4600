<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Ebolt') }}</title>
    
   
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            *, *::before, *::after {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            :root {
                --sky-start: #b8ddf5;
                --sky-mid: #cceafa;
                --sky-end: #eef8ff;
                --card-bg: rgba(255, 255, 255, 0.78);
                --card-border: rgba(255, 255, 255, 0.88);
                --input-bg: rgba(242, 249, 254, 0.75);
                --input-border: rgba(170, 210, 232, 0.65);
                --input-focus-border: #4aa0cc;
                --input-focus-shadow: rgba(74, 160, 204, 0.13);
                --text-dark: #0c1c2c;
                --text-muted: #6a8fa8;
                --text-icon: #90b8cc;
                --btn-dark-from: #1a2c3d;
                --btn-dark-to: #0f1f2e;
                --link-color: #1a6aaa;
                --divider: rgba(170, 210, 232, 0.5);
            }

            html, body {
                min-height: 100vh;
                font-family: 'DM Sans', system-ui, sans-serif;
                background: linear-gradient(160deg, var(--sky-start) 0%, var(--sky-mid) 25%, #dff2fc 50%, var(--sky-end) 70%, #d8eef8 100%);
            }

            body {
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
                overflow-x: hidden;
                margin: 0;
                padding: 0;
            }

            .sky-bg {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                pointer-events: none;
                z-index: 0;
            }

            .logo {
                position: fixed;
                top: 22px;
                left: 22px;
                display: flex;
                align-items: center;
                gap: 8px;
                z-index: 20;
                text-decoration: none;
            }

            .logo-mark {
                width: 30px;
                height: 30px;
                background: white;
                border-radius: 7px;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 1px 5px rgba(0, 0, 0, 0.10);
                font-weight: 800;
                font-size: 14px;
                color: #0f2030;
            }

            .logo-name {
                font-weight: 700;
                font-size: 15px;
                color: #0f2030;
                letter-spacing: -0.2px;
            }

            .card {
                background: var(--card-bg);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border-radius: 22px;
                box-shadow: 0 8px 48px rgba(80, 140, 190, 0.16),
                            0 2px 12px rgba(80, 140, 190, 0.10),
                            inset 0 1px 0 rgba(255, 255, 255, 0.9);
                border: 1px solid var(--card-border);
                padding: 44px 38px 36px;
                width: 100%;
                max-width: 390px;
                position: relative;
                z-index: 10;
            }

            .card-icon {
                width: 50px;
                height: 50px;
                background: white;
                border-radius: 13px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 22px;
                box-shadow: 0 2px 12px rgba(80, 140, 190, 0.14);
                border: 1px solid rgba(180, 215, 235, 0.5);
            }

            .card-title {
                text-align: center;
                font-size: 21px;
                font-weight: 700;
                color: var(--text-dark);
                margin-bottom: 8px;
                letter-spacing: -0.5px;
            }

            .card-subtitle {
                text-align: center;
                font-size: 13px;
                color: var(--text-muted);
                margin-bottom: 28px;
                line-height: 1.6;
            }

            .input-group {
                margin-bottom: 11px;
            }

            .input-wrap {
                display: flex;
                align-items: center;
                background: var(--input-bg);
                border: 1.5px solid var(--input-border);
                border-radius: 11px;
                padding: 0 14px;
                transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
            }

            .input-wrap:focus-within {
                background: rgba(255, 255, 255, 1);
                border-color: var(--input-focus-border);
                box-shadow: 0 0 0 3.5px var(--input-focus-shadow);
            }

            .input-wrap svg {
                flex-shrink: 0;
                color: var(--text-icon);
            }

            .input-wrap input {
                flex: 1;
                border: none;
                background: transparent;
                outline: none;
                font-size: 14px;
                color: var(--text-dark);
                padding: 12px 10px;
                font-family: inherit;
                width: 100%;
            }

            .input-wrap input::placeholder {
                color: #9bb5c8;
            }

            .toggle-pw {
                background: none;
                border: none;
                cursor: pointer;
                color: var(--text-icon);
                display: flex;
                align-items: center;
                padding: 4px;
                transition: color 0.15s;
            }

            .toggle-pw:hover {
                color: #4aa0cc;
            }

            .forgot-row {
                text-align: right;
                margin-bottom: 22px;
            }

            .forgot-link {
                font-size: 12.5px;
                color: #3a7aaa;
                text-decoration: none;
                font-weight: 500;
            }

            .forgot-link:hover {
                text-decoration: underline;
            }

            .btn-primary {
                width: 100%;
                padding: 13.5px;
                background: linear-gradient(135deg, var(--btn-dark-from) 0%, var(--btn-dark-to) 100%);
                color: white;
                border: none;
                border-radius: 11px;
                font-size: 14.5px;
                font-weight: 600;
                cursor: pointer;
                letter-spacing: 0.05px;
                box-shadow: 0 4px 18px rgba(10, 25, 40, 0.28);
                transition: transform 0.15s, box-shadow 0.15s, background 0.15s;
                font-family: inherit;
            }

            .btn-primary:hover {
                background: linear-gradient(135deg, #243545 0%, #162230 100%);
                transform: translateY(-1px);
                box-shadow: 0 6px 22px rgba(10, 25, 40, 0.32);
            }

            .btn-primary:active {
                transform: translateY(0);
                box-shadow: 0 3px 12px rgba(10, 25, 40, 0.24);
            }

            .divider {
                display: flex;
                align-items: center;
                margin: 20px 0 16px;
                gap: 12px;
            }

            .divider-line {
                flex: 1;
                height: 1px;
                background: var(--divider);
            }

            .divider-text {
                font-size: 12px;
                color: var(--text-icon);
                white-space: nowrap;
            }

            .social-row {
                display: flex;
                gap: 10px;
            }

            .btn-social {
                flex: 1;
                padding: 11px;
                background: rgba(255, 255, 255, 0.75);
                border: 1.5px solid rgba(180, 215, 235, 0.55);
                border-radius: 11px;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 1px 4px rgba(80, 140, 190, 0.07);
                transition: all 0.15s;
            }

            .btn-social:hover {
                background: rgba(255, 255, 255, 1);
                border-color: rgba(100, 170, 210, 0.55);
                box-shadow: 0 3px 12px rgba(80, 140, 190, 0.14);
                transform: translateY(-1px);
            }

            .btn-social:active {
                transform: translateY(0);
            }

            .signup-text {
                text-align: center;
                font-size: 13px;
                color: var(--text-muted);
                margin-top: 20px;
            }

            .signup-text a {
                color: var(--link-color);
                font-weight: 600;
                text-decoration: none;
                margin-left: 4px;
            }

            .signup-text a:hover {
                text-decoration: underline;
            }

            .error-message {
                display: block;
                margin-top: 5px;
                font-size: 12px;
                color: #e05a5a;
            }

            @media (max-width: 440px) {
                .card {
                    margin: 16px;
                    padding: 36px 24px 28px;
                }
            }
        </style>
    @endif
</head>
<body>

    
    <svg class="sky-bg" viewBox="0 0 1400 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
        <g opacity="0.60">
            <ellipse cx="1150" cy="110" rx="240" ry="75" fill="white"/>
            <ellipse cx="1020" cy="125" rx="160" ry="68" fill="white"/>
            <ellipse cx="1260" cy="130" rx="140" ry="58" fill="white"/>
            <ellipse cx="1100" cy="152" rx="200" ry="50" fill="white"/>
        </g>
        <g opacity="0.42">
            <ellipse cx="1300" cy="350" rx="140" ry="48" fill="white"/>
            <ellipse cx="1200" cy="362" rx="100" ry="42" fill="white"/>
            <ellipse cx="1390" cy="368" rx="110" ry="38" fill="white"/>
        </g>
        <g opacity="0.50">
            <ellipse cx="80" cy="750" rx="180" ry="60" fill="white"/>
            <ellipse cx="-20" cy="768" rx="130" ry="52" fill="white"/>
            <ellipse cx="200" cy="775" rx="120" ry="46" fill="white"/>
        </g>
        <g opacity="0.36">
            <ellipse cx="160" cy="180" rx="150" ry="50" fill="white"/>
            <ellipse cx="60" cy="195" rx="100" ry="44" fill="white"/>
            <ellipse cx="255" cy="200" rx="90" ry="38" fill="white"/>
        </g>
        <g opacity="0.10" transform="translate(1050,55) rotate(-8)">
            <polygon points="0,6 48,0 60,6 48,12" fill="#5a9ec8"/>
            <polygon points="18,6 30,-8 36,-6 26,6" fill="#5a9ec8"/>
            <polygon points="24,6 34,20 30,21 22,6" fill="#5a9ec8"/>
        </g>
        <ellipse cx="700" cy="920" rx="950" ry="210" fill="white" opacity="0.18"/>
    </svg>

 
    <a href="/" class="logo">
        <div class="logo-mark">E</div>
        <span class="logo-name">Ebolt</span>
    </a>

    <div class="card">

        <div class="card-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                 stroke="#1a4a72" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                <polyline points="10 17 15 12 10 7"/>
                <line x1="15" y1="12" x2="3" y2="12"/>
            </svg>
        </div>

        <h1 class="card-title">Sign in with email</h1>
        <p class="card-subtitle">
            Make a new doc to bring your words, data,<br>
            and teams together. For free
        </p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

           
            <div class="input-group">
                <div class="input-wrap">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                    <input
                        type="email"
                        name="email"
                        placeholder="Email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >
                </div>
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

       
            <div class="input-group">
                <div class="input-wrap">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Password"
                        autocomplete="current-password"
                        required
                    >
                    <button type="button" class="toggle-pw" onclick="togglePassword()" aria-label="Toggle password visibility">
                        <svg id="eye-icon" width="16" height="16" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

        
            <div class="forgot-row">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                @endif
            </div>

          
            <button type="submit" class="btn-primary">Get Started</button>
        </form>

        <div class="divider">
            <div class="divider-line"></div>
            <span class="divider-text">Or sign in with</span>
            <div class="divider-line"></div>
        </div>

      
        <div class="social-row">
        
            <button type="button" class="btn-social" title="Sign in with Google">
                <svg width="18" height="18" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
            </button>

        
            <button type="button" class="btn-social" title="Sign in with Facebook">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="#1877F2">
                    <path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.41c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.97h-1.514c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/>
                </svg>
            </button>

      
            <button type="button" class="btn-social" title="Sign in with Apple">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="#000">
                    <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
                </svg>
            </button>
        </div>

        @if (Route::has('register'))
            <p class="signup-text">
                Don't have an account?
                <a href="{{ route('register') }}">Sign up</a>
            </p>
        @endif

    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
            }
        }
    </script>

</body>
</html>