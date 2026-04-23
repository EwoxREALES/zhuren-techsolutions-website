<?php
session_start();

/* INIT USERS */
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}

$msg = "";

if (isset($_POST['login'])) {

    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (!isset($_SESSION['users'][$email])) {
        $msg = "Account not found!";
    }

    else {

        $user = $_SESSION['users'][$email];

        if (password_verify($password, $user['password'])) {

            $_SESSION['user'] = [
                'email' => $email,
                'name'  => $user['name']
            ];

            header("Location: products.php");
            exit();
        }

        else {
            $msg = "Wrong password!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="auth-container">

<h2>Login</h2>
<p>Welcome back</p>

<?php if($msg): ?>
<div class="error"><?= $msg ?></div>
<?php endif; ?>

<form method="POST">

    <input type="email" name="email" placeholder="Email Address" required>

    <input type="password" name="password" placeholder="Password" required>

    <button name="login">Login</button>

</form>

<div class="link">
    Don't have an account?
    <a href="register.php">Register</a>
</div>

</div>


<style>

/* SAME DESIGN */

body{
    margin:0;
    background:#001f3f;
    font-family:Segoe UI,Arial;
}

.auth-container{
    width:350px;
    background:white;
    padding:35px;
    border-radius:12px;
    margin:100px auto;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
}

.auth-container h2{ color:#f08343; }

.auth-container p{ color:#555; margin-bottom:25px; }

.auth-container input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:6px;
}

.auth-container button{
    width:100%;
    background:#F4C430;
    border:none;
    padding:12px;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
}

.auth-container button:hover{
    background:#e3b21f;
}

.error{
    background:#ffdede;
    color:#a00;
    padding:10px;
    margin-bottom:15px;
    border-radius:6px;
}

.link{ margin-top:15px; }

.link a{
    color:#2c7be5;
    font-weight:bold;
    text-decoration:none;
}

</style>

</body>
</html>
