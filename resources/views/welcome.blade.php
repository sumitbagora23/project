<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Auth Portal - Laravel Backend</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --primary-rgb: 99, 102, 241;
            --bg-dark: #09090b;
            --card-bg: rgba(20, 20, 25, 0.6);
            --border-color: rgba(255, 255, 255, 0.08);
            --text-main: #f4f4f5;
            --text-muted: #a1a1aa;
            --error: #ef4444;
            --success: #10b981;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            position: relative;
        }

        /* Abstract glowing background shapes */
        .glowing-bg {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .glow-circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
        }

        .glow-circle-1 {
            width: 400px;
            height: 400px;
            background: var(--primary);
            top: -100px;
            left: -100px;
            animation: float 8s ease-in-out infinite alternate;
        }

        .glow-circle-2 {
            width: 500px;
            height: 500px;
            background: #ec4899;
            bottom: -150px;
            right: -100px;
            animation: float 10s ease-in-out infinite alternate-reverse;
        }

        @keyframes float {
            0% { transform: translateY(0) scale(1); }
            100% { transform: translateY(40px) scale(1.1); }
        }

        .container {
            z-index: 10;
            width: 100%;
            max-width: 460px;
            padding: 20px;
        }

        /* Glassmorphism Card */
        .auth-card {
            background: var(--card-bg);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            position: relative;
            overflow: hidden;
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -50%;
            width: 200%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.03),
                transparent
            );
            transform: skewX(-15deg);
            transition: 0.75s;
            pointer-events: none;
        }

        .auth-card:hover::before {
            left: 120%;
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 28px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--primary), #ec4899);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            box-shadow: 0 8px 16px rgba(99, 102, 241, 0.3);
        }

        .brand-name {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.5px;
            background: linear-gradient(to right, #ffffff, #d4d4d8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-meta {
            text-align: center;
            margin-bottom: 32px;
        }

        .header-meta h2 {
            font-size: 20px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 6px;
        }

        .header-meta p {
            font-size: 14px;
            color: var(--text-muted);
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 22px;
            position: relative;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-main);
            margin-bottom: 8px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 16px;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            background: rgba(9, 9, 11, 0.4);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 14px 46px 14px 46px;
            color: white;
            font-size: 15px;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
            background: rgba(9, 9, 11, 0.6);
        }

        /* Password Eye Toggle Button */
        .password-toggle-btn {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            outline: none;
            padding: 4px;
        }

        .password-toggle-btn:hover {
            color: white;
        }

        /* Button Styling */
        .btn {
            width: 100%;
            background: var(--primary);
            border: none;
            color: white;
            padding: 14px 20px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
            position: relative;
            overflow: hidden;
        }

        .btn:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.3);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-loading {
            width: 20px;
            height: 20px;
            border: 2.5px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            display: none;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Status Alerts */
        .alert {
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 14px;
            margin-bottom: 24px;
            display: none;
            align-items: flex-start;
            gap: 12px;
            animation: slideDown 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: #a7f3d0;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Demo Fill Badge */
        .demo-badge {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 12px 16px;
            margin-top: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
        }

        .demo-badge span {
            color: var(--text-muted);
        }

        .demo-btn {
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
        }

        .demo-btn:hover {
            background: var(--primary);
            color: white;
        }

        /* Success Results overlay */
        .results-overlay {
            display: none;
            flex-direction: column;
            align-items: center;
            text-align: center;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .success-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: rgba(16, 185, 129, 0.1);
            border: 2px solid var(--success);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--success);
            font-size: 28px;
            margin-bottom: 20px;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.2);
            animation: pulseSuccess 2s infinite;
        }

        @keyframes pulseSuccess {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .result-box {
            background: rgba(9, 9, 11, 0.5);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 16px;
            width: 100%;
            text-align: left;
            margin-top: 20px;
            font-size: 14px;
        }

        .result-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .result-row:last-child {
            border: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .result-label {
            color: var(--text-muted);
            font-weight: 500;
        }

        .result-val {
            color: white;
            font-weight: 600;
        }

        .token-box {
            margin-top: 14px;
            font-family: monospace;
            background: #09090b;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 12px;
            word-break: break-all;
            border: 1px dashed var(--primary);
            position: relative;
        }

        .copy-token-btn {
            position: absolute;
            right: 8px;
            top: 8px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            color: var(--text-muted);
            padding: 4px 6px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 11px;
        }

        .copy-token-btn:hover {
            color: white;
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-secondary {
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-main);
            margin-top: 24px;
            box-shadow: none;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.05);
            box-shadow: none;
        }

        /* Footer credits */
        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
            z-index: 10;
        }

        .footer a {
            color: var(--primary);
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* Desktop and Mobile Responsive Styles */
        @media (max-width: 480px) {
            .auth-card {
                padding: 28px 20px;
                border-radius: 20px;
            }
            .brand {
                margin-bottom: 20px;
            }
            .header-meta {
                margin-bottom: 24px;
            }
            .header-meta h2 {
                font-size: 18px;
            }
            .form-control {
                padding: 12px 38px 12px 38px;
                font-size: 14px;
            }
            .input-icon {
                left: 12px;
                font-size: 14px;
            }
            .password-toggle-btn {
                right: 12px;
                font-size: 14px;
            }
            .btn {
                padding: 12px 16px;
                font-size: 14px;
            }
            .demo-badge {
                flex-direction: column;
                gap: 10px;
                align-items: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <div class="glowing-bg">
        <div class="glow-circle glow-circle-1"></div>
        <div class="glow-circle glow-circle-2"></div>
    </div>

    <div class="container">
        
        <!-- Main Auth Card -->
        <div class="auth-card">
            
            <!-- Brand header -->
            <div class="brand">
                <div class="brand-logo">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h1 class="brand-name">Secure Auth</h1>
            </div>

            <!-- Login Form view -->
            <div id="login-view">
                <div class="header-meta">
                    <h2>Welcome Back</h2>
                    <p>Enter your credentials to access the API service</p>
                </div>

                <!-- Alert banner -->
                <div id="alert-banner" class="alert">
                    <span id="alert-icon"></span>
                    <span id="alert-text"></span>
                </div>

                <form id="login-form">
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <div class="input-wrapper">
                            <i class="fa-regular fa-envelope input-icon"></i>
                            <input 
                                type="text" 
                                id="email" 
                                class="form-control" 
                                placeholder="name@example.com"
                                autocomplete="email"
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input 
                                type="password" 
                                id="password" 
                                class="form-control" 
                                placeholder="••••••••"
                                autocomplete="current-password"
                            >
                            <button type="button" id="toggle-password" class="password-toggle-btn" aria-label="Toggle password visibility">
                                <i class="fa-regular fa-eye-slash"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn" id="submit-btn">
                        <span>Sign In</span>
                        <div class="btn-loading" id="btn-spinner"></div>
                    </button>
                </form>

                <!-- Demo fill helper -->
                <div class="demo-badge">
                    <span>Test User: <strong>john@example.com</strong></span>
                    <button class="demo-btn" onclick="fillDemoCredentials()">Quick Fill</button>
                </div>
            </div>

            <!-- Successful login response view -->
            <div id="success-view" class="results-overlay">
                <div class="success-icon">
                    <i class="fa-solid fa-check"></i>
                </div>
                <h2>Login Successful</h2>
                <p style="font-size: 14px; color: var(--text-muted); margin-top: 4px;">Sanctum Token generated successfully.</p>

                <div class="result-box">
                    <div class="result-row">
                        <span class="result-label">Name</span>
                        <span class="result-val" id="res-name"></span>
                    </div>
                    <div class="result-row">
                        <span class="result-label">Email</span>
                        <span class="result-val" id="res-email"></span>
                    </div>
                    <div class="result-row">
                        <span class="result-label">User ID</span>
                        <span class="result-val" id="res-id"></span>
                    </div>
                    
                    <div style="margin-top: 16px; font-weight: 500; color: white;">Access Token:</div>
                    <div class="token-box">
                        <span id="res-token"></span>
                        <button class="copy-token-btn" onclick="copyToken()"><i class="fa-regular fa-copy"></i> Copy</button>
                    </div>
                </div>

                <button class="btn btn-secondary" onclick="resetForm()">
                    <i class="fa-solid fa-arrow-left"></i> Back to Login
                </button>
            </div>

        </div>

        <!-- Footer -->
        <div class="footer">
            Laravel Login API Assessment &bull; View <a href="/api/login" target="_blank">GET Fallback</a>
        </div>

    </div>

    <script>
        const loginForm = document.getElementById('login-form');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const togglePasswordBtn = document.getElementById('toggle-password');
        const submitBtn = document.getElementById('submit-btn');
        const btnSpinner = document.getElementById('btn-spinner');
        
        const alertBanner = document.getElementById('alert-banner');
        const alertIcon = document.getElementById('alert-icon');
        const alertText = document.getElementById('alert-text');

        const loginView = document.getElementById('login-view');
        const successView = document.getElementById('success-view');

        // Form response data elements
        const resName = document.getElementById('res-name');
        const resEmail = document.getElementById('res-email');
        const resId = document.getElementById('res-id');
        const resToken = document.getElementById('res-token');

        // Auto fill helper
        function fillDemoCredentials() {
            emailInput.value = 'john@example.com';
            passwordInput.value = 'password123';
            hideAlert();
        }

        // Toggle Password Eye Icon Functionality
        togglePasswordBtn.addEventListener('click', () => {
            const currentType = passwordInput.getAttribute('type');
            const targetType = currentType === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', targetType);
            
            const icon = togglePasswordBtn.querySelector('i');
            if (targetType === 'password') {
                icon.className = 'fa-regular fa-eye-slash';
            } else {
                icon.className = 'fa-regular fa-eye';
            }
        });

        function showAlert(message, type = 'danger') {
            alertBanner.className = `alert alert-${type}`;
            alertBanner.style.display = 'flex';
            alertText.textContent = message;
            
            if (type === 'danger') {
                alertIcon.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i>';
            } else {
                alertIcon.innerHTML = '<i class="fa-solid fa-circle-check"></i>';
            }
        }

        function hideAlert() {
            alertBanner.style.display = 'none';
        }

        function setSubmitting(isSubmitting) {
            if (isSubmitting) {
                submitBtn.disabled = true;
                btnSpinner.style.display = 'block';
                submitBtn.style.opacity = '0.85';
            } else {
                submitBtn.disabled = false;
                btnSpinner.style.display = 'none';
                submitBtn.style.opacity = '1';
            }
        }

        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAlert();

            const email = emailInput.value.trim();
            const password = passwordInput.value;

            setSubmitting(true);

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();

                if (response.ok && data.status) {
                    // Success!
                    resName.textContent = data.user.name;
                    resEmail.textContent = data.user.email;
                    resId.textContent = data.user.id;
                    resToken.textContent = data.token;

                    // Swap screens
                    loginView.style.display = 'none';
                    successView.style.display = 'flex';
                } else {
                    // Handle validation or authentication failure responses
                    const errMsg = data.message || 'An error occurred during authentication.';
                    showAlert(errMsg, 'danger');
                }
            } catch (err) {
                showAlert('Connection error. Please make sure the backend server is running.', 'danger');
                console.error(err);
            } finally {
                setSubmitting(false);
            }
        });

        function copyToken() {
            const tokenText = resToken.textContent;
            navigator.clipboard.writeText(tokenText).then(() => {
                const copyBtn = document.querySelector('.copy-token-btn');
                copyBtn.innerHTML = '<i class="fa-solid fa-check"></i> Copied!';
                setTimeout(() => {
                    copyBtn.innerHTML = '<i class="fa-regular fa-copy"></i> Copy';
                }, 2000);
            }).catch(err => {
                console.error('Could not copy token', err);
            });
        }

        function resetForm() {
            emailInput.value = '';
            passwordInput.value = '';
            // Reset eye toggle icon to slash on reset
            passwordInput.setAttribute('type', 'password');
            togglePasswordBtn.querySelector('i').className = 'fa-regular fa-eye-slash';
            
            successView.style.display = 'none';
            loginView.style.display = 'block';
            hideAlert();
        }
    </script>
</body>
</html>
