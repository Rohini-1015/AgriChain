<?php 
$pageTitle = "Contact Us";
include 'components/head.php'; 
include 'components/navbar.php'; 
?>

<!-- Page Header -->
<div class="bg-success text-white py-5 text-center hero-section" style="background: linear-gradient(rgba(45, 122, 58, 0.8), rgba(45, 122, 58, 0.9)), url('https://images.unsplash.com/photo-1592424001806-03f9052d9b54?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;">
    <div class="container py-3">
        <h1 class="display-5 fw-bold"><i class="fa-solid fa-envelope me-3"></i>Get In Touch</h1>
        <p class="lead mb-0">Have questions? Our experts are here to help.</p>
    </div>
</div>

<!-- Main Content -->
<div class="container py-5">
    <div class="row g-5">
        <!-- Contact Info -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-lg h-100 bg-success text-white hover-lift" style="border-radius: 20px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%) !important;">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold mb-4">Contact Information</h4>
                    <p class="mb-5 text-white-50">Fill up the form and our team will get back to you within 24 hours.</p>

                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3 me-3">
                            <i class="fa-solid fa-phone fa-xl"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Phone</h6>
                            <p class="mb-0 text-white-50">+1 (800) 123-FARM</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3 me-3">
                            <i class="fa-solid fa-envelope fa-xl"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Email</h6>
                            <p class="mb-0 text-white-50">support@smartfarming.ai</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-5">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3 me-3">
                            <i class="fa-solid fa-location-dot fa-xl"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Address</h6>
                            <p class="mb-0 text-white-50">123 Agri-Tech Park, Silicon Valley, CA</p>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mt-auto">
                        <a href="#" class="btn btn-outline-light rounded-circle p-0" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="btn btn-outline-light rounded-circle p-0" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" class="btn btn-outline-light rounded-circle p-0" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;"><i class="fa-brands fa-facebook-f"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-8">
            <div class="glass-card p-4 p-md-5 rounded-4 h-100 shadow-sm">
                <h4 class="fw-bold text-success mb-4">Send us a Message</h4>
                <form id="contactForm">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="contact-name" class="form-label fw-bold">Full Name</label>
                            <input type="text" class="form-control py-3" id="contact-name" placeholder="John Doe" required>
                        </div>
                        <div class="col-md-6">
                            <label for="contact-email" class="form-label fw-bold">Email Address</label>
                            <input type="email" class="form-control py-3" id="contact-email" placeholder="john@example.com" required>
                        </div>
                        <div class="col-12">
                            <label for="contact-subject" class="form-label fw-bold">Subject</label>
                            <input type="text" class="form-control py-3" id="contact-subject" placeholder="How can we help?" required>
                        </div>
                        <div class="col-12">
                            <label for="contact-message" class="form-label fw-bold">Message</label>
                            <textarea class="form-control py-3" id="contact-message" rows="5" placeholder="Write your message here..." required></textarea>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-success px-5 py-3 fw-bold shadow-sm">
                                <i class="fa-solid fa-paper-plane me-2"></i> Send Message
                            </button>
                        </div>
                    </div>
                </form>
                <div id="contact-success" class="alert alert-success mt-4 d-none rounded-4 border-0 shadow-sm animated fadeIn">
                    <i class="fa-solid fa-circle-check me-2"></i>Thank you! Your message has been sent successfully. We'll be in touch shortly.
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'components/footer.php'; ?>
