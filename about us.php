<?php include 'includes/header.php'; ?>

<!-- ===== ABOUT US SECTION ===== -->
<section class="about-section">

    <div class="about-header">
        <h1>About Us</h1>
        <p>Providing trusted technology products and reliable IT services across the Bicol Region.</p>
    </div>

    <div class="about-cards">

        <div class="card">
            <div class="icon">
                <i class="fa-solid fa-building"></i>
            </div>
            <h3>WHO WE ARE</h3>
            <p>
                <strong>Zhuren Tech Solutions</strong> is a retail business specializing in technology products
                such as laptops, desktops, computer peripherals, networking and server equipment, IP phones,
                UPS units, printers, CCTV cameras, biometric devices, scanners, and IT accessories.
            </p>
        </div>

        <div class="card">
            <div class="icon">
                <i class="fa-solid fa-screwdriver-wrench"></i>
            </div>
            <h3>WHAT WE DO</h3>
            <p>
                We provide reliable services including computer repair and maintenance, installation services,
                and professional networking solutions to support both personal and business needs.
            </p>
        </div>

        <div class="card">
            <div class="icon">
                <i class="fa-solid fa-users"></i>
            </div>
            <h3>WHO WE SERVE</h3>
            <p>
                We serve individual consumers and institutions such as schools, universities, government agencies,
                offices, hospitals, and hotels across the <strong>Bicol Region</strong>.
            </p>
        </div>

    </div>

    <!-- Decorative Shapes -->
    <div class="about-bg-shape"></div>

</section>
<BR>
<BR>
<BR>

<!-- ===== CONTACT SECTION ===== -->
<section class="contact-section">
    <div class="contact-header">
        <h1>Contact Us</h1>
        <p>We’d love to hear from you! Reach out to us through the information below.</p>
    </div>

    <div class="contact-cards">
        <div class="card">
            <div class="icon">
                <i class="fa-solid fa-envelope"></i>
            </div>
            <h3>EMAIL / FACEBOOK</h3>
            <p> zhurentechsolution@gmail.com<br> @zhurentechsolution </p>
        </div>

        <div class="card">
            <div class="icon">
                <i class="fa-solid fa-phone"></i>
            </div>
            <h3>PHONE</h3>
            <p> 0917-775-3297 </p>
        </div>

        <div class="card">
            <div class="icon">
                <i class="fa-solid fa-location-dot"></i>
            </div>
            <h3>OUR OFFICE</h3>
            <p> Velasco St. Vel-Amor<br> Brgy 18 Cabagñan West<br> Legazpi City </p>
        </div>
    </div>

    <!-- Decorative Shapes -->
    <div class="contact-bg-shape"></div>
</section>

<!-- ===== SERVICE POLICY SECTION ===== -->
<section class="policy-section">
    <div class="policy-header">
        <h1>Service Policy</h1>
        <p>Please review our service terms to ensure a smooth and transparent transaction.</p>
    </div>

    <div class="policy-box">

        <h2>Pre-Service Policy</h2>

        <h3>File Corruption Disclaimer</h3>
        <ul>
            <li>Zhuren Tech Solutions is <strong>not liable</strong> for any data loss, corruption, or damage to files during the repair process.</li>
            <li>Customers are advised to <strong>back up their data</strong> before submitting their devices for repair.</li>
        </ul>

        <h3>Initial Service Deposit</h3>
        <ul>
            <li>A <strong>₱250 initial deposit</strong> is required before any service or diagnostic check is performed.</li>
            <li>This deposit is <strong>non-refundable</strong>, regardless of the repair outcome.</li>
            <li>The deposit will be <strong>deducted from the total repair cost</strong> if the service proceeds.</li>
        </ul>

        <h3>Job Order Tracking</h3>
        <ul>
            <li>Customers will receive a <strong>claiming stub</strong> upon submitting their unit.</li>
            <li>The stub contains the <strong>Job Order (JO) number</strong> used to track the repair status.</li>
        </ul>

        <h2>During Service Policy</h2>

        <h3>Parts Replacement and Downpayment</h3>
        <ul>
            <li>If replacement parts are required, management will inform the customer of the estimated cost.</li>
            <li>A <strong>50% downpayment</strong> of the total parts cost is required before ordering the necessary parts.</li>
        </ul>

        <h3>Repair Feasibility Disclaimer</h3>
        <ul>
            <li>Zhuren Tech Solutions <strong>cannot guarantee</strong> that all units can be fully repaired.</li>
            <li>Some devices may be deemed <strong>unrepairable</strong> due to extensive damage.</li>
            <li>The repair outcome will be based on the <strong>technician’s assessment</strong>.</li>
        </ul>

        <h2>Post-Service Policy</h2>

        <h3>Claiming of Repaired Units</h3>
        <ul>
            <li>Customers <strong>must present the claiming stub</strong> when picking up the repaired device.</li>
            <li>Without the stub, the device <strong>cannot be released</strong>.</li>
        </ul>

        <h2>Pick-Up Timeframe</h2>
        <ul>
            <li>Repaired units must be claimed <strong>within 2–3 days</strong> after notification.</li>
            <li>Failure to claim will result in a <strong>₱50 per day storage fee</strong>.</li>
        </ul>

        

    </div>

    <!-- Decorative Shapes -->
    <div class="policy-bg-shape"></div>
