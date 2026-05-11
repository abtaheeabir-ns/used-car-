<?php
session_start();
$conn = new mysqli('localhost','root','','used_car_system');
if ($conn->connect_error) die("DB Error");

$role = $_GET['role'] ?? '';
if(!in_array($role, ['admin', 'customer'])) {
    header("Location: index.php"); exit;
}

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND role=?");
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            if($role == 'customer'){
                $s = $conn->prepare("SELECT Customer_ID FROM Customer WHERE username=?");
                $s->bind_param("s", $username);
                $s->execute();
                $crow = $s->get_result()->fetch_assoc();
                if($crow){
                    $_SESSION['customer_id'] = $crow['Customer_ID'];
                } else {
                    $login_error = "Customer profile not found.";
                    session_destroy();
                    goto show_form;
                }
            }

            header("Location: " . ($role == 'admin' ? 'admin_dashboard.php' : 'customer_dashboard.php'));
            exit;
        }
    }
    $login_error = "Invalid username or password";
}

if(isset($_POST['signup']) && $role == 'customer'){
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM users WHERE username=?");
    $check->bind_param("s", $username);
    $check->execute();
    $exists = $check->get_result();

    if($exists->num_rows > 0){
        $signup_error = "Username already exists.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'customer')");
        $stmt->bind_param("ss", $username, $password);
        $users_ok = $stmt->execute();

        $stmt2 = $conn->prepare("INSERT INTO Customer (Name, Email, Phone, Address, username, password) VALUES (?,?,?,?,?,?)");
        $stmt2->bind_param("ssssss", $name, $email, $phone, $address, $username, $password);
        $customer_ok = $stmt2->execute();

        if($users_ok && $customer_ok){
            $signup_success = "Account created! You can now log in.";
        } else {
            $signup_error = "Signup failed.";
        }
    }
}

show_form:
?>
<!DOCTYPE html>
<html>
<head>
<title><?= ucfirst(htmlspecialchars($role)) ?> Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="assets_style.css">
<style>
body{display:flex;justify-content:center;align-items:center;min-height:100vh;padding:30px}
.login-panel{width:100%;max-width:460px;padding:32px;background:rgba(255,255,255,.94)}
h2{text-align:center;color:#0f172a;margin-bottom:8px}
.subtitle{text-align:center;color:#64748b;margin-bottom:18px}
h3{margin-top:20px;border-top:1px solid #dbeafe;padding-top:15px;color:#0f172a}
.error{text-align:center}
.success{text-align:center}
.back{text-align:center;margin-top:15px}
.back a{color:#2563eb;text-decoration:none;font-weight:700}
.sell-sign{background:linear-gradient(135deg,#16a34a,#22c55e)!important}
.login-btn{background:linear-gradient(135deg,#2563eb,#38bdf8)!important;color:#fff}
</style>
</head>
<body>
<div class="login-panel">
    <h2><?= ucfirst(htmlspecialchars($role)) ?> Portal</h2>
    <p class="subtitle">Secure access to the used car system</p>

    <h3>Login</h3>
    <?php if(isset($login_error)) echo "<p class='error'>".htmlspecialchars($login_error)."</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login" class="login-btn">Login</button>
    </form>

    <?php if($role == 'customer'): ?>
    <h3>Sign Up</h3>
    <?php if(isset($signup_error)) echo "<p class='error'>".htmlspecialchars($signup_error)."</p>"; ?>
    <?php if(isset($signup_success)) echo "<p class='success'>".htmlspecialchars($signup_success)."</p>"; ?>
    <form method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <textarea name="address" placeholder="Address" required></textarea>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="signup" class="sell-sign">Sign Up</button>
    </form>
    <?php endif; ?>

    <div class="back"><a href="index.php">← Back to Home</a></div>
</div>
</body>
</html>
