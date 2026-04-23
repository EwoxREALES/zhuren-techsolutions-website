<?php
session_start();
include 'includes/header.php'; // This ensures your redesigned navbar is at the top
?>

<style>
:root {
    --navy: #001f3f;
    --gold: #D4AF37;
    --apple-gray: #f5f5f7;
    --text-dark: #1d1d1f;
    --text-secondary: #6e6e73;
}

body { background-color: #ffffff; color: var(--text-dark); font-family: 'Inter', -apple-system, sans-serif; }

/* Contact Hero Section */
.contact-hero {
    padding: 100px 8% 60px;
    text-align: center;
    background: linear-gradient(to bottom, #fcfcfc, #ffffff);
}
.contact-hero h1 { font-size: 52px; font-weight: 700; color: var(--navy); letter-spacing: -1.5px; margin-bottom: 20px; }
.contact-hero p { font-size: 21px; color: var(--text-secondary); max-width: 700px; margin: 0 auto; line-height: 1.5; }

/* Layout Grid */
.contact-grid {
    max-width: 1200px;
    margin: 0 auto 100px;
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    gap: 80px;
    padding: 0 5%;
}

/* Info Cards (Left Side) */
.info-section { display: flex; flex-direction: column; gap: 40px; }

.contact-method { display: flex; gap: 20px; align-items: flex-start; }
.contact-method i { 
    font-size: 20px; 
    color: var(--navy); 
    background: var(--apple-gray); 
    padding: 15px; 
    border-radius: 12px; 
}
.contact-method h3 { font-size: 18px; font-weight: 600; margin-bottom: 5px; }
.contact-method p { font-size: 15px; color: var(--text-secondary); line-height: 1.6; }
.contact-link { color: #0066cc; text-decoration: none; font-weight: 500; }
.contact-link:hover { text-decoration: underline; }

/* Form Design (Right Side) */
.form-card {
    background: #fff;
    padding: 40px;
    border-radius: 24px;
    border: 1px solid #e5e5e5;
    box-shadow: 0 10px 30px rgba(0,0,0,0.03);
}

.form-group { margin-bottom: 24px; }
.form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 10px; color: var(--text-dark); }
.form-group input, .form-group textarea {
    width: 100%;
    padding: 14px 18px;
    border: 1.5px solid #d2d2d7;
    border-radius: 12px;
    font-size: 16px;
    transition: all 0.3s ease;
}
.form-group input:focus, .form-group textarea:focus {
    border-color: var(--navy);
    outline: none;
    box-shadow: 0 0 0 4px rgba(0, 31, 63, 0.08);
}

.submit-btn {
    width: 100%;
    background: var(--navy);
    color: #fff;
    border: none;
    padding: 16px;
    border-radius: 12px;
    font-size: 17px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}
.submit-btn:hover { background: var(--gold); color: var(--navy); }

/* Responsive */
@media (max-width: 900px) {
    .contact-grid { grid-template-columns: 1fr; gap: 60px; }
    .contact-hero h1 { font-size: 38px; }
}
</style>

<div class="contact-hero">
    <h1>Get in touch.</h1>
    <p>Have a question for our technical team or need a custom quote? We're here to provide the solutions you need.</p>
</div>

<div class="contact-grid">
    <div class="info-section">
        <div class="contact-method">
            <i class="fa-solid fa-envelope"></i>
            <div>
                <h3>Email us</h3>
                <p>For general inquiries and support.</p>
                <a href="mailto:support@zhurentech.com" class="contact-link">support@zhurentech.com</a>
            </div>
        </div>

        <div class="contact-method">
            <i class="fa-solid fa-phone"></i>
            <div>
                <h3>Call us</h3>
                <p>Monday–Friday, 8:30am to 5:30pm.</p>
                <a href="tel:+63123456789" class="contact-link">+63 (123) 456-789</a>
            </div>
        </div>

        <div class="contact-method">
            <i class="fa-solid fa-location-dot"></i>
            <div>
                <h3>Visit our Hub</h3>
                <p>Velasco St. Brgy 18 Cabagñan West Legazpi City</p>
                <a href="#" class="contact-link">Get Directions</a>
            </div>
        </div>
    </div>

    <div class="form-card">
        <form action="#" method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>
            
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="email@example.com" required>
            </div>

            <div class="form-group">
                <label>How can we help?</label>
                <textarea name="message" rows="4" placeholder="Tell us about your project or hardware issue..." required></textarea>
            </div>

            <button type="submit" class="submit-btn">Send Message</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>