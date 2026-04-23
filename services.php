<?php 
$pageTitle = "AI Smart Services";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Page Header -->
<div class="bg-success text-white py-5 text-center hero-section" style="background: linear-gradient(rgba(45, 122, 58, 0.8), rgba(45, 122, 58, 0.9)), url('https://images.unsplash.com/photo-1592424001806-03f9052d9b54?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;">
    <div class="container py-3">
        <h1 class="display-5 fw-bold"><i class="fa-solid fa-seedling me-3"></i>AI Smart Services</h1>
        <p class="lead mb-0">Actionable insights to boost your farm's productivity.</p>
    </div>
</div>

<!-- Main Content -->
<div class="container py-5">
    
    <!-- Tabs for Services -->
    <ul class="nav nav-pills nav-fill mb-5 glass-card p-2 rounded-4" id="servicesTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold py-3" id="crop-tab" data-bs-toggle="tab" data-bs-target="#crop" type="button" role="tab" aria-selected="true"><i class="fa-solid fa-wheat-awn me-2"></i>Crop Recommendation</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold py-3" id="soil-tab" data-bs-toggle="tab" data-bs-target="#soil" type="button" role="tab" aria-selected="false"><i class="fa-solid fa-flask-vial me-2"></i>Soil Health Card</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold py-3" id="leaf-tab" data-bs-toggle="tab" data-bs-target="#leaf" type="button" role="tab" aria-selected="false"><i class="fa-solid fa-leaf me-2"></i>Leaf Color Chart</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold py-3" id="tips-tab" data-bs-toggle="tab" data-bs-target="#tips" type="button" role="tab" aria-selected="false"><i class="fa-solid fa-lightbulb me-2"></i>Sustainable Tips</button>
        </li>
    </ul>

    <div class="tab-content" id="servicesTabContent">
        
        <!-- Crop Recommendation System -->
        <div class="tab-pane fade show active" id="crop" role="tabpanel" tabindex="0">
            <div class="card shadow-sm border-0 hover-lift">
                <div class="card-body p-4 p-md-5">
                    <h4 class="card-title fw-bold text-success mb-4 text-center">Intelligent Crop Recommendation</h4>
                    <p class="text-muted text-center mb-4">Input your farm conditions to get the best crop suggestions powered by expert logic.</p>
                    
                    <form id="cropForm">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Soil Type</label>
                                <select class="form-select" id="crop-soil" required>
                                    <option value="" selected disabled>Select Soil...</option>
                                    <option value="Loamy">Loamy</option>
                                    <option value="Clay">Clay</option>
                                    <option value="Sandy">Sandy</option>
                                    <option value="Black">Black</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Season</label>
                                <select class="form-select" id="crop-season" required>
                                    <option value="" selected disabled>Select Season...</option>
                                    <option value="Kharif">Kharif (Monsoon)</option>
                                    <option value="Rabi">Rabi (Winter)</option>
                                    <option value="Zaid">Zaid (Summer)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Water Availability</label>
                                <select class="form-select" id="crop-water" required>
                                    <option value="" selected disabled>Select Availability...</option>
                                    <option value="High">High (Rainfed/Irrigation)</option>
                                    <option value="Medium">Medium</option>
                                    <option value="Low">Low (Dryland)</option>
                                </select>
                            </div>
                        </div>
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success px-5 py-3 fw-bold shadow-sm">Get Recommendation</button>
                        </div>
                    </form>

                    <div id="crop-result" class="alert alert-success mt-4 d-none text-center rounded-4 border-0 shadow-sm">
                        <h5><i class="fa-solid fa-check-circle me-2"></i>Recommended Crop: <span id="crop-name" class="fw-bold fs-4"></span></h5>
                        <p class="mb-0 mt-2" id="crop-desc"></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Soil Health Card -->
        <div class="tab-pane fade" id="soil" role="tabpanel" tabindex="0">
            <div class="card shadow-sm border-0 hover-lift">
                <div class="card-body p-4 p-md-5">
                    <h4 class="card-title fw-bold text-success mb-4 text-center">Soil Health & Fertilizer Advisor</h4>
                    <p class="text-muted text-center mb-4">Calculate customized fertilizer plans based on your soil's NPK values.</p>
                    
                    <form id="soilForm">
                        <div class="row justify-content-center g-4">
                            <div class="col-md-3">
                                <label class="form-label fw-bold d-flex justify-content-between">Nitrogen (N) <span class="badge bg-secondary">kg/ha</span></label>
                                <input type="number" class="form-control text-center py-3" id="soil-n" min="0" placeholder="e.g. 50" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold d-flex justify-content-between">Phosphorus (P) <span class="badge bg-secondary">kg/ha</span></label>
                                <input type="number" class="form-control text-center py-3" id="soil-p" min="0" placeholder="e.g. 20" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold d-flex justify-content-between">Potassium (K) <span class="badge bg-secondary">kg/ha</span></label>
                                <input type="number" class="form-control text-center py-3" id="soil-k" min="0" placeholder="e.g. 30" required>
                            </div>
                        </div>
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success px-5 py-3 fw-bold shadow-sm">Analyze Soil</button>
                        </div>
                    </form>

                    <div id="soil-result" class="mt-4 d-none">
                        <div class="alert alert-info border-0 shadow-sm rounded-4">
                            <h5 class="alert-heading fw-bold"><i class="fa-solid fa-clipboard-list me-2"></i>Analysis Results</h5>
                            <hr>
                            <p id="soil-analysis-text" class="mb-0"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leaf Color Chart -->
        <div class="tab-pane fade" id="leaf" role="tabpanel" tabindex="0">
            <div class="card shadow-sm border-0 hover-lift">
                <div class="card-body p-4 p-md-5 text-center">
                    <h4 class="card-title fw-bold text-success mb-4">Leaf Color Chart Analyzer</h4>
                    <p class="text-muted mb-4">Select the color closest to your crop's leaf to check Nitrogen deficiency.</p>
                    
                    <div class="d-flex justify-content-center flex-wrap gap-4 mb-5" id="leaf-colors">
                        <div class="leaf-color-box rounded-circle cursor-pointer shadow-lg border border-4 border-white" style="background-color: #d6e22f; width: 100px; height: 100px; transition: transform 0.3s;" data-color="Pale Yellow" onclick="selectLeafColor(this, 'Pale Yellow')"></div>
                        <div class="leaf-color-box rounded-circle cursor-pointer shadow-lg border border-4 border-white" style="background-color: #a4ce3a; width: 100px; height: 100px; transition: transform 0.3s;" data-color="Light Green" onclick="selectLeafColor(this, 'Light Green')"></div>
                        <div class="leaf-color-box rounded-circle cursor-pointer shadow-lg border border-4 border-white" style="background-color: #6bb134; width: 100px; height: 100px; transition: transform 0.3s;" data-color="Green" onclick="selectLeafColor(this, 'Green')"></div>
                        <div class="leaf-color-box rounded-circle cursor-pointer shadow-lg border border-4 border-white" style="background-color: #2b8429; width: 100px; height: 100px; transition: transform 0.3s;" data-color="Dark Green" onclick="selectLeafColor(this, 'Dark Green')"></div>
                    </div>
                    
                    <input type="hidden" id="selected-leaf-color">
                    <button class="btn btn-success px-5 py-3 fw-bold shadow-sm" id="btn-leaf-analyze">Assess Nitrogen Needs</button>

                    <div id="leaf-result" class="alert mt-4 d-none text-start rounded-4 shadow-sm">
                        <h5 class="alert-heading fw-bold"><i class="fa-solid fa-droplet me-2"></i>Action Required</h5>
                        <p id="leaf-advice" class="mb-0"></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sustainable Farming Tips -->
        <div class="tab-pane fade" id="tips" role="tabpanel" tabindex="0">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm border-top border-5 border-success hover-lift">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-success"><i class="fa-solid fa-droplet me-2"></i>Water Optimization</h5>
                            <p class="card-text text-muted">Implementing micro-irrigation systems like drip or sprinkler lowers water usage by 40-50% while improving crop yields. Schedule irrigation during cooler parts of the day to minimize evaporation.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm border-top border-5 border-warning hover-lift">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-warning"><i class="fa-solid fa-bug ms-1 me-2"></i>Integrated Pest Management</h5>
                            <p class="card-text text-muted">Use natural predators and biopesticides to control pests before resorting to chemical options. Rotate crops specifically to disrupt pest life cycles.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm border-top border-5 border-info hover-lift">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-info"><i class="fa-solid fa-recycle me-2"></i>Organic Residue Recycling</h5>
                            <p class="card-text text-muted">Don't burn crop residue. Use it for composting, mulching, or bio-gas production. Mulching helps in conserving moisture and suppressing weed growth.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm border-top border-5 border-primary hover-lift">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-primary"><i class="fa-solid fa-sun me-2"></i>Renewable Energy</h5>
                            <p class="card-text text-muted">Install solar water pumps to reduce dependence on the electricity grid and diesel generators. It provides long-term cost benefits and reduces carbon footprint.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .nav-pills .nav-link {
        color: var(--text-secondary);
        border-radius: var(--radius-md);
        transition: all 0.3s;
    }
    .nav-pills .nav-link.active {
        background: var(--primary) !important;
        box-shadow: var(--shadow-primary);
    }
    .leaf-color-box.selected {
        border-color: var(--primary) !important;
        transform: scale(1.15);
        box-shadow: 0 0 20px var(--primary-200) !important;
    }
</style>

<?php include 'components/footer.php'; ?>
