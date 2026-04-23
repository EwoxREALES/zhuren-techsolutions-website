<?php include 'includes/header.php'; ?>

<section id="instock" class="products">

<!-- BACKGROUND CIRCLES -->
<div class="bg-circle circle-1"></div>
<div class="bg-circle circle-2"></div>
<div class="bg-circle circle-3"></div>
<div class="bg-circle circle-4"></div>


<!-- STATUS BAR -->
<div class="product-top-bar">

    <div class="product-info">

        <a href="preorder.php" class="status-link pre-order">
            <i class="fa-solid fa-box"></i> Pre-Order
        </a>

        <a href="in stock.php" class="status-link availability">
            <i class="fa-solid fa-circle-check"></i> In Stock
        </a>

    </div>

</div>


<h2>In Stock Products</h2>
<p>Available items that are ready for purchase.</p>


<!-- SEARCH -->
<div class="product-search">
    <input type="text" id="searchInput" placeholder="Search products...">
    <button>
        <i class="fa-solid fa-magnifying-glass"></i>
    </button>
</div>


<!-- PRODUCT GRID -->
<div class="product-grid">


<!-- Dell -->
<div class="card">

    <div class="img-box">
        <img src="assets/img/dell2.jpg">
    </div>

    <span class="brand">Dell</span>
    <h3>Inspiron 15</h3>
    <strong>₱107,999</strong>

    <ul>
        <li>Intel Core i7</li>
        <li>16GB RAM</li>
        <li>✔ In Stock</li>
    </ul>

    <button class="buy-btn">Buy Now</button>

</div>


<!-- Lenovo (FEATURED) -->
<div class="card featured">

    <span class="badge">Featured</span>

    <div class="img-box">
        <img src="assets/img/ThinkPad.jpg">
    </div>

    <span class="brand">Lenovo</span>
    <h3>ThinkPad X1 Carbon</h3>
    <strong>₱91,099</strong>

    <ul>
        <li>Intel Core i5</li>
        <li>16GB RAM</li>
        <li>✔ In Stock</li>
    </ul>

    <button class="buy-btn">Buy Now</button>

</div>


<!-- Headset -->
<div class="card">

    <div class="img-box">
        <img src="assets/img/headphone.jpg">
    </div>

    <span class="brand">HyperX</span>
    <h3>Cloud II Headset</h3>
    <strong>₱4,899</strong>

    <ul>
        <li>7.1 Surround</li>
        <li>Memory Foam</li>
        <li>✔ In Stock</li>
    </ul>

    <button class="buy-btn">Buy Now</button>

</div>


<!-- Keyboard -->
<div class="card">

    <div class="img-box">
        <img src="assets/img/KEYBOARD.png">
    </div>

    <span class="brand">Razer</span>
    <h3>Huntsman Keyboard</h3>
    <strong>₱7,299</strong>

    <ul>
        <li>RGB</li>
        <li>Mechanical</li>
        <li>✔ In Stock</li>
    </ul>

    <button class="buy-btn">Buy Now</button>

</div>


<!-- CPU -->
<div class="card">

    <div class="img-box">
        <img src="assets/img/cpu.jfif">
    </div>

    <span class="brand">Cooler Master</span>
    <h3>TD500 Mesh</h3>
    <strong>₱4,999</strong>

    <ul>
        <li>ARGB Fans</li>
        <li>Airflow</li>
        <li>✔ In Stock</li>
    </ul>

    <button class="buy-btn">Buy Now</button>

</div>


</div>
</section>


<!-- ================= STYLES ================= -->

<style>

/* MAIN SECTION */

.products {
    min-height: 100vh;
    width: 100%;
    background: #001f3f; /* NAVY BLUE */
    padding: 100px 30px 60px;
    text-align: center;
    position: relative;
    overflow: hidden;
}


/* TITLE */

.products h2 {
    font-size: 38px;
    color: #fff;
    margin-bottom: 10px;
}

.products p {
    color: #ccc;
    margin-bottom: 40px;
}


/* SEARCH */

.product-search {
    display: flex;
    justify-content: center;
    margin-bottom: 40px;
}

.product-search input {
    width: 260px;
    padding: 10px;
    border: none;
    border-radius: 8px 0 0 8px;
}

.product-search button {
    background: #2bb3be;
    color: #fff;
    border: none;
    padding: 10px 15px;
    border-radius: 0 8px 8px 0;
}


/* GRID */

.product-grid {
    max-width: 1200px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 30px;
}


/* CARD */

.card {
    background: #fff;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    position: relative; /* FIXED */
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-6px);
}


/* IMAGE */

.img-box {
    height: 160px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 15px;
}

.img-box img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}


/* BADGE */

.badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: #ff6b6b;
    color: #fff;
    padding: 5px 10px;
    font-size: 11px;
    border-radius: 20px;
}


/* TEXT */

.brand {
    font-size: 13px;
    color: #2bb3be;
    font-weight: bold;
}

.card h3 {
    margin: 8px 0;
}

.card strong {
    display: block;
    margin: 10px 0;
}


/* LIST */

.card ul {
    list-style: none;
    padding: 0;
    margin-bottom: 15px;
}

.card ul li {
    font-size: 13px;
}


/* BUTTON */

.buy-btn {
    width: 100%;
    padding: 10px;
    background: #2bb3be;
    color: #fff;
    border: none;
    border-radius: 8px;
}

.buy-btn:hover {
    background: #219aa3;
}


/* BACKGROUND CIRCLES */

.bg-circle {
    position: absolute;
    border-radius: 50%;
    opacity: 0.05; /* LIGHTER */
    z-index: 0;
}

.circle-1 {
    width: 500px;
    height: 500px;
    background: #48dbfb;
    top: -150px;
    left: -150px;
}

.circle-2 {
    width: 350px;
    height: 350px;
    background: #ff9ff3;
    top: -100px;
    right: -100px;
}

.circle-3 {
    width: 450px;
    height: 450px;
    background: #feca57;
    bottom: -150px;
    left: -150px;
}

.circle-4 {
    width: 500px;
    height: 500px;
    background: #2c7be5;
    bottom: -180px;
    right: -180px;
}

</style>


<!-- ================= SEARCH ================= -->

<script>

const searchInput = document.getElementById("searchInput");
const cards = document.querySelectorAll(".card");

searchInput.addEventListener("keyup", () => {

    const value = searchInput.value.toLowerCase();

    cards.forEach(card => {

        card.style.display =
            card.textContent.toLowerCase().includes(value)
            ? "block"
            : "none";

    });

});

</script>


<?php include 'includes/footer.php'; ?>
