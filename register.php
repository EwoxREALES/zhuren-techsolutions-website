<?php
session_start();

/* INIT USERS */
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}

$msg = "";

if (isset($_POST['register'])) {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($name) || empty($email) || empty($password)) {
        $msg = "All fields are required!";
    }

    elseif (isset($_SESSION['users'][$email])) {
        $msg = "Email already registered!";
    }

    else {

        $_SESSION['users'][$email] = [
            'name' => $name,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ];

        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="auth-container">

<h2>Create Account</h2>
<p>Register to continue</p>

<?php if($msg): ?>
<div class="error"><?= $msg ?></div>
<?php endif; ?>

<form method="POST">

    <input type="text" name="name" placeholder="Full Name" required>

    <input type="email" name="email" placeholder="Email Address" required>

    <input type="password" name="password" placeholder="Password" required>

    <button name="register">Register</button>

</form>

<div class="link">
    Already have an account?
    <a href="login.php">Login</a>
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
