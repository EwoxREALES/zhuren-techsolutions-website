<!-- ===== ABOUT US SECTION ===== -->
<section class="about-section" id="about">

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

    <div class="about-bg-shape"></div>

</section>


<!-- ===== CONTACT SECTION ===== -->
<section class="contact-section" id="contact">

    <div class="contact-header">
        <h1>Get in Touch</h1>
        <p>We’d love to hear from you! Reach out to us through the information below.</p>
    </div>

    <div class="contact-cards">

        <div class="card">
            <div class="icon">
                <i class="fa-solid fa-envelope"></i>
            </div>
            <h3>EMAIL / FACEBOOK</h3>
            <p>zhurentechsolution@gmail.com<br>@zhurentechsolution</p>
        </div>

        <div class="card">
            <div class="icon">
                <i class="fa-solid fa-phone"></i>
            </div>
            <h3>PHONE</h3>
            <p>0917-775-3297</p>
        </div>

        <div class="card">
            <div class="icon">
                <i class="fa-solid fa-location-dot"></i>
            </div>
            <h3>OUR OFFICE</h3>
            <p>
                Velasco St. Vel-Amor<br>
                Brgy 18 Cabagñan West<br>
                Legazpi City
            </p>
        </div>

    </div>

    <div class="contact-bg-shape"></div>

</section>


<!-- ===== POLICY SECTION ===== -->
<section class="policy-section" id="policy">

    <div class="policy-header">
        <h1>Service Policy</h1>
        <p>Please review our service terms to ensure a smooth and transparent transaction.</p>
    </div>

    <div class="policy-box">

        <h2>Pre-Service Policy</h2>

        <h3>File Corruption Disclaimer</h3>
        <ul>
            <li>Zhuren Tech Solutions is not liable for data loss.</li>
            <li>Please back up your files.</li>
        </ul>

        <h3>Initial Service Deposit</h3>
        <ul>
            <li>₱250 deposit required.</li>
            <li>Non-refundable.</li>
        </ul>

        <h2>Post-Service Policy</h2>

        <ul>
            <li>Present claiming stub.</li>
            <li>₱50/day storage fee after 3 days.</li>
        </ul>

    </div>

    <div class="policy-bg-shape"></div>

</section>


<!-- ===== ABOUT CSS ===== -->
<style>

.about-section,
.contact-section,
.policy-section{
    background:#001f3f;
    color:#fff;
    padding:100px 20px;
    position:relative;
}

.about-header,
.contact-header,
.policy-header{
    text-align:center;
}

.about-header h1,
.contact-header h1,
.policy-header h1{
    font-size:48px;
    margin-bottom:15px;
    background:linear-gradient(90deg,#ff6b6b,#feca57);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.about-header p,
.contact-header p,
.policy-header p{
    margin-bottom:50px;
}

.about-cards,
.contact-cards{
    display:flex;
    gap:30px;
    justify-content:center;
    flex-wrap:wrap;
}

.card{
    background:#fff;
    color:#222;
    padding:30px;
    width:300px;
    border-radius:20px;
    text-align:center;
    transition:.3s;
}

.card:hover{
    transform:translateY(-10px);
}

.icon{
    width:70px;
    height:70px;
    background:linear-gradient(135deg,#ff6b6b,#feca57);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 20px;
    font-size:28px;
    color:#fff;
}

.policy-box{
    background:rgba(2,41,80,.95);
    padding:40px;
    border-radius:25px;
    max-width:1000px;
    margin:auto;
}

.policy-box h2{
    color:#ffee02;
    margin:30px 0 15px;
}

.policy-box ul{
    padding-left:25px;
}

.policy-box li{
    margin-bottom:8px;
}

</style>
