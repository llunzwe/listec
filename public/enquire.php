<?php

$successMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $programme = trim($_POST['programme'] ?? '');
    $study_mode = trim($_POST['study_mode'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (
        empty($full_name) ||
        empty($email) ||
        empty($phone) ||
        empty($programme) ||
        empty($study_mode)
    ) {
        $errorMessage = "Please complete all required fields.";
    } else {
        $successMessage = "Thank you. Your enquiry has been submitted successfully.";
        $_POST = [];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="/assets/logo/icon.png"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/navbar.css">
    <link rel="stylesheet" href="/assets/css/footer.css">
    <title>Student Enquiry | LISTEC</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Lato", sans-serif;
            background: #f9fafb;
            color: #111;
        }

        /* ================= HERO ================= */

        .hero {
            position: relative;
            min-height: 650px;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .hero-image {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.85);
        }

        /* STRONGER OVERLAY FOR READABILITY */
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                    120deg,
                    rgba(6, 41, 88, 0.92),
                    rgba(6, 41, 88, 0.65),
                    rgba(0, 0, 0, 0.45)
            );
            z-index: 1;
        }

        /* EXTRA DARK LAYER FOR TEXT POP */
        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at center, rgba(0, 0, 0, 0.15), rgba(0, 0, 0, 0.55));
            z-index: 1;
        }

        .hero-content {
            position: relative;
            max-width: 1200px;
            margin: auto;
            padding: 140px 20px 100px;
            color: white;
            z-index: 2;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .hero-badge {
            background: rgba(240, 30, 0, 0.95);
            padding: 10px 18px;
            border-radius: 30px;
            display: inline-block;
            font-weight: 600;
            letter-spacing: 0.5px;
            width: fit-content;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
        }

        .hero-content h1 {
            font-size: 58px;
            max-width: 750px;
            line-height: 1.05;
            font-weight: 800;
            text-shadow: 0 8px 25px rgba(0, 0, 0, 0.45);
        }

        .hero-content p {
            max-width: 650px;
            line-height: 1.7;
            font-size: 18px;
            opacity: 0.95;
            text-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
        }

        /* GLASS CARD UPGRADE */
        .support-card {
            margin-top: 25px;
            background: rgba(255, 255, 255, 0.10);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 25px;
            border-radius: 25px;
            max-width: 380px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }

        .support-percent {
            font-size: 64px;
            font-weight: bold;
            color: #F01E00;
        }

        .support-card h3 {
            margin-top: 10px;
        }

        /* ================= FORM SECTION ================= */

        .form-section {
            padding: 60px 20px;
        }

        .form-wrapper {
            max-width: 1400px;
            margin: auto;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .08);
        }

        .form-grid {
            display: grid;
            grid-template-columns:1fr 1fr;
        }

        .left-panel {
            background: #062958;
            padding: 60px;
            color: white;
        }

        .right-panel {
            padding: 60px;
        }

        .panel-badge {
            background: #F01E00;
            padding: 8px 15px;
            border-radius: 25px;
            display: inline-block;
            margin-bottom: 25px;
        }

        .feature {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        .dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #F01E00;
            margin-top: 8px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 12px;
            outline: none;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #062958;
            box-shadow: 0 0 0 3px rgba(6, 41, 88, 0.15);
        }

        .two-cols {
            display: grid;
            grid-template-columns:1fr 1fr;
            gap: 20px;
        }

        .submit-btn {
            background: #F01E00;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(240, 30, 0, 0.25);
        }

        .success-box {
            background: #d1fae5;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .error-box {
            background: #fee2e2;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* ================= CTA SECTION ================= */

        .cta-section {
            background: #062958;
            padding: 80px 20px;
        }

        .cta-wrapper {
            max-width: 1200px;
            margin: auto;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
        }

        .cta-grid {
            display: grid;
            grid-template-columns:1fr 1fr;
        }

        /* LEFT IMAGE SIDE */
        .cta-image {
            position: relative;
            min-height: 450px;
            overflow: hidden;
        }

        .cta-image img {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cta-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                    to right,
                    rgba(6, 41, 88, 0.85),
                    rgba(6, 41, 88, 0.2)
            );
        }

        .cta-image-content {
            position: relative;
            z-index: 2;
            padding: 40px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            height: 100%;
        }

        .cta-badge {
            background: #F01E00;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            width: fit-content;
            margin-bottom: 15px;
        }

        .cta-image-content h3 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 10px;
            line-height: 1.2;
        }

        .cta-image-content p {
            color: #e5e7eb;
            max-width: 400px;
            line-height: 1.6;
        }

        /* RIGHT CONTENT */
        .cta-content {
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .cta-content h2 {
            font-size: 36px;
            color: #062958;
            margin-bottom: 15px;
            font-weight: 800;
        }

        .cta-content p {
            color: #6b7280;
            font-size: 16px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        /* CONTACT BOXES */
        .cta-box {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 30px;
        }

        .cta-item {
            background: #f3f4f6;
            padding: 18px;
            border-radius: 15px;
            transition: 0.3s;
        }

        .cta-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
        }

        .cta-item .label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 5px;
        }

        .cta-item a {
            color: #062958;
            font-weight: 700;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
        }

        .cta-item a:hover {
            color: #F01E00;
        }

        /* BUTTON */
        .cta-btn {
            display: inline-block;
            background: #F01E00;
            color: white;
            padding: 15px 28px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            text-align: center;
            transition: 0.3s;
            width: fit-content;
        }

        .cta-btn:hover {
            background: #d01700;
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(240, 30, 0, 0.25);
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 900px) {

            .cta-grid {
                grid-template-columns:1fr;
            }

            .cta-content {
                padding: 40px 25px;
            }

            .cta-image {
                min-height: 320px;
            }

            .cta-content h2 {
                font-size: 28px;
            }
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 900px) {

            .hero-content h1 {
                font-size: 38px;
            }

            .form-grid {
                grid-template-columns:1fr;
            }

            .two-cols {
                grid-template-columns:1fr;
            }

            .left-panel,
            .right-panel {
                padding: 35px;
            }

            .hero-content {
                padding: 120px 20px 80px;
            }
        }

    </style>

