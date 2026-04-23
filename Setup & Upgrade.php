<?php include 'includes/header.php'; ?>

<style>
/* ===== INSTALLATION GALLERY ===== */
.installation {
    padding: 80px 8%;
    background: #001f3f;
    font-family: 'Segoe UI', Arial, sans-serif;
    text-align: center;
}

.installation h2 {
    font-size: 36px;
    margin-bottom: 15px;
    color: #ffffff;
}

.installation p {
    font-size: 18px;
    margin-bottom: 30px;
    color: #ffffff;
}

/* BACK BUTTON */
.back-btn {
    display: inline-block;
    margin-bottom: 40px;
    padding: 10px 25px;
    background: #0d6efd;
    color: #fff;
    text-decoration: none;
    border-radius: 25px;
    font-weight: bold;
    transition: 0.3s;
}

.back-btn:hover {
    background: #0b5ed7;
    transform: translateY(-2px);
}

/* IMAGE GRID */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
}

/* IMAGE CARD */
.gallery-card {
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.gallery-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}

.gallery-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-card:hover img {
    transform: scale(1.1);
}

/* OPTIONAL IMAGE CAPTION ON HOVER */
.gallery-card span {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    padding: 12px;
    background: rgba(0,0,0,0.5);
    color: #fff;
    font-weight: bold;
    text-align: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.gallery-card:hover span {
    opacity: 1;
}

/* RESPONSIVE */
@media(max-width:600px) {
    .installation h2 {
        font-size: 28px;
    }
    .installation p {
        font-size: 16px;
    }
}
</style>

<section class="installation">
    <h2>Our Installation Services</h2>
    <p>Professional IT installation gallery</p>

    <!-- BACK BUTTON -->
    <a href="services.php" class="back-btn">&larr; Back to Services</a>

    <div class="gallery-grid">
        <div class="gallery-card">
            <img src="assets/img/tech.png" alt="Installation 1">
            <span>Server Setup</span>
        </div>

        <div class="gallery-card">
            <img src="assets/img/installation.jpg" alt="Installation 2">
            <span>Network Cabling</span>
        </div>

        <div class="gallery-card">
            <img src="assets/img/installation1.jpg" alt="Installation 3">
            <span>Computer Setup</span>
        </div>

        <div class="gallery-card">
            <img src="assets/img/installation2.jpg" alt="Installation 4">
            <span>Peripheral Installation</span>
        </div>

        <div class="gallery-card">
            <img src="assets/img/tech1.png" alt="Installation 5">
            <span>Software Configuration</span>
        </div>

        <div class="gallery-card">
            <img src="assets/img/installation6.jpg" alt="Installation 6">
            <span>Network Devices Setup</span>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
    