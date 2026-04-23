<style>
/* ===== FOOTER (Maintained Original Styles) ===== */
.footer {
    background: linear-gradient(135deg, #0f172a, #020617);
    color: #cbd5e1;
    padding: 60px 20px 20px;
}

.footer-container {
    max-width: 1200px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 40px;
}

.footer-col h3 {
    color: #38bdf8;
    font-size: 20px;
    margin-bottom: 15px;
}

.footer-col h4 {
    color: #fff;
    font-size: 16px;
    margin-bottom: 15px;
}

.footer-col p {
    font-size: 14px;
    line-height: 1.6;
}

.footer-col ul {
    list-style: none;
}

.footer-col ul li {
    margin-bottom: 10px;
}

.footer-col i {
    margin-right: 8px;
    color: #38bdf8;
}

.socials {
    margin-top: 15px;
}

.socials a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: #1e293b;
    border-radius: 50%;
    color: white;
    margin-right: 15px;
    transition: 0.3s;
}

.socials a:hover {
    background: #38bdf8;
    color: #020617;
    transform: translateY(-3px);
}

@media (max-width: 600px) {
    .footer {
        text-align: center;
    }
}
</style>

<footer class="footer">
    <div class="footer-container">

        <div class="footer-col">
            <h3>Zhuren-TechSolutions</h3>
            <p>
                Providing reliable computer peripherals, hardware solutions,
                and professional IT services across the Bicol Region.
            </p>
        </div>

        <div class="footer-col">
            <h4>Our Services</h4>
            <ul>
                <li>Computer Repair</li>
                <li>PC Assembly</li>
                <li>Network Installation</li>
                <li>Hardware Upgrade</li>
                <li>IT Support</li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Contact Us</h4>
            <p><i class="fa-solid fa-location-dot"></i> Velasco St. Vel-Amor Brgy 18 Cabagñan West Legazpi City</p>
            <p><i class="fa-solid fa-phone"></i> +0995 845 93447</p>
            <p><i class="fa-solid fa-envelope"></i> zhurentechsolution@gmail.com</p>

            <div class="socials">
                <a href="https://www.facebook.com/zhurentechsolution" target="_blank" rel="noopener noreferrer">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                
                <a href="mailto:zhurentechsolution@gmail.com">
                    <i class="fa-solid fa-envelope"></i>
                </a>
                
                <a href="#"><i class="fa-solid fa-paper-plane"></i></a>
            </div>
        </div>
    </div>
</footer>