</head>
<body>

<?php include '../includes/navbar.php'; ?>

<!-- HERO -->
<section class="hero">

    <div class="hero-overlay"></div>

    <img
            src="/assets/images/DSC_1757-2-1536x1024.jpg"
            alt="Students"
            class="hero-image">

    <div class="hero-content">

        <span class="hero-badge">
            Applications Now Open
        </span>

        <h1>
            Shape Your Future With Industry-Focused Education
        </h1>

        <p>
            Join thousands of students building successful careers through
            accredited programmes, flexible learning, and career support.
        </p>

        <div class="support-card">

            <div class="support-percent">50%</div>

            <h3>Limited Tuition Support</h3>

            <p>
                Eligible students may qualify for tuition support and flexible payment options.
            </p>

        </div>

    </div>

</section>

<!-- FORM SECTION -->
<section class="form-section">

    <div class="form-wrapper">

        <div class="form-grid">

            <div class="left-panel">

        <span class="panel-badge">
            Student Enquiries Open
        </span>

                <h2>Begin Your Future With Us</h2>

                <p>
                    Complete the student interest form and our admissions team will contact you.
                </p>

                <div class="feature">
                    <span class="dot"></span>
                    <div>
                        <h3>Accredited Qualifications</h3>
                        <p>Industry-recognised programmes designed for success.</p>
                    </div>
                </div>

                <div class="feature">
                    <span class="dot"></span>
                    <div>
                        <h3>Flexible Learning</h3>
                        <p>Study online, part-time, or full-time.</p>
                    </div>
                </div>

                <div class="feature">
                    <span class="dot"></span>
                    <div>
                        <h3>Career Support</h3>
                        <p>Get guidance throughout your academic journey.</p>
                    </div>
                </div>

            </div>

            <div class="right-panel">

                <h2>Student Interest Form</h2>

                <p>Fill in your details below and we’ll get back to you.</p>

                <?php if ($successMessage): ?>
                    <div class="success-box"><?php echo $successMessage; ?></div>
                <?php endif; ?>

                <?php if ($errorMessage): ?>
                    <div class="error-box"><?php echo $errorMessage; ?></div>
                <?php endif; ?>

                <form method="POST">

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" required>
                    </div>

                    <div class="two-cols">

                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" required>
                        </div>

                    </div>

                    <div class="two-cols">

                        <div class="form-group">
                            <label>Programme</label>
                            <select name="programme" required>
                                <option value="">Select Programme</option>
                                <option>Diploma in Business Mgt N4-N6</option>
                                <option>Diploma in Financial Mgt N4-N6</option>
                                <option>Diploma in Public Mgt N4-N6</option>
                                <option>Bookkeeper L5</option>
                                <option>Health Promotions Officer L3</option>
                                <option>Occupational Health & Safety L4</option>
                                <option>Computer Technician L5</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Study Mode</label>
                            <select name="study_mode" required>
                                <option value="">Select Study Mode</option>
                                <option>Full Time</option>
                                <option>Part Time</option>
                                <option>Online</option>
                                <option>Hybrid</option>
                            </select>
                        </div>

                    </div>

                    <div class="form-group">
                        <label>Message / Questions</label>
                        <textarea name="message" rows="5"></textarea>
                    </div>

                    <button class="submit-btn" type="submit">
                        Submit Enquiry
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>

<!-- CTA SECTION -->
<section class="cta-section">

    <div class="cta-wrapper">

        <div class="cta-grid">

            <!-- LEFT IMAGE SIDE -->
            <div class="cta-image">

                <img
                        src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1400&auto=format&fit=crop"
                        alt="Students studying">

                <div class="cta-overlay"></div>

                <div class="cta-image-content">

                    <span class="cta-badge">
                        Admissions Open
                    </span>

                    <h3>
                        Ready To Start Your Academic Journey?
                    </h3>

                    <p>
                        Our admissions advisors are available to help you choose the
                        right programme and guide you through the application process.
                    </p>

                </div>

            </div>

            <!-- RIGHT CONTENT SIDE -->
            <div class="cta-content">

                <h2>
                    Apply For Your Course Today
                </h2>

                <p>
                    If you are interested in enrolling for one of our programmes,
                    our admissions team is ready to assist you with applications,
                    funding guidance, and programme information.
                </p>

                <div class="cta-box">

                    <div class="cta-item">
                        <p class="label">Email Us</p>
                        <a href="mailto:info@listec.co.za">
                            info@listec.co.za
                        </a>
                    </div>

                    <div class="cta-item">
                        <p class="label">WhatsApp</p>
                        <a href="https://wa.me/27123456789" target="_blank">
                            +27 12 345 6789
                        </a>
                    </div>

                </div>

                <a href="admission.php" class="cta-btn">
                    Start Your Application
                </a>

            </div>

        </div>

    </div>

</section>
<?php include '../includes/chatbot.php'; ?>
<?php include '../includes/footer.php'; ?>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        const cta = document.querySelector(".cta-wrapper");

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = "1";
                    entry.target.style.transform = "translateY(0)";
                }
            });
        }, {threshold: 0.2});

        cta.style.opacity = "0";
        cta.style.transform = "translateY(30px)";
        cta.style.transition = "0.8s ease";

        observer.observe(cta);
    });
</script>
</body>
</html>