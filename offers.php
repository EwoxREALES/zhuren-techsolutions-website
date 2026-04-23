<?php 
session_start();
include 'includes/header.php'; 
?>

<style>
/* --- PRODUCT PAGE SPECIFIC STYLES --- */
.products-hero {
    background: #f8fafc;
    padding: 80px 0;
    text-align: center;
    border-bottom: 1px solid #e2e8f0;
}

.product-container {
    max-width: 1200px;
    margin: 60px auto;
    padding: 0 20px;
}

/* Category Filter Bar */
.filter-bar {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-bottom: 50px;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 10px 25px;
    border-radius: 30px;
    border: 1px solid #cbd5e1;
    background: #fff;
    color: #64748b;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.filter-btn.active, .filter-btn:hover {
    background: #001f3f;
    color: #F4C430;
    border-color: #001f3f;
}

/* Product Grid */
.product-showcase {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 40px;
}

.product-entry {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    transition: 0.4s;
    border: 1px solid #f1f5f9;
    display: flex;
    flex-direction: column;
}

.product-entry:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 60px rgba(0,0,0,0.05);
}

.product-visual {
    background: #fdfdfd;
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px;
    position: relative;
}

.product-visual img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.product-details {
    padding: 30px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.product-brand {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: #94a3b8;
    margin-bottom: 10px;
}

.product-name {
    font-size: 22px;
    color: #001f3f;
    font-weight: 800;
    margin-bottom: 15px;
    line-height: 1.2;
}

.product-description {
    font-size: 15px;
    color: #64748b;
    margin-bottom: 20px;
    line-height: 1.6;
}

.tech-specs {
    margin-top: auto;
    padding-top: 20px;
    border-top: 1px solid #f1f5f9;
}

.spec-item {
    display: flex;
    justify-content: space-between;
    font-size: 13px;
    margin-bottom: 5px;
}

.spec-label { color: #94a3b8; }
.spec-value { color: #1e293b; font-weight: 600; }

/* NEW: View Button Styles */
.view-btn {
    margin-top: 20px;
    width: 100%;
    padding: 12px;
    background: #001f3f;
    color: #F4C430;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
    text-align: center;
}

.view-btn:hover {
    background: #003366;
    transform: scale(1.02);
}

.inquiry-btn {
    margin-top: 10px;
    width: 100%;
    padding: 15px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    color: #001f3f;
    font-weight: 700;
    text-align: center;
    text-decoration: none;
    transition: 0.3s;
}

.inquiry-btn:hover {
    background: #F4C430;
    border-color: #F4C430;
}

/* Modal Styles */
.modal { display: none; position: fixed; z-index: 9999; inset: 0; background: rgba(0,0,0,0.85); backdrop-filter: blur(8px); align-items: center; justify-content: center; padding: 20px; }
.modal-content { background: white; width: 100%; max-width: 800px; border-radius: 24px; padding: 40px; position: relative; display: flex; gap: 40px; }
.modal-left { flex: 1; }
.modal-left img { width: 100%; max-height: 400px; object-fit: contain; }
.modal-right { flex: 1; }
.close-modal { position: absolute; top: 20px; right: 25px; font-size: 35px; cursor: pointer; color: #001f3f; }

@media (max-width: 768px) {
    .modal-content { flex-direction: column; padding: 20px; }
}
</style>

<section class="products-hero">
    <div class="container">
        <span class="eyebrow">Solutions Portfolio</span>
        <h1 class="display-title" style="color: #001f3f;">Premium Hardware & Tech</h1>
        <p style="max-width: 600px; margin: 0 auto; color: #64748b;">Explore our curated selection of enterprise-grade hardware and professional computing solutions for businesses and individuals.</p>
    </div>
</section>

<div class="product-container">
    <div class="filter-bar">
        <button class="filter-btn active">All Products</button>
        <button class="filter-btn">Computing</button>
        <button class="filter-btn">Networking</button>
        <button class="filter-btn">Security</button>
        <button class="filter-btn">Peripherals</button>
    </div>

    <div class="product-showcase">
        
        <div class="product-entry">
            <div class="product-visual">
                <img src="assets/img/wallmount.png" alt="Wall Mount Cabinet">
            </div> 
            <div class="product-details">
                <span class="product-brand">Hardrack</span>
                <h2 class="product-name">HR-WM 6606 – 6U Wall Mount Data Cabinet</h2>
                <p class="product-description">Ultralight, durable, and designed for professional performance with enterprise-grade security.</p>
                
                <div class="tech-specs">
                    <div class="spec-item"><span class="spec-label">Capacity</span><span class="spec-value">6U</span></div>
                    <div class="spec-item"><span class="spec-label">Type</span><span class="spec-value">Wall Mount</span></div>
                </div>

                <button class="view-btn" 
                    data-name="HR-WM 6606 – 6U Wall Mount Data Cabinet" 
                    data-img="assets/img/wallmount.png" 
                    data-desc="The HardRack wall-mounted cabinet is a fully enclosed unit designed to house critical server, storage, and networking equipment.">
                    View Details
                </button>
                <a href="contact.php?inquiry=Hardrack-6U" class="inquiry-btn">Request Quote</a>
            </div>
        </div>

        <div class="product-entry">
            <div class="product-visual">
                <img src="assets/img/led display.png" alt="Enterprise Router">
            </div>
            <div class="product-details">
                <span class="product-brand">Indoor Led Wall</span>
                <h2 class="product-name">ER7206 VPN Router</h2>
                <p class="product-description">Professional Gigabit Multi-WAN VPN Router integrated into the Omada SDN system.</p>
                
                <div class="tech-specs">
                    <div class="spec-item"><span class="spec-label">Ports</span><span class="spec-value">1 SFP + 5 RJ45</span></div>
                    <div class="spec-item"><span class="spec-label">VPN</span><span class="spec-value">IPsec / PPTP / L2TP</span></div>
                </div>

                <button class="view-btn" 
                    data-name="ER7206 VPN Router" 
                    data-img="assets/img/led display.png" 
                    data-desc="ER7206 is a professional gigabit multi-WAN VPN router. It supports central management via Omada SDN and features robust security protocols.">
                    View Details
                </button>
                <a href="contact.php?inquiry=ER7206-Router" class="inquiry-btn">Request Quote</a>
            </div>
        </div>

        <div class="product-entry">
            <div class="product-visual">
                <img src="assets/img/bay 2 post.png" alt="Open Bay Rack">
            </div>
            <div class="product-details">
                <span class="product-brand">HardRack</span>
                <h2 class="product-name">HR-OBR42 2-Post Open Bay Rack</h2>
                <p class="product-description">An excellent solution for smaller format rack-mounting needs, ideally suited for patch panels and small switches.</p>
                
                <div class="tech-specs">
                    <div class="spec-item"><span class="spec-label">Width</span><span class="spec-value">600mm</span></div>
                    <div class="spec-item"><span class="spec-label">Size</span><span class="spec-value">42U</span></div>
                </div>

                <button class="view-btn" 
                    data-name="HR-OBR42 2-Post Open Bay Rack" 
                    data-img="assets/img/bay 2 post.png" 
                    data-desc="Ideally suited for patch panels, small switches, and utility shelves in high-density environments.">
                    View Details
                </button>
                <a href="contact.php?inquiry=HardRack-42U" class="inquiry-btn">Request Quote</a>
            </div>
        </div>

    </div>
</div>

<div id="productModal" class="modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <div class="modal-left"><img id="modalImg" src=""></div>
        <div class="modal-right">
            <h2 id="modalName" style="color:#001f3f;"></h2>
            <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">
            <p id="modalDesc" style="color:#555; line-height: 1.8;"></p>
        </div>
    </div>
</div>

<script>
// Modal Logic
const modal = document.getElementById("productModal");
const closeBtn = document.querySelector(".close-modal");

document.querySelectorAll('.view-btn').forEach(button => {
    button.addEventListener('click', () => {
        const name = button.getAttribute("data-name");
        const img = button.getAttribute("data-img");
        const desc = button.getAttribute("data-desc");

        document.getElementById("modalName").innerText = name;
        document.getElementById("modalImg").src = img;
        document.getElementById("modalDesc").innerText = desc;
        
        modal.style.display = "flex";
    });
});

closeBtn.onclick = () => modal.style.display = "none";
window.onclick = (e) => { if(e.target == modal) modal.style.display = "none"; }
</script>

<?php include 'includes/footer.php'; ?>