</section>

<style>
/* ===== GENERAL RESET ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
}

body {
    background: #001f3f;
    color: #ffffff;
}

/* ===== SECTION HEADERS ===== */
.about-header, .contact-header, .policy-header {
    text-align: center; /* CENTER ALL HEADERS */
}

.about-header h1, .contact-header h1, .policy-header h1 {
    font-size: 48px;
    font-weight: 700;
    margin-bottom: 15px;
    background: linear-gradient(90deg, #ff6b6b, #feca57);
    background-clip: text;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.about-header p, .contact-header p, .policy-header p {
    font-size: 18px;
    margin-bottom: 50px;
    color: #ffffff;
}

/* ===== CARD STYLING ===== */
.about-cards, .contact-cards {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    justify-content: center;
    position: relative;
    z-index: 2;
}

.card {
    background: #ffffff;
    color: #222;
    padding: 30px 25px;
    border-radius: 20px;
    width: 300px;
    text-align: center;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    transition: all 0.3s ease-in-out;
}

.card:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 25px 50px rgba(0,0,0,0.25);
}

/* ICONS */
.card .icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #ff6b6b, #feca57);
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 28px;
}

/* HEADINGS & PARAGRAPHS */
.card h3 {
    font-size: 22px;
    margin-bottom: 15px;
    font-weight: 600;
}

.card p {
    font-size: 14px;
    line-height: 1.6;
    color: #333;
}

/* ===== POLICY BOX ===== */
.policy-section {
    max-width: 1200px;
    margin: 80px auto;
    padding: 0 20px;
    position: relative;
    z-index: 2;
}

.policy-box {
    background: rgba(2, 41, 80, 0.95);
    padding: 50px 35px;
    border-radius: 25px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
    text-align: left;
}

.policy-box h2 {
    color: #ffee02;
    font-size: 36px;
    margin-top: 40px;
    margin-bottom: 20px;
    border-bottom: 3px solid #ff6b6b;
    display: inline-block;
    padding-bottom: 5px;
}

.policy-box h3 {
    color: #ffffff;
    font-size: 22px;
    margin-top: 25px;
}

.policy-box ul {
    list-style-type: disc;
    padding-left: 30px;
    margin-top: 10px;
}

.policy-box ul li {
    color: #ffffff;
    font-size: 16px;
    margin-bottom: 10px;
    line-height: 1.7;
    transition: color 0.3s ease;
}

.policy-box ul li:hover {
    color: #fabf41;
}

.policy-footer {
    text-align: center;
    margin-top: 50px;
    font-size: 18px;
}

/* ===== DECORATIVE SHAPES ===== */
.about-bg-shape, .contact-bg-shape, .policy-bg-shape {
    position: absolute;
    border-radius: 50%;
    opacity: 0.08;
    z-index: 1;
}

.about-bg-shape {
    width: 400px;
    height: 400px;
    background: linear-gradient(135deg, #ff6b6b, #feca57);
    top: -80px;
    left: -50px;
}

.contact-bg-shape {
    width: 500px;
    height: 500px;
    background: linear-gradient(135deg, #48dbfb, #1dd1a1);
    bottom: -100px;
    right: -50px;
}

.policy-bg-shape {
    width: 450px;
    height: 450px;
    background: linear-gradient(135deg, #ff9ff3, #feca57);
    top: -80px;
    right: -60px;
}

/* ===== RESPONSIVE ===== */
@media screen and (max-width: 992px) {
    .about-cards, .contact-cards { flex-direction: column; align-items: center; }
    .card { width: 90%; }
}

@media screen and (max-width: 480px) {
    .about-header h1, .contact-header h1, .policy-header h1 { font-size: 36px; }
    .policy-box h2 { font-size: 28px; }
    .policy-box h3 { font-size: 20px; }
    .policy-box ul li { font-size: 14px; }
}
</style>

<?php include 'includes/footer.php'; ?>
