<?php
$pageTitle = 'Customer Dashboard';
include 'header.php';

if($role != 'customer'){
    echo "<p style='color:red;'>Access denied.</p>";
    include 'footer.php';
    exit;
}
?>

<style>
.hero-box{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:25px;margin-top:30px}
.option-card{overflow:hidden;transition:.3s}
.option-card:hover{transform:translateY(-8px)}
.option-card img{width:100%;height:240px;object-fit:cover}
.option-card .content{padding:22px}
.option-card h3{margin-bottom:10px;color:#0f172a}
.option-card a{display:inline-block;margin-top:12px;padding:12px 18px;background:linear-gradient(135deg,#2563eb,#38bdf8);color:white;border-radius:12px;text-decoration:none;font-weight:bold}
.sell-btn{background:linear-gradient(135deg,#16a34a,#4ade80)!important}
.center-intro{background:rgba(255,255,255,.92);padding:20px;border-radius:22px;text-align:center;box-shadow:0 18px 40px rgba(15,23,42,.16)}
.center-intro h2{color:#0f172a;margin-bottom:8px}
.center-intro p{color:#475569;margin:0}
</style>

<div class="center-intro"><h2>Welcome to Your Dashboard</h2><p>Choose what you want to do from the stylish quick actions below.</p></div>

<div class="hero-box">
    <div class="option-card">
        <img src="images/buy-car.jpg" alt="Buy Car">
        <div class="content">
            <h3>Buy a Car</h3>
            <p>Browse all available cars with images, price, and details. Send buy request to admin.</p>
            <a href="cars.php">Browse Cars</a>
        </div>
    </div>

    <div class="option-card">
        <img src="images/sell-car.jpg" alt="Sell Car">
        <div class="content">
            <h3>Sell Your Car</h3>
            <p>Submit your car information and image. Admin will review and list it for sale.</p>
            <a href="sell_car.php" class="sell-btn">Sell My Car</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
