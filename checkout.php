<?php 
$pageTitle = "Order Success";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Main Content -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="glass-card text-center p-5 rounded-5 shadow-lg fade-in-up">
                <div class="bg-success bg-opacity-10 rounded-circle p-4 d-inline-block mb-4">
                    <i class="fa-solid fa-circle-check fa-5x text-success"></i>
                </div>
                <h1 class="fw-bold text-dark mb-3">Order Placed Successfully!</h1>
                <p class="text-muted mb-5">Thank you for your order. Your farming items will be delivered to your doorstep within 3-5 business days. An order confirmation has been sent to your email.</p>
                
                <div class="d-flex gap-3 justify-content-center">
                    <a href="market.php" class="btn btn-primary px-4 py-3 fw-bold rounded-pill shadow-sm">
                        <i class="fa-solid fa-store me-2"></i> Shop More
                    </a>
                    <a href="index.php" class="btn btn-outline-success px-4 py-3 fw-bold rounded-pill">
                        <i class="fa-solid fa-house me-2"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'components/footer.php'; ?>
