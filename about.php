<?php 
$pageTitle = "About Us";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Page Header -->
<div class="bg-success text-white py-5 text-center hero-section" style="background: linear-gradient(rgba(46, 125, 50, 0.8), rgba(46, 125, 50, 0.8)), url('https://images.unsplash.com/photo-1592424001806-03f9052d9b54?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;">
    <div class="container py-4">
        <h1 class="display-4 fw-bold">About Us</h1>
        <p class="lead">Revolutionizing agriculture through technology and sustainability.</p>
    </div>
</div>

<!-- Main Content -->
<div class="container py-5">
    <div class="row align-items-center mb-5">
        <div class="col-md-6 order-md-2 fade-in-section">
            <div class="hover-lift rounded-4 overflow-hidden shadow-lg">
                <img src="https://images.unsplash.com/photo-1595841696650-60b6ae20531c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Farmer in field" class="img-fluid">
            </div>
        </div>
        <div class="col-md-6 order-md-1 fade-in-section">
            <span class="section-subtitle justify-content-start mb-3">Our Mission</span>
            <h3 class="fw-bold text-success mb-3"><i class="fa-solid fa-earth-americas me-2"></i>Importance of Agriculture</h3>
            <p>Agriculture is the backbone of our economy and society. It provides food, raw materials, and employment for millions of people. However, traditional farming methods are facing challenges due to climate change, resource depletion, and growing population demands.</p>
            <p>Adopting sustainable and smart agricultural practices is vital for producing more food with fewer resources while protecting our planet for future generations.</p>
        </div>
    </div>

    <!-- Benefits Section -->
    <div class="row mb-5 g-4 text-center">
        <h2 class="section-title w-100 mb-5">Benefits of Smart Farming</h2>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm hover-lift">
                <div class="card-body p-4">
                    <div class="feature-icon mx-auto mb-4">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <h5 class="card-title fw-bold">Increased Yield</h5>
                    <p class="text-muted">Optimize inputs like water, fertilizers, and pesticides to maximize crop production.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm hover-lift">
                <div class="card-body p-4">
                    <div class="feature-icon mx-auto mb-4">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                    <h5 class="card-title fw-bold">Cost Efficiency</h5>
                    <p class="text-muted">Reduce wastage of resources and improve overall farm profitability.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm hover-lift">
                <div class="card-body p-4">
                    <div class="feature-icon mx-auto mb-4">
                        <i class="fa-solid fa-leaf"></i>
                    </div>
                    <h5 class="card-title fw-bold">Eco-Friendly</h5>
                    <p class="text-muted">Minimize environmental impact by tracking soil health and weather conditions accurately.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Practices Section -->
    <div class="glass-card p-5 rounded-4 mt-5">
        <h3 class="section-title mb-4">Sustainable Farming Practices</h3>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="d-flex gap-3">
                    <div class="text-success"><i class="fa-solid fa-circle-check fa-xl"></i></div>
                    <div>
                        <h5 class="fw-bold">Crop Rotation</h5>
                        <p class="text-muted small">Planting different types of crops sequentially in the same plot to improve soil health and combat pests.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex gap-3">
                    <div class="text-success"><i class="fa-solid fa-circle-check fa-xl"></i></div>
                    <div>
                        <h5 class="fw-bold">Water Management</h5>
                        <p class="text-muted small">Implementing drip irrigation and rainwater harvesting to ensure optimal water usage without waste.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex gap-3">
                    <div class="text-success"><i class="fa-solid fa-circle-check fa-xl"></i></div>
                    <div>
                        <h5 class="fw-bold">Organic Farming</h5>
                        <p class="text-muted small">Using natural fertilizers and pest control methods instead of harmful synthetic chemicals.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex gap-3">
                    <div class="text-success"><i class="fa-solid fa-circle-check fa-xl"></i></div>
                    <div>
                        <h5 class="fw-bold">Agroforestry</h5>
                        <p class="text-muted small">Integrating trees and shrubs into crop and animal farming systems to create environmental benefits.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'components/footer.php'; ?>
