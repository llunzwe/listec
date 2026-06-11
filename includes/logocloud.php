<?php
$logos = [
    "assets/images/qcto.png",
    "assets/images/etdp.png",
    "assets/images/edication.png",
    "assets/images/hwseta.png",
    "assets/images/logo-3.png"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Lato", sans-serif;
        }

        .logo-section {
            background: #fff;
            padding: 50px 20px;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
        }

        .heading {
            max-width: 700px;
            margin: 0 auto;
            text-align: center;
        }

        .heading h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #111827;
        }

        .heading p {
            margin-top: 16px;
            color: #374151;
            line-height: 1.7;
        }

        .logos-grid {
            margin-top: 40px;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 32px;
        }

        .logo-item {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 112px;
            background: #fff;
            border-radius: 8px;
            padding: 16px;
            transition: transform 0.3s ease;
        }

        .logo-item:hover {
            transform: translateY(-3px);
        }

        .logo-item img {
            max-height: 80px;
            width: 100%;
            object-fit: contain;
        }

        /* Tablet */
        @media (min-width: 640px) {
            .logos-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        /* Desktop */
        @media (min-width: 1024px) {
            .logos-grid {
                grid-template-columns: repeat(5, 1fr);
            }

            .heading h2 {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>

<section class="logo-section">
    <div class="container">

        <!-- Heading -->
        <div class="heading">
            <h2>Trusted by many</h2>

            <p>
                We maintain partnerships with seven key accrediting bodies,
                demonstrating our commitment to educational excellence and
                industry-relevant training programs that prepare students for
                successful careers.
            </p>
        </div>

        <!-- Logos -->
        <div class="logos-grid">
            <?php foreach ($logos as $logo): ?>
                <div class="logo-item">
                    <img src="<?php echo $logo; ?>" alt="Partner Logo">
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

</body>
</html>