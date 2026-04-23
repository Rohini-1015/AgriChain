<?php 
$pageTitle = "Market Prices";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Page Header -->
<div class="bg-success text-white py-5 text-center hero-section" style="background: linear-gradient(rgba(45, 122, 58, 0.8), rgba(45, 122, 58, 0.9)), url('https://images.unsplash.com/photo-1592424001806-03f9052d9b54?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;">
    <div class="container py-3">
        <h1 class="display-5 fw-bold"><i class="fa-solid fa-money-bill-trend-up me-3"></i>Crop Market Prices</h1>
        <p class="lead mb-0">Stay updated with the latest market trends for better profitability.</p>
    </div>
</div>

<!-- Main Content -->
<div class="container py-5">
    <div class="glass-card p-4 p-md-5 rounded-4 shadow-sm fade-in-up">
        <h4 class="fw-bold text-success mb-4 border-start border-4 border-primary ps-3">Today's Commodity Rates</h4>
        <div class="table-responsive rounded-4 overflow-hidden border">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 px-4">Commodity</th>
                        <th class="py-3 px-4">Variety</th>
                        <th class="py-3 px-4 text-center">Min Price (₹/Qtl)</th>
                        <th class="py-3 px-4 text-center">Max Price (₹/Qtl)</th>
                        <th class="py-3 px-4 text-center">Modal Price (₹/Qtl)</th>
                        <th class="py-3 px-4 text-center">Trend</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="px-4"><strong class="text-dark">Wheat</strong></td>
                        <td class="px-4">Local</td>
                        <td class="px-4 text-center">2,100</td>
                        <td class="px-4 text-center">2,400</td>
                        <td class="px-4 text-center fw-bold text-primary">2,250</td>
                        <td class="px-4 text-center text-success"><i class="fa-solid fa-arrow-trend-up me-1"></i> +1.2%</td>
                    </tr>
                    <tr>
                        <td class="px-4"><strong class="text-dark">Rice (Paddy)</strong></td>
                        <td class="px-4">Basmati</td>
                        <td class="px-4 text-center">3,500</td>
                        <td class="px-4 text-center">4,200</td>
                        <td class="px-4 text-center fw-bold text-primary">3,850</td>
                        <td class="px-4 text-center text-success"><i class="fa-solid fa-arrow-trend-up me-1"></i> +0.8%</td>
                    </tr>
                    <tr>
                        <td class="px-4"><strong class="text-dark">Maize</strong></td>
                        <td class="px-4">Hybrid</td>
                        <td class="px-4 text-center">1,800</td>
                        <td class="px-4 text-center">2,100</td>
                        <td class="px-4 text-center fw-bold text-primary">1,950</td>
                        <td class="px-4 text-center text-danger"><i class="fa-solid fa-arrow-trend-down me-1"></i> -0.5%</td>
                    </tr>
                    <tr>
                        <td class="px-4"><strong class="text-dark">Soyabean</strong></td>
                        <td class="px-4">Yellow</td>
                        <td class="px-4 text-center">4,500</td>
                        <td class="px-4 text-center">5,100</td>
                        <td class="px-4 text-center fw-bold text-primary">4,800</td>
                        <td class="px-4 text-center text-success"><i class="fa-solid fa-arrow-trend-up me-1"></i> +2.1%</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="mt-4 p-3 rounded-3 bg-light border-start border-4 border-info">
            <p class="mb-0 small"><i class="fa-solid fa-circle-info text-info me-2"></i><strong>Note:</strong> Prices are indicative and represent the average daily rates across major agricultural markets (Mandis).</p>
        </div>

        <hr class="my-5 border-success border-opacity-25">

        <!-- Post Ad Section -->
        <div class="row g-4 mb-5">
            <div class="col-lg-5">
                <div class="p-4 rounded-4 bg-white border shadow-sm">
                    <h4 class="fw-bold text-success mb-3"><i class="fa-solid fa-bullhorn me-2"></i>Post an Ad</h4>
                    <p class="text-muted small">Sell your equipment, seeds, or crops directly to other farmers.</p>
                    <form id="post-ad-form">
                        <div class="mb-3">
                            <input type="text" id="ad-title" class="form-control py-3" placeholder="Ad Title (e.g., Used Tractor for Sale)" required>
                        </div>
                        <div class="mb-3">
                            <textarea id="ad-desc" class="form-control py-3" rows="3" placeholder="Item description & Price" required></textarea>
                        </div>
                        <div class="mb-3">
                            <input type="text" id="ad-contact" class="form-control py-3" placeholder="Contact Number" required>
                        </div>
                        <button type="submit" class="btn btn-success fw-bold w-100 py-3 shadow-sm">Post Advertisement</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="p-4 rounded-4 bg-white border shadow-sm h-100">
                    <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>Recent Marketplace Ads</h5>
                    <div id="ads-container" class="d-flex flex-column gap-3" style="max-height: 400px; overflow-y: auto;">
                        <!-- Dynamic Ads injected via script.js -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Marketplace with Filter -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 pt-4 border-top">
            <h4 class="fw-bold text-success mb-3 mb-md-0"><i class="fa-solid fa-store me-2"></i>Farmer Marketplace</h4>
            <div class="input-group" style="max-width: 400px; box-shadow: var(--shadow-sm);">
                <input type="text" id="product-search" class="form-control border-success py-2" placeholder="Search products...">
                <button class="btn btn-success px-4" type="button"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </div>
        
        <div class="row g-4" id="products-container">
            <!-- Dynamic Products injected via script.js -->
        </div>
    </div>
</div>

<?php include 'components/footer.php'; ?>
