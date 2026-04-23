<?php 
$pageTitle = "Hire Labour";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Page Header -->
<div class="hero-section" style="background: linear-gradient(160deg, rgba(15,18,16,0.6) 0%, rgba(15,18,16,0.8) 100%), url('https://images.unsplash.com/photo-1592424001806-03f9052d9b54?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover; padding: 120px 0 100px;">
    <div class="container text-center">
        <span class="hero-subtitle animated fadeInDown"><i class="fa-solid fa-users-gear"></i> Skilled Labour</span>
        <h1 class="display-4 fw-bold text-white mb-3 fade-in-up">Hire Farm Workers</h1>
        <p class="lead text-white-50 fade-in-up" style="animation-delay: 0.1s;">Connect with experienced agricultural labour for all your farming needs.</p>
    </div>
</div>

<!-- Booking Form Section -->
<section class="premium-forms-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10" id="labour">
                <form class="premium-glass-card fade-in-section" onsubmit="event.preventDefault(); showSuccess(this, 'Labour request submitted!');">
                    <fieldset>
                        <legend><i class="fa-solid fa-users-gear me-2" style="color:var(--accent);"></i> Skilled Labour Hiring</legend>
                        <input type="hidden" name="form_type" value="labour_hiring">
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-6 form-floating">
                                <input type="text" class="form-control" id="lab-name" placeholder="Name" required autocomplete="name">
                                <label for="lab-name" class="ms-2">Full Name</label>
                            </div>
                            <div class="col-md-6 form-floating">
                                <input type="tel" class="form-control" id="lab-phone" placeholder="Phone" required pattern="\d{10}">
                                <label for="lab-phone" class="ms-2">Phone Number</label>
                            </div>
                        </div>

                        <!-- Radio & Checkbox grouping -->
                        <div class="row g-4 mb-4 bg-white bg-opacity-10 p-4 rounded-4 mx-0">
                            <div class="col-md-6 border-end border-white border-opacity-10">
                                <label class="form-label text-white fw-bold mb-3"><i class="fa-solid fa-venus-mars me-2"></i> Gender Preference</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender_pref" id="g-male" value="male" required>
                                    <label class="form-check-label" for="g-male">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender_pref" id="g-female" value="female">
                                    <label class="form-check-label" for="g-female">Female</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender_pref" id="g-any" value="any" checked>
                                    <label class="form-check-label" for="g-any">Any</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-white fw-bold mb-3"><i class="fa-solid fa-list-check me-2"></i> Skills Needed</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="skill-harvest" value="harvesting">
                                    <label class="form-check-label" for="skill-harvest">Harvesting</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="skill-sow" value="sowing">
                                    <label class="form-check-label" for="skill-sow">Sowing</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="skill-spray" value="spraying">
                                    <label class="form-check-label" for="skill-spray">Spraying</label>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-4 form-floating">
                                <input type="number" class="form-control" id="lab-workers" placeholder="Count" min="1" max="50" required>
                                <label for="lab-workers" class="ms-2">No. of Workers Required</label>
                            </div>
                            <div class="col-md-4 form-floating">
                                <select class="form-select" id="lab-work-type" required>
                                    <option value="" disabled selected>Select task...</option>
                                    <option value="harvest">Manual Harvesting</option>
                                    <option value="plant">Planting / Sowing</option>
                                    <option value="clear">Land Clearing</option>
                                </select>
                                <label for="lab-work-type" class="ms-2">Primary Work Type</label>
                            </div>
                            <div class="col-md-4 form-floating">
                                <select class="form-select" id="lab-duration" required>
                                    <option value="" disabled selected>Select duration...</option>
                                    <option value="half">Half Day (4 hrs)</option>
                                    <option value="full">Full Day (8 hrs)</option>
                                    <option value="week">Weekly Contract</option>
                                </select>
                                <label for="lab-duration" class="ms-2">Duration</label>
                            </div>
                        </div>

                        <div class="mb-4 form-floating">
                            <textarea class="form-control" id="lab-notes" placeholder="Notes" style="height: 120px" maxlength="500"></textarea>
                            <label for="lab-notes" class="ms-2">Additional Instructions (Max 500 chars)</label>
                        </div>

                        <div class="d-flex gap-3 mt-5">
                            <button type="submit" class="btn btn-premium-submit flex-grow-1 shadow-lg py-3"><i class="fa-solid fa-users me-2"></i> Hire Labour</button>
                            <button type="reset" class="btn btn-premium-reset px-4"><i class="fa-solid fa-rotate-right me-2"></i> Reset</button>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Success Notification Script (already in footer or inline) -->
<script>
function showSuccess(formEl, msg) {
    formEl.style.boxShadow = '0 0 60px rgba(45,122,58,0.5)';
    const btn = formEl.querySelector('button[type="submit"]');
    const origHtml = btn.innerHTML;
    btn.innerHTML = '<i class="fa-solid fa-check-circle me-2"></i>' + msg;
    btn.style.background = 'var(--primary)';
    btn.style.color = '#fff';
    btn.disabled = true;
    
    setTimeout(() => {
        formEl.style.boxShadow = '';
        btn.innerHTML = origHtml;
        btn.style.background = '';
        btn.style.color = '';
        btn.disabled = false;
        formEl.reset();
    }, 3000);
}
</script>

<?php include 'components/footer.php'; ?>
