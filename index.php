<?php 
$pageTitle = "Home";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Hero Section -->
<section class="hero-section fade-in-section">
    <div class="container position-relative">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">
                <span class="hero-subtitle"><i class="fa-solid fa-leaf"></i> Welcome To Smart Agriculture</span>
                <h1>Grow Smarter with<br>AI-Powered Farming</h1>
                <p>Your intelligent companion for modern, sustainable, and highly profitable agriculture. Unlock your farm's true potential with data-driven insights.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap mt-4">
                    <a href="services.php" class="btn btn-success btn-lg"><i class="fa-solid fa-arrow-right"></i> Discover More</a>
                    <a href="services.php" class="btn btn-outline-custom btn-lg"><i class="fa-solid fa-compass"></i> Explore Services</a>
                </div>
                <!-- Trust Indicators -->
                <div class="d-flex justify-content-center gap-4 mt-5 flex-wrap" style="opacity: 0.7;">
                    <span style="color: rgba(255,255,255,0.6); font-size: 0.82rem; font-weight: 500;"><i class="fa-solid fa-check-circle me-1" style="color: var(--accent);"></i> AI-Powered Analysis</span>
                    <span style="color: rgba(255,255,255,0.6); font-size: 0.82rem; font-weight: 500;"><i class="fa-solid fa-check-circle me-1" style="color: var(--accent);"></i> Real-time Weather</span>
                    <span style="color: rgba(255,255,255,0.6); font-size: 0.82rem; font-weight: 500;"><i class="fa-solid fa-check-circle me-1" style="color: var(--accent);"></i> Disease Detection</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Overview -->
<section class="py-5 bg-white">
    <div class="container">
        <span class="section-subtitle">What We Do</span>
        <h2 class="section-title fade-in-section">Our Smart Features</h2>
        <div class="row justify-content-center g-4">
            <div class="col-lg-4 col-md-6 fade-in-section">
                <div class="feature-card">
                    <i class="fa-solid fa-seedling feature-icon"></i>
                    <h4 class="feature-title">Crop Advice</h4>
                    <p class="text-muted">Get AI-driven crop recommendations tailored to your soil type, season, and water availability.</p>
                    <a href="services.php" class="btn btn-outline-success btn-sm mt-3 w-100">Learn More <i class="fa-solid fa-arrow-right ms-1" style="font-size:0.7rem"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in-section">
                <div class="feature-card">
                    <i class="fa-solid fa-flask-vial feature-icon"></i>
                    <h4 class="feature-title">Soil Health</h4>
                    <p class="text-muted">Assess NPK levels and receive tailored fertilizer recommendations for optimal growth.</p>
                    <a href="services.php" class="btn btn-outline-success btn-sm mt-3 w-100">Analyze Soil <i class="fa-solid fa-arrow-right ms-1" style="font-size:0.7rem"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in-section">
                <div class="feature-card">
                    <i class="fa-solid fa-cloud-sun-rain feature-icon"></i>
                    <h4 class="feature-title">Weather Info</h4>
                    <p class="text-muted">Real-time and forecasted weather parameters for better agricultural planning.</p>
                    <a href="weather.php" class="btn btn-outline-success btn-sm mt-3 w-100">Check Weather <i class="fa-solid fa-arrow-right ms-1" style="font-size:0.7rem"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in-section">
                <div class="feature-card">
                    <i class="fa-solid fa-chart-line feature-icon"></i>
                    <h4 class="feature-title">Market Prices</h4>
                    <p class="text-muted">Stay updated with the latest crop market prices to maximize your profit margins.</p>
                    <a href="market.php" class="btn btn-outline-success btn-sm mt-3 w-100">View Market <i class="fa-solid fa-arrow-right ms-1" style="font-size:0.7rem"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-in-section">
                <div class="feature-card">
                    <i class="fa-solid fa-robot feature-icon"></i>
                    <h4 class="feature-title">AI Disease Detection</h4>
                    <p class="text-muted">Upload crop images to detect diseases instantly using advanced AI models.</p>
                    <a href="disease.php" class="btn btn-outline-success btn-sm mt-3 w-100">Detect Now <i class="fa-solid fa-arrow-right ms-1" style="font-size:0.7rem"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Crop Calendar -->
<section id="crop-calendar" class="py-5 bg-light fade-in-section">
    <div class="container">
        <span class="section-subtitle">Seasonal Guide</span>
        <h2 class="section-title">Crop Calendar</h2>
        <div class="row g-4 text-center">
            <div class="col-md-3 col-sm-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <div style="width:48px;height:48px;border-radius:12px;background:var(--primary-50);display:inline-flex;align-items:center;justify-content:center;margin-bottom:14px;">
                            <i class="fa-solid fa-tractor" style="color:var(--primary);font-size:1.2rem;"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="font-size:1rem;">January</h5>
                        <p class="text-muted small mb-0">Soil Preparation & Ploughing</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <div style="width:48px;height:48px;border-radius:12px;background:var(--primary-50);display:inline-flex;align-items:center;justify-content:center;margin-bottom:14px;">
                            <i class="fa-solid fa-seedling" style="color:var(--primary);font-size:1.2rem;"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="font-size:1rem;">February</h5>
                        <p class="text-muted small mb-0">Sowing (Summer Crops)</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <div style="width:48px;height:48px;border-radius:12px;background:var(--primary-50);display:inline-flex;align-items:center;justify-content:center;margin-bottom:14px;">
                            <i class="fa-solid fa-droplet" style="color:var(--primary);font-size:1.2rem;"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="font-size:1rem;">March</h5>
                        <p class="text-muted small mb-0">Irrigation & Weeding</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <div style="width:48px;height:48px;border-radius:12px;background:var(--primary-50);display:inline-flex;align-items:center;justify-content:center;margin-bottom:14px;">
                            <i class="fa-solid fa-flask" style="color:var(--primary);font-size:1.2rem;"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="font-size:1rem;">April</h5>
                        <p class="text-muted small mb-0">Fertilizer Application</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Interactive Smart Tools Dashboard -->
