<?php 
$pageTitle = "Login / Sign Up";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Main Content -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="glass-card shadow-lg border-0 rounded-4 fade-in-up">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-5">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-4 d-inline-block shadow-sm mb-4">
                            <i class="fa-solid fa-user-circle fa-4x text-primary"></i>
                        </div>
                        <h3 class="fw-bold text-primary">Welcome Back</h3>
                        <p class="text-muted small">Login or Sign up to access your farm dashboard</p>
                    </div>

                    <!-- Alert Box -->
                    <div id="auth-alert" class="alert d-none rounded-4 animated fadeIn" role="alert"></div>

                    <form id="auth-form">
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark small text-uppercase tracking-wider">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-primary border-0"><i class="fa-solid fa-envelope"></i></span>
                                <input type="email" id="auth-email" class="form-control border-0 bg-light py-3" placeholder="farmer@example.com" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark small text-uppercase tracking-wider">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-primary border-0"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" id="auth-password" class="form-control border-0 bg-light py-3" placeholder="••••••••" required>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="rememberMe">
                                <label class="form-check-label text-muted small" for="rememberMe">Remember me</label>
                            </div>
                            <a href="#" class="text-primary text-decoration-none small fw-bold">Forgot Password?</a>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 fw-bold py-3 mb-4 shadow-sm rounded-3">
                            <i class="fa-solid fa-right-to-bracket me-2"></i> Login / Sign Up
                        </button>
                        
                        <div class="text-center">
                            <p class="text-muted small mb-0">Don't have an account? <a href="#" class="text-primary fw-bold text-decoration-none">Sign up here</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'components/footer.php'; ?>
