<?php 
session_start();
include 'includes/header.php'; 

/* ================= PRODUCT DATA ================= */

?>

<style>
/* --- GLOBAL & RESET --- */
* { margin:0; padding:0; box-sizing:border-box; font-family:'Inter', 'Segoe UI', Arial, sans-serif; scroll-behavior:smooth; }
body { background:#f4f6f9; color:#222; line-height:1.6; }

/* --- HERO SECTION --- */
.hero { position:relative; height:90vh; min-height:550px; color:#fff; overflow:hidden; }
.hero-slider { position:absolute; inset:0; z-index:-1; }
.slide { position:absolute; width:100%; height:100%; background-size:cover; background-position:center; opacity:0; transition:opacity 1s ease; }
.slide.active { opacity:1; }
.hero::after { content:''; position:absolute; inset:0; background:rgba(0,31,63,.75); }
.hero .container { position:relative; z-index:2; height:100%; display:flex; justify-content:center; align-items:center; text-align:center; flex-direction: column; }
.hero h1 { font-size:48px; font-weight:800; color:#F4C430; margin-bottom:10px; }
.hero h2 { font-size:24px; font-weight:400; color:#fff; margin-bottom:15px; }
.hero p { font-size:18px; opacity:.9; color:#fff; margin-bottom:35px; }

/* --- REUSABLE BUTTONS --- */
.btn, .btn-outline { display:inline-block; padding:14px 35px; border-radius:50px; text-decoration:none; font-weight:700; transition:.3s ease; border:none; cursor:pointer; }
.btn-primary { background:#F4C430; color:#001f3f; }
.btn-outline { border:2px solid #F4C430; color:#F4C430; margin-left: 15px; }
.btn:hover { background:#D9AE2B; transform:translateY(-3px); box-shadow:0 8px 20px rgba(244,196,48,.3); color: #001f3f; }


/* --- QUICK VIEW TRIGGER --- */
.quick-view-trigger { position: absolute; top: 15px; right: 15px; background: #001f3f; color: #F4C430; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; opacity: 0; transition: 0.3s; z-index: 6; }
.product-card:hover .quick-view-trigger { opacity: 1; }

/* --- REPAIR SERVICES --- */
.repair-services { padding: 100px 0; background: #fff; text-align: center; }
.service-grid { display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; max-width: 1200px; margin: 50px auto; }
.service-card { background: #fff; width: 320px; padding: 35px; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.04); transition: 0.4s; border: 1px solid #f0f0f0; }
.service-card:hover { transform: translateY(-10px); border-color: #F4C430; }
.service-card img { width: 100%; height: 160px; object-fit: cover; border-radius: 12px; margin-bottom: 25px; }
.job-order-btn { display: inline-block; background: #001f3f; color: #F4C430; text-decoration: none; padding: 18px 50px; font-size: 18px; font-weight: 800; border-radius: 50px; transition: 0.3s; margin-top: 30px; box-shadow: 0 10px 30px rgba(0,31,63,0.2); border: none; cursor: pointer; }
.job-order-btn:hover { background: #F4C430; color: #001f3f; transform: scale(1.05); }

/* --- ABOUT SECTION (BENTO REDESIGN) --- */
.about-section { padding: 120px 0; background: #001f3f; color: #fff; }
.about-container { max-width: 1200px; margin: auto; padding: 0 20px; }

.hero-intro-minimal { max-width: 850px; margin: 0 auto 80px; text-align: center; }
.eyebrow { color: #F4C430; text-transform: uppercase; letter-spacing: 4px; font-size: 13px; font-weight: 700; display: block; margin-bottom: 15px; }
.display-title { font-size: 52px; font-weight: 800; line-height: 1.1; color: #fff; margin-bottom: 25px; }
.accent-line { width: 60px; height: 4px; background: #F4C430; margin: 0 auto 30px; border-radius: 2px; }
.lead-text { font-size: 20px; line-height: 1.7; color: rgba(255,255,255,0.85); }

.core-bento-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 80px; }
.bento-main { background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%); border: 1px solid rgba(255,255,255,0.1); border-radius: 30px; padding: 50px; position: relative; overflow: hidden; display: flex; align-items: center; }
.bento-main h3 { font-size: 32px; color: #F4C430; margin-bottom: 15px; text-transform: uppercase; }
.bento-icon-bg { position: absolute; right: -20px; bottom: -20px; font-size: 160px; color: rgba(244, 196, 48, 0.05); transform: rotate(-15deg); }

.bento-item-group { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.bento-mini-card { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 24px; padding: 25px; transition: all 0.4s ease; }
.bento-mini-card i { font-size: 26px; color: #F4C430; margin-bottom: 15px; display: block; }
.bento-mini-card h4 { font-size: 18px; color: #fff; margin-bottom: 5px; }
.bento-mini-card span { font-size: 13px; color: rgba(255,255,255,0.6); }
.bento-mini-card:hover { background: rgba(255,255,255,0.12); transform: translateY(-5px); border-color: #F4C430; }

.tech-vm-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 60px; }
.tech-vm-card { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); padding: 40px; border-radius: 24px; display: flex; gap: 25px; align-items: center; transition: 0.3s; }
.vm-icon { min-width: 65px; height: 65px; background: #F4C430; color: #001f3f; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 26px; }
.tech-vm-card h3 { font-size: 24px; color: #F4C430; margin-bottom: 8px; }

.sophisticated-gv-wrapper { background: #fff; padding: 60px; border-radius: 40px; display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 60px; margin-bottom: 80px; color: #333; }
.gv-column h3 { font-size: 28px; color: #001f3f; margin-bottom: 35px; text-transform: uppercase; border-bottom: 3px solid #F4C430; display: inline-block; }
.modern-gv-list .mgv-item { display: flex; align-items: flex-start; gap: 20px; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #f0f0f0; }
.mgv-item span { font-weight: 800; color: #F4C430; font-size: 18px; line-height: 1; }
.mgv-item p { font-size: 16px; color: #555; }

.values-pill-cloud { display: flex; flex-wrap: wrap; gap: 15px; }
.v-pill-card { background: #f8f9fa; padding: 25px; border-radius: 20px; border-left: 4px solid #F4C430; transition: 0.3s; width: 100%; }
.v-pill-card b { color: #001f3f; text-transform: uppercase; font-size: 14px; display: block; margin-bottom: 5px; }
.v-pill-card p { font-size: 14px; color: #666; margin: 0; }
.v-pill-card:hover { transform: translateX(10px); background: #fff; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }

/* --- TRUSTED BRANDS --- */
.brands-container-white { background: #fff; padding: 80px 50px; border-radius: 30px; text-align: center; box-shadow: 0 15px 50px rgba(0,0,0,0.06); }
.brands-container-white h4 { color: #888; font-size: 12px; text-transform: uppercase; letter-spacing: 5px; margin-bottom: 50px; }
.brands-grid-corporate { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 40px; }
.brand-item { width: 110px; height: 50px; object-fit: contain; transition: 0.3s; }
.brand-item:hover { transform: scale(1.15); }

/* --- CONTACT SECTION --- */
.contact-section { padding: 120px 0; background: #fff; }
.contact-container-modern { max-width: 1100px; margin: auto; padding: 0 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center; }
.contact-info-side h2 { font-size: 48px; font-weight: 800; color: #001f3f; margin-bottom: 25px; line-height: 1.1; }
.modern-contact-card { display: flex; align-items: center; gap: 25px; padding: 30px; border-radius: 20px; background: #f8f9fa; text-decoration: none; color: inherit; transition: 0.4s; border: 1px solid transparent; margin-bottom: 20px; }
.modern-contact-card:hover { background: #fff; border-color: #F4C430; transform: translateX(10px); box-shadow: 0 20px 40px rgba(0,0,0,0.05); }
.icon-box { width: 60px; height: 60px; background: #001f3f; color: #F4C430; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 24px; }

/* --- MODAL --- */
.modal { display: none; position: fixed; z-index: 9999; inset: 0; background: rgba(0,0,0,0.85); backdrop-filter: blur(8px); align-items: center; justify-content: center; padding: 20px; }
.modal-content { background: white; width: 100%; max-width: 700px; border-radius: 24px; padding: 40px; position: relative; display: flex; gap: 40px; }
.modal-left img { width: 100%; max-height: 350px; object-fit: contain; }
.close-modal { position: absolute; top: 20px; right: 25px; font-size: 35px; cursor: pointer; color: #001f3f; }

@media(max-width: 992px) {
    .contact-container-modern, .core-bento-grid, .tech-vm-grid, .sophisticated-gv-wrapper { grid-template-columns: 1fr; }
    .display-title { font-size: 36px; }
}
</style>

<section class="hero">
    <div class="hero-slider">
        <div class="slide active" style="background-image:url('assets/img/frontpageslider.png');"></div>

    </div>
    <div class="container">
        <h1>Welcome to Zhuren TechSolutions</h1>
        <h2>One-Stop PC Hardware and Tech Solutions</h2>
        <p>Computer Sales • Repair • Networking • Technical Support</p>
        <div class="hero-buttons">
            <a href="#services" class="btn btn-primary">Our Services</a>
            <a href="#offers" class="btn btn-outline">Check Our Products</a>
        </div>
    </div>
</section>



<section class="repair-services" id="services">
    <div class="container">
        <h2>Our Expert Services</h2>
        <div class="service-grid">
            <div class="service-card">
                <img src="assets/img/laptop repair.jpg" alt="Laptop Repair">
                <h3>Laptop Repair</h3>
                <p>From screen replacements to software troubleshooting, we fix all laptop issues.</p>
            </div>
            <div class="service-card">
                <img src="assets/img/printer repair.jpg" alt="Printer Repair">
                <h3>Printer Repair</h3>
                <p>Expert maintenance and repair for all major printer brands and models.</p>
            </div>
            <div class="service-card">
                <img src="assets/img/networking.jpg" alt="Networking">
                <h3>Networking</h3>
                <p>Professional router setup, Wi-Fi optimization, and network troubleshooting.</p>
            </div>
        </div>
        <a href="job_order_form.php" class="job-order-btn"><i class="fa-solid fa-file-signature"></i> Fill Up Job Order</a>
    </div>
</section>

<section class="about-section" id="about">
    <div class="about-container">
        <div class="hero-intro-minimal">
            <span class="eyebrow">Who We Are</span>
            <h2 class="display-title">About Zhuren TechSolutions</h2>
            <div class="accent-line"></div>
            <p class="lead-text">Zhuren TechSolutions is a retail business specializing in technology products such as laptops, desktops, computer peripherals, networking equipment, server equipment, ip phones, UPS units, printers (inkjet, laser and thermal), cctv camera, biometric devices, scanners and accessories.
The company also provides reliable services such as repair and maintenance, installation services and networking. Zhuren TechSolutions serves a diverse clientele - from individual consumers to institutions such as schools, universities, government agencies, offices, hospitals, and hotels - across the Bicol Region.</p>
        </div>

        <div class="core-bento-grid">
            <div class="bento-main">
                <div>
                    <h3>Our Core Business</h3>
                    <p>Delivering enterprise-grade solutions for individual and corporate needs.</p>
                </div>
                <div class="bento-icon-bg"><i class="fa-solid fa-microchip"></i></div>
            </div>
            <div class="bento-item-group">
                <div class="bento-mini-card"><i class="fa-solid fa-laptop"></i><h4>Computing</h4><span>Laptops & Desktops</span></div>
                <div class="bento-mini-card"><i class="fa-solid fa-network-wired"></i><h4>Infrastructure</h4><span>Networking Equipment</span></div>
                <div class="bento-mini-card"><i class="fa-solid fa-server"></i><h4>Enterprise</h4><span>Server Equipment</span></div>
                <div class="bento-mini-card"><i class="fa-solid fa-shield-halved"></i><h4>Security</h4><span>CCTV & Biometrics</span></div>
            </div>
        </div>

        <div class="tech-vm-grid">
            <div class="tech-vm-card">
                <div class="vm-icon"><i class="fa-solid fa-eye"></i></div>
                <div><h3>Vision</h3><p>To be the most trusted and leading provider of technology solutions in the Bicol Region, Known for uncompromising quality, innovation, and exceptional services.</p></div>
            </div>
            <div class="tech-vm-card">
                <div class="vm-icon"><i class="fa-solid fa-bullseye"></i></div>
                <div><h3>Mission</h3><p>To empower individuals and institutions through reliable, high-quality computer products,professsional technical services, and tailored IT solutions- always delivered with excellence, integrity, and customer care0.</p></div>
            </div>
        </div>

        <div class="sophisticated-gv-wrapper">
            <div class="gv-column">
                <h3>Our Goals</h3>
                <div class="modern-gv-list">
                    <div class="mgv-item"><span>1</span><p>To deliver top-notch computer hardware and networking services that meet the growing needs of our customers.</p></div>
                    <div class="mgv-item"><span>2</span><p>To continuously upgrade our technical capabilities and product offerings in line with evolving technology trends.</p></div>
                    <div class="mgv-item"><span>3</span><p>To build strong, long term relationships with our clients through consistent, dependable after-sales support. </p></div>
                    <div class="mgv-item"><span>4</span><p>To expand our partnerships with educational instutions, government agencies, and private organizations across the region.</p></div>
                    <div class="mgv-item"><span>5</span><p>To create a growth-driven, value-oriented culture that inspires excellence among our employees and stakeholders.</p></div>
                </div>
            </div>
            <div class="gv-column">
                <h3>Our Values</h3>
                <div class="values-pill-cloud">
                    <div class="v-pill-card"><b>Excellence</b><p>We pursue excellence in everything we do in our products, services, and customer interactions. "The best" is not just a goal; its our standard.</p></div>
                    <div class="v-pill-card"><b>Integrity</b><p>We conduct our business with honesty, accountability. We believe in doing what is right - always.</p></div>
                    <div class="v-pill-card"><b>Innovation</b><p>We Embrace new technologies, trends, and ideas to provide forward-thinking solutions that meet the changing needs of our clients.</p></div>
                    <div class="v-pill-card"><b>Customer Commitment</b><p>We put our customers first by providing personalized service, understanding their needs,and exceeding expectations.</p></div>
                    <div class="v-pill-card"><b>Team work</b><p>We work together as one team- sharing knowledge, supporting each other and growing together toward our common goals.</p></div>
                    <div class="v-pill-card"><b>Continuos Improvement</b><p>We are committed to learning, adapting, and growing. We invest in our people and processes  to remain relevant and competitive.</p></div>
                </div>
            </div>
        </div>

        <div class="brands-container-white">
            <h4>Our Trusted Technology Brands</h4>
            <div class="brands-grid-corporate">
                <?php $logos = ['intel.jpg', 'amd.jpg', 'hp.png', 'brother.png', 'asus.png', 'acer.jpg', 'tplink.jpg', 'dlink.png', 'hikvision.png', 'canon.png', 'lenovo.png', 'msi.png', 'pantum.png', 'viewsonic.png', 'reyee.png', 'fingeertech.png', 'hardrack.png', 'autocount.png'];
                foreach ($logos as $l) echo "<a href='#' class='brand-link'><img src='assets/brands/$l' alt='Brand' class='brand-item'></a>"; ?>
            </div>
        </div>
    </div>
</section>

<section class="contact-section" id="contact">
    <div class="contact-container-modern">
        <div class="contact-info-side">
            <h4>Connect with us</h4>
            <h2>Let’s solve your tech challenges.</h2>
            <p>Whether you're looking for enterprise hardware or a quick laptop repair, our team in Legazpi is ready to help.</p>
            <div style="background:#fdf9e9; padding:25px; border-left:5px solid #F4C430;">
                <small style="font-weight:900; color:#001f3f;">OPERATING HOURS</small>
                <p style="margin-top:5px;">Monday — Saturday<br>8:30 AM - 5:30 PM</p>
            </div>
        </div>
        <div>
            <a href="#" class="modern-contact-card">
                <div class="icon-box"><i class="fa-solid fa-location-dot"></i></div>
                <div><h3>Find Us</h3><p>Velasco St. Brgy 18 Cabagñan West Legazpi City</p></div>
            </a>
            <a href="tel:09177753297" class="modern-contact-card">
                <div class="icon-box"><i class="fa-solid fa-phone"></i></div>
                <div><h3>Call Support</h3><p>0917-775-3297</p></div>
            </a>
            <a href="mailto:zhurentechsolution@gmail.com" class="modern-contact-card">
                <div class="icon-box"><i class="fa-solid fa-envelope"></i></div>
                <div><h3>Email Inquiry</h3><p>zhurentechsolution@gmail.com</p></div>
            </a>
        </div>
    </div>
</section>

<div id="quickViewModal" class="modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <div class="modal-left"><img id="modalImg" src=""></div>
        <div class="modal-right">
            <h2 id="modalName" style="color:#001f3f;"></h2>
            <h3 id="modalPrice" style="color:#F4C430; margin: 15px 0;"></h3>
            <p id="modalDesc" style="color:#555;"></p>
        </div>
    </div>
</div>

<script>
// Hero Transitions
let s = document.querySelectorAll('.slide'), i = 0;
setInterval(() => { s[i].classList.remove('active'); i = (i + 1) % s.length; s[i].classList.add('active'); }, 4000);

// Modal Logic
const m = document.getElementById("quickViewModal"), c = document.querySelector(".close-modal");
document.addEventListener('click', (e) => {
    let t = e.target.closest('.quick-view-trigger');
    if (t) {
        document.getElementById("modalName").innerText = t.getAttribute("data-name");
        document.getElementById("modalPrice").innerText = t.getAttribute("data-price");
        document.getElementById("modalImg").src = t.getAttribute("data-img");
        document.getElementById("modalDesc").innerText = t.getAttribute("data-desc");
        m.style.display = "flex";
    }
});
c.onclick = () => m.style.display = "none";
window.onclick = (e) => { if(e.target == m) m.style.display = "none"; }
</script>

<?php include 'includes/footer.php'; ?>