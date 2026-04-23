<?php 
$pageTitle = "Weather Dashboard";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Page Header -->
<div class="bg-success text-white py-5 text-center hero-section" style="background: linear-gradient(rgba(45, 122, 58, 0.8), rgba(45, 122, 58, 0.9)), url('https://images.unsplash.com/photo-1592424001806-03f9052d9b54?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;">
    <div class="container py-3">
        <h1 class="display-5 fw-bold"><i class="fa-solid fa-cloud-sun me-3"></i>Agri-Weather Forecast</h1>
        <p class="lead mb-0">Plan your farming activities with real-time weather insights.</p>
    </div>
</div>

<!-- Main Content -->
<div class="container py-5">
    <div class="row g-4">
        <!-- Current Weather Widget -->
        <div class="col-lg-5">
            <div class="card border-0 text-white shadow-lg fade-in-up" style="background: linear-gradient(135deg, #1e88e5 0%, #64b5f6 100%); border-radius: 24px; overflow: hidden;">
                <div class="card-body p-5 text-center position-relative">
                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: radial-gradient(circle at top right, rgba(255,255,255,0.2) 0%, transparent 60%); pointer-events: none;"></div>
                    <h4 class="mb-1 fw-bold" id="weather-location">Simulated Region, Farm Area</h4>
                    <p class="mb-4 text-white-50" id="weather-date"><?php echo date("l, F j, Y"); ?></p>
                    
                    <div class="d-flex justify-content-center align-items-center my-5">
                        <i class="fa-solid fa-cloud-sun text-warning fa-5x me-4 animated pulse infinite" id="weather-icon"></i>
                        <h1 class="display-1 fw-bold mb-0" id="weather-temp" style="font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -4px;">28°</h1>
                    </div>
                    <h4 class="fw-medium mb-5" id="weather-desc">Partly Cloudy</h4>

                    <div class="row g-0 rounded-4 p-3 bg-white bg-opacity-10 backdrop-blur">
                        <div class="col-4">
                            <i class="fa-solid fa-droplet text-light mb-2 fs-4"></i>
                            <h6 class="small-8 fw-bold">Humidity</h6>
                            <p class="mb-0 fw-bold" id="weather-humidity">65%</p>
                        </div>
                        <div class="col-4 border-start border-end border-white border-opacity-25">
                            <i class="fa-solid fa-wind text-light mb-2 fs-4"></i>
                            <h6 class="small-8 fw-bold">Wind</h6>
                            <p class="mb-0 fw-bold" id="weather-wind">12 km/h</p>
                        </div>
                        <div class="col-4">
                            <i class="fa-solid fa-cloud-rain text-light mb-2 fs-4"></i>
                            <h6 class="small-8 fw-bold">Rainfall</h6>
                            <p class="mb-0 fw-bold" id="weather-rain">10 mm</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Forecast and Advice -->
        <div class="col-lg-7">
            <div class="glass-card p-4 p-md-5 rounded-4 h-100 shadow-sm fade-in-up" style="animation-delay: 0.1s;">
                <h5 class="fw-bold text-success mb-4"><i class="fa-solid fa-calendar-days me-2"></i>Weekly Forecast</h5>
                
                <div class="forecast-list">
                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3 text-center" style="width: 50px;">
                                <span class="fw-bold text-primary d-block">Mon</span>
                            </div>
                            <div>
                                <span class="d-block fw-bold text-dark">Tomorrow</span>
                                <span class="text-muted small">Light Rain</span>
                            </div>
                        </div>
                        <i class="fa-solid fa-cloud-rain text-primary fa-xl"></i>
                        <div class="text-end">
                            <span class="fw-bold fs-5 text-dark">25°</span> <span class="text-muted small mx-1">/</span> <span class="text-muted">20°</span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 p-2 rounded-3 me-3 text-center" style="width: 50px;">
                                <span class="fw-bold text-warning d-block">Tue</span>
                            </div>
                            <div>
                                <span class="d-block fw-bold text-dark">Wednesday</span>
                                <span class="text-muted small">Sunny</span>
                            </div>
                        </div>
                        <i class="fa-solid fa-sun text-warning fa-xl"></i>
                        <div class="text-end">
                            <span class="fw-bold fs-5 text-dark">30°</span> <span class="text-muted small mx-1">/</span> <span class="text-muted">22°</span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-info bg-opacity-10 p-2 rounded-3 me-3 text-center" style="width: 50px;">
                                <span class="fw-bold text-info d-block">Wed</span>
                            </div>
                            <div>
                                <span class="d-block fw-bold text-dark">Thursday</span>
                                <span class="text-muted small">Partly Cloudy</span>
                            </div>
                        </div>
                        <i class="fa-solid fa-cloud-sun text-info fa-xl"></i>
                        <div class="text-end">
                            <span class="fw-bold fs-5 text-dark">29°</span> <span class="text-muted small mx-1">/</span> <span class="text-muted">21°</span>
                        </div>
                    </div>
                </div>

                <div class="alert alert-success border-0 rounded-4 mt-5 p-4 shadow-sm" style="background: rgba(45, 122, 58, 0.05);">
                    <h6 class="alert-heading fw-bold text-primary mb-3"><i class="fa-solid fa-lightbulb text-warning me-2"></i>Smart Farming Tip</h6>
                    <p class="mb-0 text-dark small-9" id="weather-advice">Expect light rain tomorrow. Avoid spraying pesticides or fertilizers today. Good conditions for transplanting seedlings in the next couple of days.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'components/footer.php'; ?>
