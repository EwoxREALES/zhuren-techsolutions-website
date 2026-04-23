<?php
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

if (!isset($_SESSION['cart'])) { 
    $_SESSION['cart'] = []; 
}

/* --- LOGIC HANDLERS --- */
if (isset($_POST['add_to_cart'])) {
    $name  = trim($_POST['product_name']);
    $price = floatval($_POST['price']);
    $image = trim($_POST['image_path']); 
    $id    = md5($name . $price); 

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty']++;
    } else {
        $_SESSION['cart'][$id] = ['name' => $name, 'price' => $price, 'image' => $image, 'qty' => 1];
    }
    header("Location: cart.php");
    exit();
}

if (isset($_GET['update_qty']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    if (isset($_SESSION['cart'][$id])) {
        if ($_GET['update_qty'] == 'inc') { $_SESSION['cart'][$id]['qty']++; }
        if ($_GET['update_qty'] == 'dec' && $_SESSION['cart'][$id]['qty'] > 1) { $_SESSION['cart'][$id]['qty']--; }
    }
    header("Location: cart.php");
    exit();
}

if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Bag | Zhuren Tech</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root { 
            --navy: #001f3f; 
            --gold: #D4AF37; 
            --light-bg: #f5f5f7;
            --text-dark: #1d1d1f;
            --text-gray: #86868b;
        }

        body { 
            font-family: 'Inter', -apple-system, sans-serif; 
            background-color: #ffffff; 
            color: var(--text-dark); 
            margin: 0;
            -webkit-font-smoothing: antialiased;
        }

        .container { max-width: 1000px; margin: 0 auto; padding: 40px 20px; }

        /* BACK BUTTON */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: var(--navy);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 30px;
            transition: 0.2s;
        }
        .back-link:hover { color: var(--gold); }

        .cart-header { 
            margin-bottom: 50px; 
            border-bottom: 1px solid #e5e5e5; 
            padding-bottom: 20px; 
        }
        .cart-header h1 { font-size: 42px; font-weight: 700; margin: 0; letter-spacing: -1px; }

        .layout { display: grid; grid-template-columns: 1fr 320px; gap: 50px; }

        /* ITEM ROWS */
        .item-row { 
            display: grid; 
            grid-template-columns: 160px 1fr; 
            gap: 30px; 
            padding: 30px 0; 
            border-bottom: 1px solid #eee; 
        }
        
        .img-wrap {
            background: var(--light-bg);
            border-radius: 12px;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .item-image { width: 100%; height: 120px; object-fit: contain; }

        .item-info h2 { font-size: 20px; margin: 0 0 8px 0; color: var(--navy); }
        .item-price { font-size: 17px; color: var(--text-dark); margin-bottom: 15px; display: block; }

        /* CONTROLS */
        .controls { display: flex; align-items: center; gap: 20px; }
        .qty-pill { 
            display: flex; 
            align-items: center; 
            gap: 15px; 
            background: var(--light-bg); 
            padding: 6px 15px; 
            border-radius: 20px; 
        }
        .qty-pill a { color: var(--navy); text-decoration: none; font-size: 12px; }
        .qty-pill span { font-weight: 700; font-size: 14px; min-width: 20px; text-align: center; }
        
        .remove-link { color: #0066cc; font-size: 13px; text-decoration: none; }
        .remove-link:hover { text-decoration: underline; }

        /* SIDEBAR SUMMARY */
        .summary-card { 
            background: var(--light-bg); 
            padding: 30px; 
            border-radius: 20px; 
            position: sticky; 
            top: 20px; 
        }
        .summary-card h3 { margin-top: 0; font-size: 22px; }
        
        .row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 15px; }
        .total-row { 
            margin-top: 20px; 
            padding-top: 20px; 
            border-top: 1px solid #d2d2d7; 
            font-weight: 700; 
            font-size: 20px; 
        }

        .checkout-btn { 
            width: 100%; 
            background: var(--navy); 
            color: #fff; 
            border: none; 
            padding: 16px; 
            border-radius: 12px; 
            font-size: 16px; 
            font-weight: 600; 
            cursor: pointer; 
            margin-top: 25px;
            transition: 0.3s;
        }
        .checkout-btn:hover { background: var(--gold); }

        .empty-bag { text-align: center; padding: 100px 0; }
        
        @media (max-width: 800px) {
            .layout { grid-template-columns: 1fr; }
            .item-row { grid-template-columns: 100px 1fr; }
        }
    </style>
</head>
<body>

<div class="container">
    <a href="products.php" class="back-link">
        <i class="fa-solid fa-chevron-left"></i> Back to Products
    </a>

    <?php if (empty($_SESSION['cart'])): ?>
        <div class="empty-bag">
            <h1>Your bag is empty.</h1>
            <p style="color:var(--text-gray);">Check out our latest arrivals and find something for you.</p>
            <a href="products.php" class="checkout-btn" style="text-decoration:none; display:inline-block; width:auto; padding: 12px 40px;">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="cart-header">
            <h1>Review your bag.</h1>
        </div>

        <div class="layout">
            <div class="cart-items">
                <?php 
                $subtotal = 0;
                foreach ($_SESSION['cart'] as $id => $item): 
                    $subtotal += ($item['price'] * $item['qty']);
                ?>
                <div class="item-row">
                    <div class="img-wrap">
                        <img src="<?= htmlspecialchars($item['image']) ?>" class="item-image" onerror="this.src='assets/img/placeholder.jpg'">
                    </div>
                    <div class="item-info">
                        <h2><?= htmlspecialchars($item['name']) ?></h2>
                        <span class="item-price">₱<?= number_format($item['price'], 2) ?></span>
                        
                        <div class="controls">
                            <div class="qty-pill">
                                <a href="cart.php?id=<?= $id ?>&update_qty=dec"><i class="fa-solid fa-minus"></i></a>
                                <span><?= $item['qty'] ?></span>
                                <a href="cart.php?id=<?= $id ?>&update_qty=inc"><i class="fa-solid fa-plus"></i></a>
                            </div>
                            <a href="cart.php?remove=<?= $id ?>" class="remove-link">Remove</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="summary-section">
                <div class="summary-card">
                    <h3>Summary</h3>
                    <div class="row">
                        <span>Subtotal</span>
                        <span>₱<?= number_format($subtotal, 2) ?></span>
                    </div>
                    <div class="row">
                        <span>Shipping</span>
                        <span style="color: #1e7e34; font-weight:600;">FREE</span>
                    </div>
                    <div class="row total-row">
                        <span>Total</span>
                        <span>₱<?= number_format($subtotal, 2) ?></span>
                    </div>
                    <button class="checkout-btn">Check Out</button>
                    <p style="font-size:11px; color:var(--text-gray); text-align:center; margin-top:15px;">
                        Secure Checkout with Zhuren TechSolutions
                    </p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>