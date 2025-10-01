<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Church Meeting System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --primary: #4a6da7;
            --primary-dark: #3a5785;
            --secondary: #e9ecef;
            --accent: #6c757d;
            --light: #f8f9fa;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
            --info: #17a2b8;
        }
        
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }
        
        .auth-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .auth-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
            margin: 2rem auto;
        }
        
        .auth-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .auth-header h1 {
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 1.8rem;
        }
        
        .auth-header p {
            opacity: 0.9;
            font-size: 0.95rem;
        }
        
        .auth-body {
            padding: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #495057;
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #ced4da;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.2s;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(74, 109, 167, 0.25);
            outline: none;
        }
        
        .input-with-icon {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent);
        }
        
        .input-with-icon .form-control {
            padding-left: 2.8rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            width: 100%;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 109, 167, 0.3);
        }
        
        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e9ecef;
            color: #6c757d;
        }
        
        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        
        .auth-footer a:hover {
            text-decoration: underline;
        }
        
        .alert {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        
        .alert-danger {
            background-color: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.2);
            color: var(--danger);
        }
        
        .alert-success {
            background-color: rgba(40, 167, 69, 0.1);
            border: 1px solid rgba(40, 167, 69, 0.2);
            color: var(--success);
        }
        
        .form-check {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .form-check-input {
            margin-right: 0.5rem;
        }
        
        .form-check-label {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--accent);
            cursor: pointer;
        }
        
        .tabs {
            display: flex;
            border-bottom: 1px solid #e9ecef;
            margin-bottom: 1.5rem;
        }
        
        .tab {
            flex: 1;
            text-align: center;
            padding: 0.75rem;
            cursor: pointer;
            font-weight: 500;
            color: #6c757d;
            transition: all 0.2s;
        }
        
        .tab.active {
            color: var(--primary);
            border-bottom: 2px solid var(--primary);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        @media (max-width: 576px) {
            .auth-card {
                margin: 1rem;
            }
            
            .auth-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <!-- Auth Header -->
    <header class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center">
                <i class="fas fa-church text-2xl text-blue-600 mr-3"></i>
                <h1 class="text-xl font-bold text-gray-800">Church Meeting System</h1>
            </div>
            <nav class="hidden md:flex space-x-6">
                <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors">Home</a>
                <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors">About</a>
                <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors">Contact</a>
            </nav>
            <button class="md:hidden text-gray-600">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 p-6">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <h1>Welcome to Church Meeting System</h1>
                    <p>Manage your church meetings efficiently</p>
                </div>
                
                <div class="auth-body">
                    <!-- Tabs for Login/Register -->
                    <div class="tabs">
                        <div class="tab active" data-tab="login">Login</div>
                        <div class="tab" data-tab="register">Register</div>
                    </div>
                    
                    <!-- Login Form -->
                    <div id="login" class="tab-content active">
                        <form method="POST" action="{{ route('login.post') }}">
                            @csrf
                            <div class="alert alert-danger" id="loginError" style="display: none;">
                                Invalid credentials. Please try again.
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="login">Email or Username</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" class="form-control" id="login" name="login" placeholder="Email or Username" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="password">Password</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                    <button type="button" class="password-toggle" id="toggleLoginPassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">Remember Me</label>
                            </div>
                            
                            <button type="submit" class="btn-primary">Login</button>
                            
                            <div class="auth-footer">
                                <a href="#" id="forgotPasswordLink">Forgot your password?</a>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Register Form -->
                    <div id="register" class="tab-content">
                        <form method="POST" action="{{ route('register.post') }}">
                            @csrf
                            <div class="alert alert-success" id="registerSuccess" style="display: none;">
                                Registration successful! Please check your email to verify your account.
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="name">Full Name</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Full Name" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="church_name">Church Name</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-church input-icon"></i>
                                    <input type="text" class="form-control" id="church_name" name="church_name" placeholder="Church Name" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="location">Location</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-map-marker-alt input-icon"></i>
                                    <input type="text" class="form-control" id="location" name="location" placeholder="Location" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="username">Username</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-user-circle input-icon"></i>
                                    <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="email">Email</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-envelope input-icon"></i>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="phone">Phone</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-phone input-icon"></i>
                                    <input type="text" class="form-control" id="phone" name="phone" placeholder="Phone">
                                </div>
                            </div>
                            
                            
                            <div class="form-group">
                                <label class="form-label" for="password">Password</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                    <button type="button" class="password-toggle" id="toggleRegisterPassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="password_confirmation">Confirm Password</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required>
                                    <button type="button" class="password-toggle" id="toggleRegisterConfirmPassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn-primary">Register</button>
                        </form>
                    </div>
                    
                    <!-- Forgot Password Form -->
                    <div id="forgotPassword" class="tab-content">
                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <div class="alert alert-success" id="forgotPasswordSuccess" style="display: none;">
                                Password reset instructions have been sent to your email.
                            </div>
                            
                            <p class="text-gray-600 mb-4">Enter your email address and we'll send you instructions to reset your password.</p>
                            
                            <div class="form-group">
                                <label class="form-label" for="forgotPasswordEmail">Email Address</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-envelope input-icon"></i>
                                    <input type="email" class="form-control" id="forgotPasswordEmail" name="email" placeholder="Enter your email" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn-primary">Send Reset Link</button>
                            
                            <div class="auth-footer">
                                <a href="#" id="backToLogin">Back to Login</a>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Reset Password Form -->
                    <div id="resetPassword" class="tab-content">
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            <input type="hidden" name="token" value="">
                            
                            <div class="alert alert-success" id="resetPasswordSuccess" style="display: none;">
                                Your password has been reset successfully.
                            </div>
                            
                            <p class="text-gray-600 mb-4">Enter your new password below.</p>
                            
                            <div class="form-group">
                                <label class="form-label" for="resetEmail">Email</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-envelope input-icon"></i>
                                    <input type="email" class="form-control" id="resetEmail" name="email" placeholder="Email" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="resetPassword">New Password</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="password" class="form-control" id="resetPassword" name="password" placeholder="New Password" required>
                                    <button type="button" class="password-toggle" id="toggleResetPassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label" for="resetPasswordConfirmation">Confirm Password</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="password" class="form-control" id="resetPasswordConfirmation" name="password_confirmation" placeholder="Confirm Password" required>
                                    <button type="button" class="password-toggle" id="toggleResetPasswordConfirmation">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn-primary">Reset Password</button>
                            
                            <div class="auth-footer">
                                <a href="#" id="backToLoginFromReset">Back to Login</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Auth Footer -->
    <footer class="bg-white border-t border-gray-200 py-6 mt-8">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <p class="text-gray-600">&copy; 2023 Church Meeting System. All rights reserved.</p>
                </div>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors">Privacy Policy</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors">Terms of Service</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors">Contact Us</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Tab switching functionality
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs and contents
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                
                // Add active class to clicked tab and corresponding content
                tab.classList.add('active');
                document.getElementById(tab.dataset.tab).classList.add('active');
            });
        });
        
        // Password toggle functionality
        document.querySelectorAll('.password-toggle').forEach(toggle => {
            toggle.addEventListener('click', function() {
                const input = this.parentElement.querySelector('input');
                const icon = this.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });
        
        // Forgot password link
        document.getElementById('forgotPasswordLink').addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            document.getElementById('forgotPassword').classList.add('active');
        });
        
        // Back to login from forgot password
        document.getElementById('backToLogin').addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            document.querySelector('.tab[data-tab="login"]').classList.add('active');
            document.getElementById('login').classList.add('active');
        });
        
        // Back to login from reset password
        document.getElementById('backToLoginFromReset').addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            document.querySelector('.tab[data-tab="login"]').classList.add('active');
            document.getElementById('login').classList.add('active');
        });
        
        // Check if we need to show reset password form (for when token is provided)
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('token')) {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            document.getElementById('resetPassword').classList.add('active');
        }
    </script>
</body>
</html>