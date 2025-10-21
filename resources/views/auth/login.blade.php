<!DOCTYPE html>
<html>
<head>
    <title>Login - Travel Planner</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('build/assets/app-DevpDCmt.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            overflow-x: hidden;
        }

        .main-container {
            width: 100%;
            min-height: 100vh;
            display: flex;
            position: relative;
        }

        .background-section {
            flex: 2;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%);
            @if(\App\Models\SystemSetting::get('auth_login_background'))
                background-image: url('{{ asset('storage/' . \App\Models\SystemSetting::get('auth_login_background')) }}');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            @endif
        }

        .form-section {
            flex: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            position: relative;
        }

        .decorative-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 6s ease-in-out infinite;
        }

        .circle-1 {
            width: 300px;
            height: 300px;
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .circle-2 {
            width: 200px;
            height: 200px;
            bottom: 15%;
            right: 10%;
            animation-delay: 2s;
        }

        .circle-3 {
            width: 150px;
            height: 150px;
            top: 50%;
            left: 15%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .welcome-content {
            position: relative;
            z-index: 3;
            text-align: center;
            color: white;
            padding: 2rem;
            max-width: 600px;
        }

        .welcome-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 4px 8px rgba(0,0,0,0.3);
            line-height: 1.2;
        }

        .welcome-subtitle {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 600;
            margin-bottom: 1.5rem;
            text-shadow: 0 4px 8px rgba(0,0,0,0.3);
            line-height: 1.2;
        }

        .welcome-description {
            font-size: clamp(1rem, 2vw, 1.25rem);
            opacity: 0.95;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            line-height: 1.6;
        }

        .form-container {
            width: 100%;
            max-width: 450px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            padding: 3rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        .form-subtitle {
            color: #1f2937;
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-input {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            background: white;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            transform: translateY(-1px);
        }

        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            font-size: 1rem;
            padding: 0.5rem;
            transition: color 0.2s ease;
        }

        .password-toggle:hover {
            color: #3b82f6;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
        }

        .checkbox {
            margin-right: 0.5rem;
            width: 18px;
            height: 18px;
            accent-color: #3b82f6;
        }

        .checkbox-label {
            font-size: 0.875rem;
            color: #374151;
            cursor: pointer;
        }

        .forgot-link {
            font-size: 0.875rem;
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .forgot-link:hover {
            color: #2563eb;
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            padding: 1rem 1.25rem;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .form-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e5e7eb;
        }

        .signup-text {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 1rem;
        }

        .signup-link {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .signup-link:hover {
            color: #2563eb;
        }

        .back-link {
            font-size: 0.875rem;
            color: #9ca3af;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .back-link:hover {
            color: #6b7280;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .main-container {
                flex-direction: column;
            }

            .background-section {
                flex: 1;
                min-height: 40vh;
                padding: 2rem;
            }

            .form-section {
                flex: 1;
                min-height: 60vh;
                padding: 1.5rem;
            }

            .form-container {
                max-width: 500px;
                padding: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .form-section {
                padding: 1rem;
            }

            .form-container {
                padding: 2rem;
                border-radius: 20px;
            }

            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }

            .welcome-content {
                padding: 1rem;
            }
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 1.5rem;
                border-radius: 16px;
            }

            .form-title {
                font-size: 1.5rem;
            }

            .form-subtitle {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Background Section -->
        <div class="background-section">
            <!-- Decorative Elements -->
            <div class="decorative-circle circle-1"></div>
            <div class="decorative-circle circle-2"></div>
            <div class="decorative-circle circle-3"></div>

            <!-- Welcome Content -->
            <div class="welcome-content">
                <h1 class="welcome-title">{{ \App\Models\SystemSetting::get('auth_login_title', 'Welcome to') }}</h1>
                <h2 class="welcome-subtitle">{{ \App\Models\SystemSetting::get('auth_login_subtitle', 'Travel Planner') }}</h2>
                <p class="welcome-description">{{ \App\Models\SystemSetting::get('auth_login_description', 'Plan your perfect journey with friends and family. Create unforgettable memories together.') }}</p>
            </div>
        </div>

        <!-- Form Section -->
        <div class="form-section">
            <div class="form-container">
                <!-- Form Header -->
                <div class="form-header">
                    <h1 class="form-title">Nice to see you again</h1>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Login Section Header -->
                    <div class="form-group">
                        <h2 class="form-subtitle">Login</h2>
                    </div>

                    <!-- Email Field -->
                    <div class="form-group">
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="username"
                               placeholder="Email or phone number"
                               class="form-input">
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <div class="password-container">
                            <input type="password"
                                   id="password"
                                   name="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="Enter password"
                                   class="form-input">
                            <button type="button"
                                    onclick="togglePassword()"
                                    class="password-toggle">
                                <i id="password-toggle-icon" class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="form-options">
                        <div class="checkbox-container">
                            <input id="remember_me"
                                   name="remember"
                                   type="checkbox"
                                   class="checkbox">
                            <label for="remember_me" class="checkbox-label">Remember me</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                    </div>

                    <!-- Sign In Button -->
                    <button type="submit" class="submit-btn">
                        Sign in
                    </button>
                </form>

                <!-- Form Footer -->
                <div class="form-footer">
                    <p class="signup-text">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="signup-link">Sign up now</a>
                    </p>
                    <a href="/" class="back-link">Back to Home</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('password-toggle-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                toggleIcon.className = 'fas fa-eye';
            }
        }
    </script>
</body>
</html>
