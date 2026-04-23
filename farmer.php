<?php 
$pageTitle = "Farmer Directory";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Page Header -->
<div class="bg-success text-white py-5 text-center" style="background: linear-gradient(rgba(45, 122, 58, 0.85), rgba(45, 122, 58, 0.95)), url('https://images.unsplash.com/photo-1595841696677-6489ff3f8cd1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center;">
    <div class="container py-3">
        <h1 class="display-5 fw-bold"><i class="fa-solid fa-address-book me-3"></i>Farmer Directory</h1>
        <p class="lead mb-0">Register your farm and connect with local buyers and sellers.</p>
    </div>
</div>

<!-- Main Content -->
<div class="container py-5">
    <div class="row">
        <!-- Registration Form -->
        <div class="col-lg-4 mb-5 mb-lg-0">
            <div class="card shadow-sm border-0 rounded-4 sticky-top" style="top: 100px; z-index: 1;">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-success mb-4"><i class="fa-solid fa-user-plus me-2"></i>Register Farm</h4>
                    <form id="farmer-form">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Full Name</label>
                            <input type="text" id="farm-name" class="form-control" placeholder="John Doe" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Farm Type</label>
                            <select id="farm-type" class="form-select" required>
                                <option value="" disabled selected>Select Type</option>
                                <option value="Crop">Crop Farming</option>
                                <option value="Cow">Dairy Farming (Cow)</option>
                                <option value="Poultry">Poultry</option>
                                <option value="Goat">Goat Farming</option>
                                <option value="Mixed">Mixed</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold small">Location / District</label>
                            <input type="text" id="farm-location" class="form-control" placeholder="e.g. Coimbatore" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100 fw-bold shadow-sm">Join Directory</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Directory Listing -->
        <div class="col-lg-8">
            <h4 class="fw-bold text-dark mb-4">Registered Farmers</h4>
            <div class="row g-4" id="farmer-directory">
                <!-- Dynamic Farmer Cards injected here -->
            </div>
        </div>
    </div>
</div>

<?php include 'components/footer.php'; ?>