<section id="interactive-tools" class="py-5 fade-in-section">
    <div class="container">
        <span class="section-subtitle">Farm Analytics</span>
        <h2 class="section-title">Smart Dashboard</h2>
        <div class="row g-4">

            <!-- Soil Health Meter -->
            <div class="col-lg-4 col-md-6">
                <div class="card p-4">
                    <h5 class="card-title mb-3"><i class="fa-solid fa-flask-vial"></i>Soil Health Meter</h5>
                    <form id="dashboard-soil-form">
                        <div class="row g-2 mb-3">
                            <div class="col-4"><input type="number" id="meter-n" class="form-control form-control-sm" placeholder="N (mg)" required></div>
                            <div class="col-4"><input type="number" id="meter-p" class="form-control form-control-sm" placeholder="P (mg)" required></div>
                            <div class="col-4"><input type="number" id="meter-k" class="form-control form-control-sm" placeholder="K (mg)" required></div>
                        </div>
                        <button type="submit" class="btn btn-success w-100 mb-3" style="padding:10px 16px;font-size:0.85rem;">
                            <i class="fa-solid fa-heart-pulse me-1"></i> Check Health
                        </button>
                    </form>
                    <div id="meter-result" class="d-none">
                        <small class="fw-bold d-block mb-2" style="color:var(--text-secondary);">Health Score:</small>
                        <div class="progress mb-2" style="height:8px;">
                            <div id="meter-bar" class="progress-bar bg-success" role="progressbar" style="width:0%;"></div>
                        </div>
                        <small id="meter-text" class="text-muted"></small>
                    </div>
                </div>
            </div>

            <!-- Cost Calculator -->
            <div class="col-lg-4 col-md-6">
                <div class="card p-4">
                    <h5 class="card-title mb-3"><i class="fa-solid fa-calculator"></i>Cost Calculator</h5>
                    <form id="cost-form">
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text">₹</span>
                            <input type="number" id="cost-seed" class="form-control" placeholder="Seeds" required>
                        </div>
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text">₹</span>
                            <input type="number" id="cost-fert" class="form-control" placeholder="Fertilizer" required>
                        </div>
                        <div class="input-group input-group-sm mb-3">
                            <span class="input-group-text">₹</span>
                            <input type="number" id="cost-labour" class="form-control" placeholder="Labour" required>
                        </div>
                        <button type="submit" class="btn btn-outline-success w-100" style="padding:10px 16px;font-size:0.85rem;">
                            <i class="fa-solid fa-chart-pie me-1"></i> Calculate
                        </button>
                    </form>
                    <div id="cost-result" class="mt-3 d-none text-center p-3 rounded-3" style="background:var(--primary-50);">
                        <strong class="d-block" style="color:var(--text-primary);font-size:1.1rem;">Total: ₹<span id="cost-total"></span></strong>
                        <small class="fw-bold" style="color:var(--primary);">Est. Profit: ₹<span id="cost-profit"></span></small>
                    </div>
                </div>
            </div>

            <!-- Crop Price Trend -->
            <div class="col-lg-4 col-md-6">
                <div class="card p-4">
                    <h5 class="card-title mb-3"><i class="fa-solid fa-chart-bar"></i>Crop Price Trend</h5>
                    <div class="bar-chart-container">
                        <div class="bar-wrap">
                            <div class="bar" style="height: 40px;"><span>₹2k</span></div>
                            <div class="bar-label">Jan</div>
                        </div>
                        <div class="bar-wrap">
                            <div class="bar" style="height: 60px;"><span>₹2.4k</span></div>
                            <div class="bar-label">Feb</div>
                        </div>
                        <div class="bar-wrap">
                            <div class="bar" style="height: 100px;"><span>₹3k</span></div>
                            <div class="bar-label">Mar</div>
                        </div>
                        <div class="bar-wrap">
                            <div class="bar" style="height: 80px;"><span>₹2.8k</span></div>
                            <div class="bar-label">Apr</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Service Provider Section -->
<section class="py-5 bg-light fade-in-section">
    <div class="container">
        <span class="section-subtitle">Local Experts</span>
        <h2 class="section-title">Farm Services</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <i class="fa-solid fa-tractor text-success fa-3x mb-3"></i>
                    <h5 class="fw-bold">Tractor Rental</h5>
                    <p class="text-muted small">Rent modern tractors and implements on hourly or daily basis tailored for your land size.</p>
                    <a href="tractor-booking.php" class="btn btn-outline-success mt-auto fw-bold">
                        <i class="fa-solid fa-calendar-check me-1"></i> Book Now
                    </a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <i class="fa-solid fa-users-gear text-success fa-3x mb-3"></i>
                    <h5 class="fw-bold">Skilled Labour</h5>
                    <p class="text-muted small">Hire experienced farm workers for harvesting, planting, and maintenance.</p>
                    <a href="labour-booking.php" class="btn btn-outline-success mt-auto fw-bold">
                        <i class="fa-solid fa-calendar-check me-1"></i> Book Now
                    </a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4">
                    <i class="fa-solid fa-truck text-success fa-3x mb-3"></i>
                    <h5 class="fw-bold">Logistics & Transport</h5>
                    <p class="text-muted small">Reliable transport vehicles to move your harvest from farm to market safely.</p>
                    <a href="transport-booking.php" class="btn btn-outline-success mt-auto fw-bold">
                        <i class="fa-solid fa-calendar-check me-1"></i> Book Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'components/footer.php'; ?>
