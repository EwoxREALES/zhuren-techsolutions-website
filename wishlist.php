<?php
session_start();
include 'includes/header.php';

/* ================= INITIALIZE WISHLIST ================= */
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

/* ================= CLEAR ALL WISHLIST ================= */
if (isset($_POST['clear_all'])) {
    $_SESSION['wishlist'] = [];
    header("Location: wishlist.php"); // Refresh to show empty state
    exit();
}

/* ================= REMOVE SINGLE ITEM ================= */
if (isset($_POST['remove_wishlist'])) {
    $name = $_POST['product_name'];
    if (isset($_SESSION['wishlist'][$name])) {
        unset($_SESSION['wishlist'][$name]);
    }
}

/* ================= CART COUNT ================= */
$cartCount = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += $item['qty'];
    }
}
?>

<div class="wishlist-wrapper">
    <section class="container">
        
        <div class="wishlist-header">
            <div class="header-text">
                <h2>My Wishlist</h2>
                <p>You have <strong><?= count($_SESSION['wishlist']) ?></strong> items saved.</p>
            </div>
            
            <div class="nav-btns">
                <?php if (!empty($_SESSION['wishlist'])): ?>
                <form method="POST" style="margin:0;">
                    <button type="submit" name="clear_all" class="btn-clear" onclick="return confirm('Are you sure you want to clear your entire wishlist?')">
                        <i class="fa-solid fa-trash-sweep"></i> Clear All
                    </button>
                </form>
                <?php endif; ?>

                <a href="products.php" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Shop
                </a>
                <a href="cart.php" class="btn-cart">
                    <i class="fa-solid fa-cart-shopping"></i> Cart (<?= $cartCount ?>)
                </a>
            </div>
        </div>

        <?php if (empty($_SESSION['wishlist'])): ?>
            <div class="empty-wishlist">
                <i class="fa-solid fa-heart-circle-xmark"></i>
                <h3>Your wishlist is empty</h3>
                <p>Looks like you haven't saved anything yet. Explore our products and find something you love!</p>
                <a href="products.php" class="shop-now-btn">Start Shopping</a>
            </div>
        <?php else: ?>

            <div class="wishlist-grid">
                <?php foreach ($_SESSION['wishlist'] as $item): ?>
                    <div class="wishlist-card">
                        <div class="img-container">
                            <img src="<?= $item['image']; ?>" alt="<?= $item['name']; ?>">
                        </div>

                        <div class="details">
                            <span class="category-label">Favorite Item</span>
                            <h3 class="product-title"><?= $item['name']; ?></h3>
                            <div class="price-tag">₱<?= number_format($item['price']); ?></div>

                            <div class="action-forms">
                                <form method="POST" action="cart.php">
                                    <input type="hidden" name="product_name" value="<?= $item['name']; ?>">
                                    <input type="hidden" name="price" value="<?= $item['price']; ?>">
                                    <input type="hidden" name="image" value="<?= $item['image']; ?>">
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" name="add_to_cart" class="add-cart-btn">
                                        Add to Cart
                                    </button>
                                </form>

                                <form method="POST">
                                    <input type="hidden" name="product_name" value="<?= $item['name']; ?>">
                                    <button type="submit" name="remove_wishlist" class="remove-btn" title="Remove Item">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
        <?php endif; ?>

    </section>
</div>

<style>
/* WRAPPER & BACKGROUND */
.wishlist-wrapper {
    background: #001f3f; 
    min-height: 100vh;
    padding: 60px 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* HEADER SECTION */
.wishlist-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    background: rgba(255, 255, 255, 0.05);
    padding: 25px;
    border-radius: 15px;
    border: 1px solid rgba(255,255,255,0.1);
}

.wishlist-header h2 {
    color: #f08343; 
    font-size: 32px;
}

.wishlist-header p {
    color: #ccc;
    font-size: 14px;
}

/* NAVIGATION BUTTONS */
.nav-btns {
    display: flex;
    gap: 12px;
}

.btn-back, .btn-cart, .btn-clear {
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: bold;
    font-size: 13px;
    transition: 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
    border: none;
    cursor: pointer;
}

.btn-clear { background: #ff4d4d; color: white; }
.btn-clear:hover { background: #cc0000; }

.btn-back { background: #F4C430; color: #001f3f; }
.btn-back:hover { background: #d9ae2b; }

.btn-cart { background: #2c7be5; color: white; }
.btn-cart:hover { background: #1a62c6; }

/* PRODUCT GRID */
.wishlist-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 20px;
}

/* CARD DESIGN */
.wishlist-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    transition: 0.3s;
    display: flex;
    flex-direction: column;
    border: 1px solid #eee;
}

.wishlist-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.4);
}

.img-container {
    height: 160px;
    background: #fdfdfd;
    padding: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.img-container img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.details {
    padding: 18px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.category-label {
    font-size: 11px;
    color: #f08343;
    text-transform: uppercase;
    font-weight: bold;
}

.product-title {
    font-size: 16px;
    color: #001f3f;
    margin: 5px 0 10px;
    font-weight: 700;
}

.price-tag {
    font-size: 20px;
    color: #2c7be5;
    font-weight: 800;
    margin-bottom: 15px;
}

/* ACTION FORMS */
.action-forms {
    display: flex;
    gap: 8px;
    margin-top: auto;
}

.add-cart-btn {
    flex-grow: 1;
    background: #001f3f;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.add-cart-btn:hover { background: #F4C430; color: #001f3f; }

.remove-btn {
    background: #f4f6f9;
    border: none;
    color: #888;
    padding: 10px 12px;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

.remove-btn:hover { background: #ffeded; color: #ff4d4d; }

/* EMPTY STATE */
.empty-wishlist {
    text-align: center;
    padding: 100px 20px;
    background: rgba(255,255,255,0.02);
    border: 2px dashed rgba(255,255,255,0.1);
    border-radius: 20px;
}

.empty-wishlist i { font-size: 70px; color: #f08343; margin-bottom: 20px; opacity: 0.5; }
.empty-wishlist h3 { color: white; margin-bottom: 10px; }
.empty-wishlist p { color: #888; margin-bottom: 30px; }

.shop-now-btn {
    display: inline-block;
    padding: 12px 30px;
    background: #F4C430;
    color: #001f3f;
    text-decoration: none;
    border-radius: 30px;
    font-weight: bold;
    transition: 0.3s;
}

.shop-now-btn:hover { transform: scale(1.05); }

@media (max-width: 768px) {
    .wishlist-header { flex-direction: column; text-align: center; gap: 15px; }
}
</style>

<?php include 'includes/footer.php'; ?>