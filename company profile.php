<?php 
session_start();
include 'includes/header.php'; 
?>

<style>
/* RESET & GLOBAL (Consistent with your Index) */
*{ margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',Arial,sans-serif; }
body{ background:#f4f6f9; color:#222; line-height:1.6; }

/* PROFILE HERO */
.profile-hero {
    background: linear-gradient(rgba(0,31,63,.85), rgba(0,31,63,.85)), url('assets/img/storee2.jpg');
    background-size: cover;
    background-position: center;
    height: 40vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #fff;
}
.profile-hero h1 { font-size: 48px; color: #F4C430; }

/* CONTENT SECTIONS */
.section-padding { padding: 80px 20px; }
.container { max-width: 1100px; margin: auto; }

.section-title {
    text-align: center;
    font-size: 32px;
    color: #001f3f;
    margin-bottom: 40px;
    position: relative;
}
.section-title::after {
    content: '';
    display: block;
    width: 60px;
    height: 4px;
    background: #F4C430;
    margin: 15px auto;
}

/* MISSION & VISION */
.mv-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 40px;
}
.mv-card {
    background: #fff;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border-top: 5px solid #F4C430;
}
.mv-card i { font-size: 40px; color: #001f3f; margin-bottom: 20px; }
.mv-card h3 { margin-bottom: 15px; color: #001f3f; }

/* CORE VALUES */
.values-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    text-align: center;
}
.value-item {
    padding: 30px;
    background: #001f3f;
    color: #fff;
    border-radius: 12px;
    transition: 0.3s;
}
.value-item:hover { background: #F4C430; color: #001f3f; transform: translateY(-5px); }
.value-item i { font-size: 30px; margin-bottom: 15px; }

/* ABOUT TEXT */
.about-content {
    background: #fff;
    padding: 50px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,.05);
    margin-bottom: 60px;
}
.about-content p { margin-bottom: 20px; font-size: 17px; color: #555; }

</style>

<section class="profile-hero">
    <div class="container">
        <h1>Company Profile</h1>
        <p>Your Trusted Technology Partner in the Bicol Region</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="about-content">
            <h2 class="section-title">Who We Are</h2>
            <p>
                Founded with a passion for innovation, <strong>Zhuren-TechSolutions</strong> has grown into a premier 
                provider of IT services and computer hardware in Legazpi City. We specialize in delivering high-quality 
                peripherals, professional PC assembly, and robust networking solutions tailored for both home and business use.
            </p>
            <p>
                With years of experience in the technical field, our team is dedicated to bridging the gap between complex 
                technology and everyday users, ensuring that everyone in the Bicol Region has access to reliable technical support.
            </p>
        </div>

        <div class="mv-grid">
            <div class="mv-card">
                <i class="fa-solid fa-bullseye"></i>
                <h3>Our Mission</h3>
                <p>To provide exceptional IT solutions and high-quality hardware that empower individuals and businesses to achieve more through technology.</p>
            </div>
            <div class="mv-card">
                <i class="fa-solid fa-eye"></i>
                <h3>Our Vision</h3>
                <p>To be the leading technology hub in the Bicol Region, recognized for excellence in service, integrity, and technical innovation.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-padding" style="background: #eef2f6;">
    <div class="container">
        <h2 class="section-title">Our Core Values</h2>
        <div class="values-grid">
            <div class="value-item">
                <i class="fa-solid fa-shield-halved"></i>
                <h4>Integrity</h4>
                <p>Honest service and fair pricing always.</p>
            </div>
            <div class="value-item">
                <i class="fa-solid fa-microchip"></i>
                <h4>Innovation</h4>
                <p>Staying ahead with the latest tech.</p>
            </div>
            <div class="value-item">
                <i class="fa-solid fa-handshake"></i>
                <h4>Reliability</h4>
                <p>Support you can count on 24/7.</p>
            </div>
            <div class="value-item">
                <div class="value-item-icon">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h4>Customer First</h4>
                <p>Your satisfaction is our priority.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
