<?php 
$pageTitle = "Logistics & Transport";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Page Header -->
<div class="hero-section" style="background: linear-gradient(160deg, rgba(15,18,16,0.6) 0%, rgba(15,18,16,0.8) 100%), url('https://images.unsplash.com/photo-1592424001806-03f9052d9b54?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover; padding: 120px 0 100px;">
    <div class="container text-center">
        <span class="hero-subtitle animated fadeInDown"><i class="fa-solid fa-truck-fast"></i> Logistics</span>
        <h1 class="display-4 fw-bold text-white mb-3 fade-in-up">Transport & Logistics</h1>
        <p class="lead text-white-50 fade-in-up" style="animation-delay: 0.1s;">Reliable transport to move your harvest from farm to market safely and on time.</p>
    </div>
</div>

<!-- Booking Form Section -->
<section class="premium-forms-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10" id="transport">
                <form class="premium-glass-card fade-in-section" onsubmit="event.preventDefault(); showSuccess(this, 'Transport booked successfully!');">
                    <fieldset>
                        <legend><i class="fa-solid fa-truck-fast me-2" style="color:var(--accent);"></i> Logistics & Transport</legend>
                        <input type="hidden" name="form_type" value="transport">
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-6 form-floating">
                                <input type="text" class="form-control" id="log-name" placeholder="Name" required autocomplete="name">
                                <label for="log-name" class="ms-2">Full Name</label>
                            </div>
                            <div class="col-md-6 form-floating">
                                <input type="tel" class="form-control" id="log-phone" placeholder="Phone" required pattern="\d{10}">
                                <label for="log-phone" class="ms-2">Phone Number</label>
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-4 form-floating">
                                <select class="form-select" id="log-goods" required>
                                    <option value="" disabled selected>Type...</option>
                                    <option value="grains">Grains/Wheat (Dry)</option>
                                    <option value="veg">Vegetables (Fresh)</option>
                                    <option value="equip">Farming Equipment</option>
                                </select>
                                <label for="log-goods" class="ms-2">Goods Type</label>
                            </div>
                            <div class="col-md-4 form-floating">
                                <input type="number" class="form-control" id="log-weight" placeholder="Tons" min="0.1" step="0.1" required>
                                <label for="log-weight" class="ms-2">Total Weight (Tons)</label>
                            </div>
                            <div class="col-md-4 form-floating">
                                <input type="date" class="form-control" id="log-date" required min="<?php echo date('Y-m-d'); ?>">
                                <label for="log-date" class="ms-2">Transport Date</label>
                            </div>
                        </div>

                        <!-- Priority Range Output -->
                        <div class="row g-4 mb-4 align-items-center bg-white bg-opacity-10 p-4 rounded-4 mx-0">
                            <div class="col-md-4">
                                <label class="form-label text-white fw-bold mb-0"><i class="fa-solid fa-bolt me-2"></i> Priority Level</label>
                            </div>
                            <div class="col-md-6">
                                <input type="range" class="form-range" id="log-priority" min="1" max="3" step="1" value="1" oninput="updatePriority(this.value)">
                            </div>
                            <div class="col-md-2 text-end">
                                <output id="priorityOut" class="range-output-badge bg-success text-white">Standard</output>
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6 form-floating">
                                <input type="text" class="form-control" id="log-pickup" placeholder="Pickup Village/City" required>
                                <label for="log-pickup" class="ms-2"><i class="fa-solid fa-map-pin me-1 text-danger"></i> Pickup Location</label>
                            </div>
                            <div class="col-md-6 form-floating">
                                <input type="text" class="form-control" id="log-drop" placeholder="Drop Village/City" required>
                                <label for="log-drop" class="ms-2"><i class="fa-solid fa-location-dot me-1 text-success"></i> Drop-off Location</label>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-5">
                            <button type="submit" class="btn btn-premium-submit flex-grow-1 shadow-lg py-3"><i class="fa-solid fa-route me-2"></i> Confirm Route</button>
                            <button type="reset" class="btn btn-premium-reset px-4"><i class="fa-solid fa-rotate-right me-2"></i> Reset</button>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Scripts -->
<script>
function updatePriority(val) {
    const out = document.getElementById('priorityOut');
    if(val == 1) { out.innerText = 'Standard'; out.className = 'range-output-badge bg-success text-white'; }
    if(val == 2) { out.innerText = 'Express'; out.className = 'range-output-badge bg-warning text-dark'; }
    if(val == 3) { out.innerText = 'Urgent'; out.className = 'range-output-badge bg-danger text-white'; }
}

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
        updatePriority(1);
    }, 3000);
}
</script>

<?php include 'components/footer.php'; ?>
