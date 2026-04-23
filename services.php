<?php include 'includes/header.php'; ?>

<section class="services-hero">
    <div class="container">
        <span class="eyebrow">Expert Technical Support</span>
        <h1>Professional Services</h1>
        <p>Enterprise-grade repair, maintenance, and technical consultation for the Bicol Region's digital infrastructure.</p>
    </div>
</section>

<section class="services-grid-section">
    <div class="container">
        <div class="services-wrapper">
            <div class="service-panel">
                <div class="panel-icon"><i class="fa-solid fa-laptop"></i></div>
                <div class="panel-content">
                    <h3>Computing Hardware</h3>
                    <p>Screen replacement, internal component diagnostics, and performance optimization for laptops and workstations.</p>
                </div>
            </div>

            <div class="service-panel">
                <div class="panel-icon"><i class="fa-solid fa-microchip"></i></div>
                <div class="panel-content">
                    <h3>Motherboard & Logic</h3>
                    <p>Specialized micro-soldering, RAM upgrades, and complex hardware troubleshooting at the component level.</p>
                </div>
            </div>

            <div class="service-panel">
                <div class="panel-icon"><i class="fa-solid fa-print"></i></div>
                <div class="panel-content">
                    <h3>Imaging & Printing</h3>
                    <p>Comprehensive maintenance for industrial and office printers, including ink-system flushes and mechanical repairs.</p>
                </div>
            </div>

            <div class="service-panel">
                <div class="panel-icon"><i class="fa-solid fa-network-wired"></i></div>
                <div class="panel-content">
                    <h3>Network Infrastructure</h3>
                    <p>Structured cabling, router configuration, VPN setup, and enterprise Wi-Fi optimization for offices and schools.</p>
                </div>
            </div>

            <div class="service-panel">
                <div class="panel-icon"><i class="fa-solid fa-car-battery"></i></div>
                <div class="panel-content">
                    <h3>Power Solutions</h3>
                    <p>UPS battery replacement, power supply diagnostics, and charging port restorations for mobile devices.</p>
                </div>
            </div>

            <div class="service-panel">
                <div class="panel-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <div class="panel-content">
                    <h3>Security Systems</h3>
                    <p>Deployment and maintenance of CCTV, Biometrics, and Access Control systems with remote viewing capabilities.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="process-section">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow" style="color: #F4C430;">Methodology</span>
            <h2 style="color: #fff;">Our Repair Workflow</h2>
            <div class="accent-line"></div>
        </div>

        <div class="workflow-container">
            <div class="flow-step">
                <div class="flow-num">01</div>
                <h4>Consultation</h4>
                <p>Initial assessment and booking of your device for technical evaluation.</p>
            </div>
            <div class="flow-step">
                <div class="flow-num">02</div>
                <h4>Diagnosis</h4>
                <p>Comprehensive testing by our engineers to identify the root cause of failure.</p>
            </div>
            <div class="flow-step">
                <div class="flow-num">03</div>
                <h4>Restoration</h4>
                <p>Precision repair using high-quality components and specialized toolkits.</p>
            </div>
            <div class="flow-step">
                <div class="flow-num">04</div>
                <h4>Quality Check</h4>
                <p>Final stress-testing and calibration before the device is released to the client.</p>
            </div>
        </div>

        <div class="cta-wrapper">
            <p>Ready to restore your technology?</p>
            <a href="job_order_form.php" class="job-order-btn">
                <i class="fa-solid fa-file-signature"></i> Initiate Job Order
            </a>
        </div>
    </div>
</section>

<a href="#" class="back-to-top"><i class="fa-solid fa-arrow-up"></i></a>

<style>
/* --- CORPORATE RESET & THEME --- */
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', 'Segoe UI', sans-serif; }
body { background: #f8fafc; color: #1e293b; }

.container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

/* --- HERO HEADER --- */
.services-hero { background: #fff; padding: 100px 0 60px; text-align: center; border-bottom: 1px solid #e2e8f0; }
.eyebrow { color: #F4C430; text-transform: uppercase; letter-spacing: 4px; font-size: 12px; font-weight: 700; display: block; margin-bottom: 15px; }
.services-hero h1 { font-size: 48px; color: #001f3f; font-weight: 800; margin-bottom: 20px; }
.services-hero p { max-width: 700px; margin: 0 auto; color: #64748b; font-size: 18px; }

/* --- SERVICES GRID --- */
.services-grid-section { padding: 80px 0; }
.services-wrapper { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; }

.service-panel { 
    background: #fff; 
    padding: 40px; 
    border-radius: 20px; 
    display: flex; 
    gap: 25px; 
    transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid #f1f5f9;
}
.service-panel:hover { 
    transform: translateY(-10px); 
    box-shadow: 0 20px 40px rgba(0,31,63,0.05);
    border-color: #F4C430;
}
.panel-icon { 
    min-width: 60px; height: 60px; background: #fdf9e9; 
    color: #F4C430; border-radius: 15px; 
    display: flex; align-items: center; justify-content: center; 
    font-size: 24px; 
}
.panel-content h3 { font-size: 20px; color: #001f3f; margin-bottom: 10px; font-weight: 700; }
.panel-content p { font-size: 15px; color: #64748b; line-height: 1.6; }

/* --- PROCESS SECTION --- */
.process-section { background: #001f3f; padding: 100px 0; color: #fff; position: relative; overflow: hidden; }
.section-header { text-align: center; margin-bottom: 60px; }
.accent-line { width: 50px; height: 4px; background: #F4C430; margin: 20px auto; border-radius: 2px; }

.workflow-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; }
.flow-step { position: relative; }
.flow-num { font-size: 40px; font-weight: 900; color: rgba(244, 196, 48, 0.2); margin-bottom: 10px; }
.flow-step h4 { font-size: 18px; color: #F4C430; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 1px; }
.flow-step p { color: rgba(255,255,255,0.7); font-size: 14px; line-height: 1.6; }

/* --- CTA BUTTON --- */
.cta-wrapper { text-align: center; margin-top: 80px; padding-top: 40px; border-top: 1px solid rgba(255,255,255,0.1); }
.cta-wrapper p { margin-bottom: 25px; opacity: 0.8; font-size: 18px; }

.job-order-btn {
    display: inline-block;
    background: #F4C430; 
    color: #001f3f; 
    text-decoration: none;
    padding: 18px 50px;
    font-size: 16px;
    font-weight: 800;
    border-radius: 50px;
    transition: 0.3s;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.job-order-btn:hover { background: #fff; transform: scale(1.05); box-shadow: 0 10px 30px rgba(0,0,0,0.2); }

/* --- BACK TO TOP --- */
.back-to-top {
    position: fixed; bottom: 30px; right: 30px;
    background: #001f3f; color: #F4C430;
    width: 50px; height: 50px; border-radius: 50%;
    display: none; align-items: center; justify-content: center;
    box-shadow: 0 10px 20px rgba(0,0,0,0.2); z-index: 1000; transition: 0.3s;
}
.back-to-top:hover { background: #F4C430; color: #001f3f; }

@media (max-width: 768px) {
    .services-hero h1 { font-size: 32px; }
    .workflow-container { grid-template-columns: 1fr; }
}
</style>

<script>
const backToTop = document.querySelector('.back-to-top');
window.addEventListener('scroll', () => {
    if(window.scrollY > 400){
        backToTop.style.display = 'flex';
    } else {
        backToTop.style.display = 'none';
    }
});
backToTop.addEventListener('click', e => {
    e.preventDefault();
    window.scrollTo({top:0, behavior:'smooth'});
});
</script>

<?php include 'includes/footer.php'; ?>