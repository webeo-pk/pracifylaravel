@extends('app')

@section('content')
<div class="login-container">
    <div class="login-hero">
        <img src="https://images.pexels.com/photos/1106468/pexels-photo-1106468.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Learning Background">
        <div class="hero-overlay">
            <h2>Welcome Back to Pracify</h2>
            <p>Continue your learning journey</p>
        </div>
    </div>

    <div class="login-form">
        <div class="form-wrapper">
            <h3 class="text-center mb-4">Sign In</h3>

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" name="email" required>
                    <label for="email">Email address</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="password" name="password" required>
                    <label for="password">Password</label>
                </div>

                <div class="d-flex justify-content-between mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Remember Me</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="text-decoration-none">
                        Forgot Password?
                    </a>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                    <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                    Sign In
                </button>

                <div class="social-login">
                    <p class="text-center mb-3">Or continue with</p>
                    <div class="d-flex gap-3 justify-content-center">
                        <a href="{{ route('login.google') }}" class="btn btn-google">
                            <i class="fab fa-google"></i> Google
                        </a>
                        <a href="{{ route('login.facebook') }}" class="btn btn-facebook">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                    </div>
                </div>

                <p class="text-center mt-4">Don't have an account? <a href="{{ route('register') }}" class="text-decoration-none">Sign Up</a></p>
            </form>
        </div>
    </div>

    <!-- Forgot Password Modal -->
    <div class="modal fade" id="forgotPasswordModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reset Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="resetPasswordForm">
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="resetEmail" required>
                            <label for="resetEmail">Enter your registered email</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send Reset Code</button>
                    </form>
                    <div id="resetMessage" class="mt-3 text-center"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.login-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    min-height: 100vh;
}

.login-hero {
    position: relative;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
}

.login-hero img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.9;
}

.hero-overlay {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    color: white;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.login-form {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    background: #f8f9fa;
}

.form-wrapper {
    width: 100%;
    max-width: 400px;
    background: white;
    padding: 2rem;
    border-radius: 1rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.btn-google {
    background: #db4437;
    color: white;
    transition: all 0.3s;
}

.btn-facebook {
    background: #1877f2;
    color: white;
    transition: all 0.3s;
}

.btn-google:hover, .btn-facebook:hover {
    opacity: 0.9;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .login-container {
        grid-template-columns: 1fr;
    }

    .login-hero {
        height: 300px;
    }
}
</style>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.querySelector('.spinner-border').classList.remove('d-none');
});

document.getElementById('resetPasswordForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const email = document.getElementById('resetEmail').value;
    const messageDiv = document.getElementById('resetMessage');

    try {
        const response = await fetch('/password/email', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ email })
        });

        const data = await response.json();

        if (response.ok) {
            messageDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
        } else {
            messageDiv.innerHTML = `<div class="alert alert-danger">${data.error || 'Email not found'}</div>`;
        }
    } catch (error) {
        messageDiv.innerHTML = `<div class="alert alert-danger">Connection error</div>`;
    }
});
</script>
@endsection
