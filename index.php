<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Used Car System</title>
<link rel="stylesheet" href="assets_style.css">
<style>
.overlay{min-height:100vh;display:flex;justify-content:center;align-items:center;padding:24px}
.hero-panel{max-width:1100px;width:100%;padding:36px;background:rgba(15,23,42,.62);backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,.18)}
.box{text-align:center;color:#fff}
.box h1{font-size:52px;margin-bottom:14px;animation:floatSoft 4s ease-in-out infinite}
.box p{font-size:19px;margin:0 auto 34px;max-width:760px;color:#e2e8f0}
.btn-wrap{display:flex;justify-content:center;gap:18px;flex-wrap:wrap}
.btn{display:inline-block;min-width:240px;padding:18px 22px;border-radius:18px;text-decoration:none;color:white;font-size:22px;font-weight:700;transition:.3s;box-shadow:0 14px 30px rgba(0,0,0,.26)}
.admin-btn{background:linear-gradient(135deg,#2563eb,#38bdf8)}
.customer-btn{background:linear-gradient(135deg,#16a34a,#4ade80)}
.btn:hover{transform:translateY(-5px) scale(1.02)}
.features{margin-top:42px;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px}
.feature-card{background:rgba(255,255,255,0.12);padding:22px;border-radius:20px;backdrop-filter:blur(7px);border:1px solid rgba(255,255,255,.12);transition:.25s}
.feature-card:hover{transform:translateY(-6px);background:rgba(255,255,255,0.16)}
.feature-card h3{margin-bottom:10px;color:#fff}
.feature-card p{margin:0;color:#dbeafe;font-size:15px}
</style>
</head>
<body>
<div class="overlay">
    <div class="hero-panel">
        <div class="box">
            <h1>Welcome to Used Car Management System</h1>
            <p>Buy cars, sell cars, manage listings, and track requests in one smart, stylish, and easy-to-use platform.</p>
            <div class="btn-wrap">
                <a href="login.php?role=admin" class="btn admin-btn">Admin Login</a>
                <a href="login.php?role=customer" class="btn customer-btn">Customer Portal</a>
            </div>
            <div class="features">
                <div class="feature-card">
                    <h3>Buy Car</h3>
                    <p>Browse available cars with photos, price, and full details.</p>
                </div>
                <div class="feature-card">
                    <h3>Sell Car</h3>
                    <p>Submit your car with image and details for admin approval.</p>
                </div>
                <div class="feature-card">
                    <h3>Smart Requests</h3>
                    <p>Track purchase and selling requests in a cleaner workflow.</p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
