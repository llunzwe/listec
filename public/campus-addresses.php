<?php
$campuses = [
    [
        "name" => "Main Campus",
        "address" => "25 Grobler Street, Office 47/48, First Floor, Polokwane, 0699",
        "phone" => "+27 15 001 0813",
        "email" => "info@listec.co.za"
    ],
    [
        "name" => "City Campus",
        "address" => "Grobler &, Hans Van Rensburg St, Polokwane, 0700",
        "phone" => "+27 15 001 0813",
        "email" => "info@listec.co.za"
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTEC | Campus Address</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/navbar.css">
    <link rel="stylesheet" href="/assets/css/footer.css">
</head>
<body>

<div class="page-wrapper">
    <?php include_once '../includes/navbar.php'; ?>

    <div class="hero-section">
        <img src="/assets/images/DSC_5292.jpg" alt="Campus" class="hero-image">

        <div class="hero-overlay">
            <div class="hero-content">
                <span class="badge">Our Campuses</span>
                <h1 class="hero-title">Campus Locations & Addresses</h1>
                <p class="hero-description">
                    Explore all our campuses across Johannesburg. Each location is
                    designed to provide a modern learning environment with full student
                    support services.
                </p>
            </div>
        </div>
    </div>

    <section class="content-section">
        <h2 class="section-title">Find Us Here</h2>

        <div class="campus-grid">
            <?php foreach ($campuses as $campus): ?>
                <div class="campus-card">
                    <h3 class="campus-name"><?php echo htmlspecialchars($campus['name']); ?></h3>
                    <p class="campus-address"><?php echo htmlspecialchars($campus['address']); ?></p>

                    <div class="campus-details">
                        <p><span class="label">Phone:</span> <?php echo htmlspecialchars($campus['phone']); ?></p>
                        <p><span class="label">Email:</span> <?php echo htmlspecialchars($campus['email']); ?></p>
                    </div>

                    <button class="btn-directions">Get Directions</button>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <?php include "../includes/chatbot.php"; ?>

    <?php include_once '../includes/footer.php'; ?>
</div>

<script src="/assets/js/app.js"></script>
</body>
</html>