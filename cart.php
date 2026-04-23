<?php 
$pageTitle = "Shopping Cart";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Page Header -->
<div class="bg-success text-white py-5 text-center hero-section" style="background: linear-gradient(rgba(45, 122, 58, 0.8), rgba(45, 122, 58, 0.9)), url('https://images.unsplash.com/photo-1592424001806-03f9052d9b54?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;">
    <div class="container py-3">
        <h1 class="display-5 fw-bold"><i class="fa-solid fa-cart-shopping me-3 text-accent"></i>Your Cart</h1>
        <p class="lead mb-0 text-white-50">Review your items and proceed to checkout.</p>
    </div>
</div>

<!-- Main Content -->
<div class="container py-5">
    <div class="row g-4">
        <!-- Cart Items Table -->
        <div class="col-lg-8">
            <div class="glass-card rounded-4 shadow-sm p-4 fade-in-up">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="text-muted small text-uppercase">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="cart-table-body">
                            <!-- Items will be injected by script.js -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="glass-card rounded-4 shadow-sm p-4 fade-in-up" style="animation-delay: 0.1s;">
                <h5 class="fw-bold text-dark mb-4">Order Summary</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-bold">₹<span id="cart-total-amount">0</span></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Shipping</span>
                    <span class="text-success fw-bold">FREE</span>
                </div>
                <hr class="my-4">
                <div class="d-flex justify-content-between mb-4">
                    <span class="h5 fw-bold text-dark">Total</span>
                    <span class="h5 fw-bold text-primary">₹<span id="cart-total-amount-final">0</span></span>
                </div>
                <button class="btn btn-success w-100 py-3 fw-bold rounded-pill shadow-sm mb-3" onclick="confirmCheckout()">
                    <i class="fa-solid fa-lock me-2"></i> Proceed to Checkout
                </button>
                <a href="market.php" class="btn btn-outline-secondary w-100 py-2 rounded-pill small">
                    <i class="fa-solid fa-arrow-left me-2"></i> Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Override calculate total to update both spans
    const originalRender = Cart.renderCartPage.bind(Cart);
    Cart.renderCartPage = function() {
        originalRender();
        const finalEl = document.getElementById('cart-total-amount-final');
        if (finalEl) {
            finalEl.textContent = this.getTotal().toLocaleString('en-IN');
        }
    };
    
    Cart.renderCartPage();
});

function confirmCheckout() {
    if (Cart.items.length === 0) {
        alert("Your cart is empty!");
        return;
    }
    // Simulate checkout
    if (confirm("Proceed to place order for ₹" + Cart.getTotal().toLocaleString('en-IN') + "?")) {
        Cart.items = [];
        Cart.save();
        window.location.href = 'checkout.php';
    }
}
</script>

<?php include 'components/footer.php'; ?>
