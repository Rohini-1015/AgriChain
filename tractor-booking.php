<?php 
$pageTitle = "Tractor Rental";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Page Header -->
<div class="hero-section" style="background: linear-gradient(160deg, rgba(15,18,16,0.6) 0%, rgba(15,18,16,0.8) 100%), url('https://images.unsplash.com/photo-1592424001806-03f9052d9b54?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover; padding: 120px 0 100px;">
    <div class="container text-center">
        <span class="hero-subtitle animated fadeInDown"><i class="fa-solid fa-tractor"></i> Tractor Rental</span>
        <h1 class="display-4 fw-bold text-white mb-3 fade-in-up">Premium Tractor Booking</h1>
        <p class="lead text-white-50 fade-in-up" style="animation-delay: 0.1s;">Rent modern tractors and implements — tailored for your farm needs.</p>
    </div>
</div>

<!-- Booking Form Section -->
<section class="premium-forms-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10" id="tractor">
                <form class="premium-glass-card fade-in-section" onsubmit="event.preventDefault(); showSuccess(this, 'Tractor booked successfully!');">
                    <fieldset>
                        <legend><i class="fa-solid fa-tractor me-2" style="color:var(--accent);"></i> Tractor Rental Booking</legend>
                        <input type="hidden" name="form_type" value="tractor_rental">
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                                    <div class="form-floating flex-grow-1 form-floating-icon">
                                        <input type="text" class="form-control" id="tr-name" name="user_name" placeholder="Name" required minlength="3" autocomplete="name">
                                        <label for="tr-name">Full Name</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                                    <div class="form-floating flex-grow-1 form-floating-icon">
                                        <input type="tel" class="form-control" id="tr-phone" name="phone" placeholder="Phone" required pattern="[0-9]{10}">
                                        <label for="tr-phone">Phone Number</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                                    <div class="form-floating flex-grow-1 form-floating-icon">
                                        <input type="email" class="form-control" id="tr-email" name="email" placeholder="Email" required autocomplete="email">
                                        <label for="tr-email">Email Address</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6 form-floating">
                                <input class="form-control" list="villageOptions" id="tr-location" name="location" placeholder="Select Village" required>
                                <datalist id="villageOptions">
                                    <option value="Farmville">
                                    <option value="Greenfield">
                                    <option value="Agri City">
                                </datalist>
                                <label for="tr-location" class="ms-2">Village / City</label>
                            </div>
                            <div class="col-md-6 form-floating">
                                <select class="form-select" id="tr-type" name="tractor_type" required>
                                    <option value="" disabled selected>Select equipment...</option>
                                    <option value="mini">Mini Tractor (20 HP)</option>
                                    <option value="heavy">Heavy Duty (50+ HP)</option>
                                    <option value="harvester">Combine Harvester</option>
                                </select>
                                <label for="tr-type" class="ms-2">Tractor / Implements Required</label>
                            </div>
                        </div>

                        <!-- Range Slider + Output -->
                        <div class="row g-4 mb-4 align-items-center bg-white bg-opacity-10 p-4 rounded-4 mx-0">
                            <div class="col-md-5">
                                <label class="form-label text-white fw-bold mb-0"><i class="fa-solid fa-ruler-combined me-2"></i> Land Size (Acres)</label>
                            </div>
                            <div class="col-md-5">
                                <input type="range" class="form-range" id="tr-land" name="land_size" min="1" max="100" step="1" value="5" oninput="trLandOut.value = trLand.value + ' Acres'">
                            </div>
                            <div class="col-md-2 text-end">
                                <output id="trLandOut" class="range-output-badge">5 Acres</output>
                            </div>
                        </div>

                        <!-- Date/Time + File -->
                        <div class="row g-4 mb-4">
                            <div class="col-md-4 form-floating">
                                <input type="date" class="form-control" id="tr-date" name="rental_date" required min="<?php echo date('Y-m-d'); ?>">
                                <label for="tr-date" class="ms-2">Required Date</label>
                            </div>
                            <div class="col-md-4 form-floating">
                                <input type="time" class="form-control" id="tr-time" name="rental_time" required>
                                <label for="tr-time" class="ms-2">Required Time</label>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-white small fw-bold mb-1">Upload Land Image (Optional)</label>
                                <input class="form-control" type="file" id="tr-file" name="land_image" accept="image/*" style="border-radius:var(--radius-md);">
                            </div>
                        </div>

                        <div class="d-flex gap-3 mt-5">
                            <button type="submit" class="btn btn-premium-submit flex-grow-1 shadow-lg py-3"><i class="fa-solid fa-paper-plane me-2"></i> Confirm Booking</button>
                            <button type="reset" class="btn btn-premium-reset px-4"><i class="fa-solid fa-rotate-right me-2"></i> Reset</button>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Success Notification Script -->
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
        if(document.getElementById('trLandOut')) document.getElementById('trLandOut').value = '5 Acres';
    }, 3000);
}
</script>

<?php include 'components/footer.php'; ?>
