<?php 
$pageTitle = "Community Q&A";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Page Header -->
<div class="bg-success text-white py-5 text-center hero-section" style="background: linear-gradient(rgba(45, 122, 58, 0.8), rgba(45, 122, 58, 0.9)), url('https://images.unsplash.com/photo-1592424001806-03f9052d9b54?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;">
    <div class="container py-3">
        <h1 class="display-5 fw-bold"><i class="fa-solid fa-users me-3 text-accent"></i>Farmer Community</h1>
        <p class="lead mb-0 text-white-50">Ask questions, share experiences, and learn from global experts.</p>
    </div>
</div>

<!-- Main Content -->
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Ask Question Card -->
            <div class="glass-card mb-5 rounded-4 shadow-sm fade-in-up">
                <div class="card-body p-4 p-md-5">
                    <h5 class="fw-bold text-success mb-4 d-flex align-items-center">
                        <span class="bg-success bg-opacity-10 p-2 rounded-3 me-3">
                            <i class="fa-solid fa-circle-question text-success"></i>
                        </span>
                        Ask a Question
                    </h5>
                    <form id="community-form">
                        <div class="mb-4">
                            <textarea id="qa-input" class="form-control border-0 bg-light p-4" rows="3" placeholder="What's your farming question? (e.g., Best organic fertilizer for tomatoes?)" required style="border-radius: 15px;"></textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-success fw-bold px-5 py-3 shadow-sm rounded-pill">
                                <i class="fa-solid fa-paper-plane me-2"></i> Post Question
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Discussion Thread -->
            <div class="d-flex justify-content-between align-items-center mb-4 fade-in-up">
                <h4 class="fw-bold text-dark mb-0">Recent Discussions</h4>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                        Sort by: Newest
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Newest</a></li>
                        <li><a class="dropdown-item" href="#">Most Popular</a></li>
                    </ul>
                </div>
            </div>

            <div id="qa-container" class="d-flex flex-column gap-4 fade-in-up">
                <!-- Dynamic Q&A gets injected here via script.js -->
            </div>
        </div>
    </div>
</div>

<?php include 'components/footer.php'; ?>
