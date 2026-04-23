<?php
session_start();
include 'includes/header.php';

$products = [
    ["name" => "ThinkPad X1 Carbon", "brand" => "Lenovo", "price" => 91099, "image" => "assets/img/ThinkPad.jpg", "features" => ["Intel Core i5-1335U", "16GB RAM"], "status" => "Pre Order", "eta" => "15-20 Days"],
    ["name" => "Huntsman Keyboard", "brand" => "Razer", "price" => 7299, "image" => "assets/img/KEYBOARD.png", "features" => ["RGB Mechanical", "Opto-Mechanical Switches"], "status" => "Pre Order", "eta" => "10-12 Days"],
    // ... rest of your array remains same
];
?>

<section id="preorder" class="preorder-section">
    <div class="container">
        <div class="section-header">
            <h2><i class="fa-solid fa-clock"></i> Pre-Order Arrivals</h2>
            <p>Be the first to own the latest tech. Secure your units before they arrive in our local warehouse.</p>
        </div>

        <div class="product-grid">
            <?php foreach ($products as $product): if ($product['status'] !== "Pre Order") continue; ?>
                <div class="card">
                    <div class="badge">Pre-Order</div>
                    <div class="img-box">
                        <img src="<?= $product['image']; ?>" alt="<?= $product['name']; ?>">
                    </div>

                    <div class="card-content">
                        <span class="brand"><?= $product['brand']; ?></span>
                        <h3 class="p-name"><?= $product['name']; ?></h3>
                        
                        <div class="features-list">
                            <?php foreach ($product['features'] as $feature): ?>
                                <span><i class="fa-solid fa-check"></i> <?= $feature; ?></span>
                            <?php endforeach; ?>
                        </div>

                        <div class="eta-box">
                            <i class="fa-solid fa-truck-fast"></i> Est. Arrival: <?= $product['eta'] ?? '14 Days'; ?>
                        </div>

                        <div class="card-footer">
                            <div class="price-box">
                                <span class="label">Pre-order Price</span>
                                <strong>₱<?= number_format($product['price']); ?></strong>
                            </div>

                            <form method="POST" action="cart.php">
                                <input type="hidden" name="product_name" value="<?= $product['name']; ?>">
                                <input type="hidden" name="price" value="<?= $product['price']; ?>">
                                <input type="hidden" name="image" value="<?= $product['image']; ?>">
                                <button type="submit" name="add_to_cart" class="buy-btn">
                                    Reserve Now <i class="fa-solid fa-chevron-right"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
/* ===== REFINED STYLING ===== */
.preorder-section {
    padding: 80px 0;
    background: #001f3f;
    min-height: 100vh;
}

.container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

.section-header { text-align: center; margin-bottom: 50px; }
.section-header h2 { color: #f08343; font-size: 38px; margin-bottom: 10px; }
.section-header p { color: #cbd5e0; font-size: 16px; }

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

/* ===== CARD DESIGN ===== */
.card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    flex-direction: column; /* Allows vertical stacking */
    position: relative;
    transition: 0.3s;
    height: 100%; /* Makes all cards equal height */
}

.card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.4); }

/* Badge */
.badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: #f08343;
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
    z-index: 10;
}

.img-box {
    height: 180px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
    border-radius: 10px;
    margin-bottom: 15px;
}
.img-box img { max-width: 100%; max-height: 100%; object-fit: contain; }

.card-content {
    display: flex;
    flex-direction: column;
    flex-grow: 1; /* Pushes footer to bottom */
}

.brand { font-size: 12px; color: #718096; text-transform: uppercase; font-weight: 600; }
.p-name { font-size: 19px; color: #1a202c; margin: 5px 0 10px; min-height: 50px; }

.features-list { margin-bottom: 15px; }
.features-list span { 
    display: block; 
    font-size: 13px; 
    color: #4a5568; 
    margin-bottom: 4px;
}
.features-list i { color: #2ecc71; font-size: 11px; margin-right: 5px; }

.eta-box {
    background: #fff8e6;
    color: #b7791f;
    padding: 8px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 20px;
    border: 1px solid #fbd38d;
}

/* FOOTER (Stays at bottom) */
.card-footer {
    margin-top: auto;
    border-top: 1px solid #edf2f7;
    padding-top: 15px;
}

.price-box .label { font-size: 11px; color: #718096; display: block; }
.price-box strong { color: #2c7be5; font-size: 24px; display: block; margin-bottom: 10px; }

.buy-btn {
    width: 100%;
    background: #F4C430;
    color: #001f3f;
    border: none;
    padding: 12px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.buy-btn:hover { background: #e2b11a; transform: scale(1.02); }

@media (max-width: 768px) { .section-header h2 { font-size: 28px; } }
</style>