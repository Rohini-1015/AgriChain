<?php 
$pageTitle = "Disease Detection";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Page Header -->
<div class="bg-primary text-white py-5 text-center hero-section" style="background: linear-gradient(rgba(25, 118, 210, 0.85), rgba(25, 118, 210, 0.95)), url('https://images.unsplash.com/photo-1599839619722-39751411ea63?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;">
    <div class="container py-3">
        <h1 class="display-5 fw-bold"><i class="fa-solid fa-microscope me-3"></i>AI Pest & Disease Detection</h1>
        <p class="lead mb-0">Upload a photo of an infected leaf to get an instant diagnosis and remedies.</p>
    </div>
</div>

<!-- Main Content -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card p-4 p-md-5 rounded-4 shadow-sm fade-in-up">
                <h4 class="fw-bold text-center mb-4 section-heading">Plant Image Upload</h4>
                
                <!-- Upload Container -->
                <div class="upload-container p-5 text-center mb-4" id="drop-area" style="border: 2px dashed var(--primary); background: rgba(45, 122, 58, 0.03); border-radius: 20px; transition: all 0.3s;">
                    <input type="file" id="image-upload" accept="image/*" class="d-none">
                    <label for="image-upload" class="cursor-pointer d-block m-0">
                        <i class="fa-solid fa-cloud-arrow-up fa-4x mb-3 text-primary"></i>
                        <h5 class="mb-1 fw-bold text-primary">Click to upload image</h5>
                        <p class="text-muted small mb-0">or drag and drop here (JPG, PNG)</p>
                    </label>
                </div>

                <!-- Preview Container -->
                <div id="preview-container" class="mt-4 text-center d-none">
                    <div class="preview-frame d-inline-block position-relative mb-4 p-1 bg-white shadow-sm rounded-4 border border-primary border-opacity-25">
                        <img id="image-preview" class="img-fluid rounded-4" style="max-height: 400px; object-fit: cover;">
                    </div>
                    <div class="d-flex justify-content-center gap-3">
                        <button class="btn btn-outline-danger btn-lg px-4" id="btn-remove"><i class="fa-solid fa-trash me-2"></i>Remove</button>
                        <button class="btn btn-success btn-lg px-4 fw-bold" id="btn-detect"><i class="fa-solid fa-magnifying-glass me-2"></i>Detect Disease</button>
                    </div>
                </div>

                <!-- Loading State -->
                <div id="loading-state" class="text-center mt-5 d-none">
                    <div class="spinner-grow text-success" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h5 class="mt-3 text-success fw-bold">AI is analyzing the image...</h5>
                    <p class="text-muted small">Comparing visual features with thousands of plant diseases dataset.</p>
                </div>

                <!-- Result Container -->
                <div id="result-container" class="mt-5 d-none">
                    <div class="alert border-0 shadow-lg rounded-4 p-4" style="background: white; border-left: 6px solid var(--primary) !important;">
                        <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-4 text-center" style="width: 80px; height: 80px; display: flex; flex-direction: column; justify-content: center;">
                                <h3 class="mb-0 text-primary fw-bold" id="confidence-score">98%</h3>
                                <small class="text-muted d-block" style="font-size: 0.65rem;">Match</small>
                            </div>
                            <div>
                                <span class="badge bg-danger rounded-pill mb-2 px-3"><i class="fa-solid fa-triangle-exclamation me-1"></i> Disease Detected</span>
                                <h4 class="fw-bold mb-1 text-dark" id="disease-name">Early Blight</h4>
                                <p class="mb-0 text-primary small fw-bold"><i class="fa-solid fa-leaf me-1"></i> Crop: Tomato</p>
                            </div>
                        </div>
                        <div class="remedy-box p-3 rounded-3" style="background: var(--primary-50);">
                            <h6 class="fw-bold mb-2 text-primary"><i class="fa-solid fa-prescription-bottle-medical me-2"></i>Recommended Action:</h6>
                            <p class="mb-0 text-dark small-9" id="disease-remedy">Remove infected leaves and apply a copper-based fungicide. Ensure proper spacing for air circulation.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
    .upload-container:hover {
        background: rgba(45, 122, 58, 0.08) !important;
        border-color: var(--primary-dark) !important;
        transform: scale(1.01);
    }
    .preview-frame {
        box-shadow: 0 12px 40px rgba(0,0,0,0.12) !important;
    }
</style>

<?php include 'components/footer.php'; ?>
