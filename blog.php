<?php 
$pageTitle = "Knowledge Hub";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Page Header -->
<div class="bg-success text-white py-5 text-center hero-section" style="background: linear-gradient(rgba(45, 122, 58, 0.8), rgba(45, 122, 58, 0.9)), url('https://images.unsplash.com/photo-1592424001806-03f9052d9b54?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;">
    <div class="container py-3 text-center">
        <h1 class="display-5 fw-bold"><i class="fa-solid fa-book-open me-3 text-accent"></i>Knowledge Hub</h1>
        <p class="lead mb-0 text-white-50">Latest articles, best practices, and innovative farming tips.</p>
    </div>
</div>

<!-- Main Content -->
<div class="container py-5">
    <div class="row g-4">
        <!-- Article Card 1 -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-lift transition">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1592982537447-7440770cbfc9?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Greenhouse" style="height: 220px; object-fit: cover;">
                    <span class="position-absolute bottom-0 start-0 m-3 badge bg-primary shadow-sm">Modern Farming</span>
                </div>
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold text-dark mb-3">The Future of Smart Greenhouses</h5>
                    <p class="card-text text-muted small-9 mb-4">Learn how IoT sensors and automated climate control are revolutionizing year-round crop production with minimal water waste.</p>
                    <a href="#" class="btn btn-link text-primary p-0 fw-bold text-decoration-none">Read More <i class="fa-solid fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
        <!-- Article Card 2 -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-lift transition">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1586771107445-d3ca888129ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Soil" style="height: 220px; object-fit: cover;">
                    <span class="position-absolute bottom-0 start-0 m-3 badge bg-warning text-dark shadow-sm">Soil Health</span>
                </div>
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold text-dark mb-3">Understanding NPK Ratios</h5>
                    <p class="card-text text-muted small-9 mb-4">A complete guide to balancing Nitrogen, Phosphorus, and Potassium for optimal soil fertility and crop yield without over-fertilization.</p>
                    <a href="#" class="btn btn-link text-primary p-0 fw-bold text-decoration-none">Read More <i class="fa-solid fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
        <!-- Article Card 3 -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-lift transition">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1605000797499-95e51c1efa23?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Tractor" style="height: 220px; object-fit: cover;">
                    <span class="position-absolute bottom-0 start-0 m-3 badge bg-info shadow-sm">Equipment</span>
                </div>
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold text-dark mb-3">Choosing the Right Machinery</h5>
                    <p class="card-text text-muted small-9 mb-4">Whether to rent or buy? An analysis of agricultural machinery investments for small and medium scale farm owners.</p>
                    <a href="#" class="btn btn-link text-primary p-0 fw-bold text-decoration-none">Read More <i class="fa-solid fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
        <!-- Article Card 4 -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-lift transition">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1598112975949-0d12e69882dc?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Crops" style="height: 220px; object-fit: cover;">
                    <span class="position-absolute bottom-0 start-0 m-3 badge bg-danger shadow-sm">Pest Control</span>
                </div>
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold text-dark mb-3">Organic Pest Management</h5>
                    <p class="card-text text-muted small-9 mb-4">Discover 5 natural biopesticides and companion planting techniques that deter common pests without harmful chemicals.</p>
                    <a href="#" class="btn btn-link text-primary p-0 fw-bold text-decoration-none">Read More <i class="fa-solid fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'components/footer.php'; ?>
