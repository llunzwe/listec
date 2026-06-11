<?php
// privacy-policy.php
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<title>Privacy Policy | LISTEC</title>

<style>
body{
margin:0;
font-family:Arial, sans-serif;
background:#f9fafb;
color:#111;
line-height:1.6;
}

/* ================= PAGE WRAPPER ================= */

.page-wrapper{
min-height:100vh;
background:white;
padding:60px 20px;
}

.container{
max-width:900px;
margin:auto;
}

/* ================= HEADINGS ================= */

h1{
text-align:center;
font-size:34px;
font-weight:800;
margin-bottom:8px;
color:#111;
}

.subtext{
text-align:center;
font-size:14px;
color:#6b7280;
margin-bottom:40px;
}

/* ================= SECTIONS ================= */

section{
margin-bottom:40px;
}

h2{
font-size:24px;
margin-bottom:15px;
color:#062958;
border-left:4px solid #F01E00;
padding-left:10px;
}

h3{
font-size:18px;
margin-top:25px;
margin-bottom:8px;
color:#111;
}

/* ================= TEXT ================= */

p{
color:#374151;
font-size:15px;
margin-bottom:10px;
}

ul{
padding-left:20px;
color:#374151;
}

ul li{
margin-bottom:8px;
}

/* ================= FOOTER ================= */

.footer{
margin-top:50px;
padding-top:20px;
border-top:1px solid #e5e7eb;
text-align:center;
font-size:13px;
color:#6b7280;
}

/* ================= RESPONSIVE ================= */

@media(max-width:768px){

h1{
font-size:26px;
}

h2{
font-size:20px;
}

.page-wrapper{
padding:40px 15px;
}
}
</style>

</head>

<body>

<?php include '../includes/navbar.php'; ?>

<div class="page-wrapper">

    <div class="container">

        <!-- TITLE -->
        <h1>
            Limpopo Institute of Science and Technology (LISTEC)
        </h1>

        <div class="subtext">
            Polokwane, Limpopo, South Africa
        </div>

        <!-- PRIVACY POLICY -->
        <section>

            <h2>Privacy Policy</h2>

            <p>
                Limpopo Institute of Science and Technology ("LISTEC", "we", "our", or "us")
                is committed to protecting the privacy and personal information of our students,
                staff, visitors, and stakeholders in accordance with the Protection of Personal
                Information Act (POPIA) of South Africa.
            </p>

            <h3>1. Information We Collect</h3>
            <p>
                We may collect personal information including names, identification numbers,
                contact details, academic records, payment information, and other data
                voluntarily provided through our services.
            </p>

            <h3>2. How We Use Your Information</h3>
            <ul>
                <li>Student admissions and registration</li>
                <li>Academic administration and records</li>
                <li>Communication regarding courses</li>
                <li>Payment processing</li>
                <li>Legal and regulatory compliance</li>
                <li>Service improvement</li>
            </ul>

            <h3>3. Information Sharing</h3>
            <p>
                We do not sell personal information. Data may only be shared with legal authorities,
                accreditation bodies, or trusted service providers where required.
            </p>

            <h3>4. Data Security</h3>
            <p>
                We implement appropriate safeguards to protect personal data against unauthorized access
                or misuse.
            </p>

            <h3>5. Your Rights</h3>
            <p>
                You may request access, correction, or deletion of your personal information subject
                to legal requirements.
            </p>

            <h3>6. Cookies and Website Usage</h3>
            <p>
                Our website may use cookies to improve user experience and analytics.
            </p>

            <h3>7. Contact Information</h3>
            <p>
                For privacy inquiries, contact the administration office.
            </p>

        </section>

        <!-- TERMS -->
        <section>

            <h2>Terms and Conditions</h2>

            <h3>1. Acceptance of Terms</h3>
            <p>By using our website or services, you agree to these terms.</p>

            <h3>2. Student Responsibilities</h3>
            <p>Students must provide accurate information and follow institutional rules.</p>

            <h3>3. Academic Integrity</h3>
            <p>Misconduct such as plagiarism or cheating may result in disciplinary action.</p>

            <h3>4. Fees and Payments</h3>
            <p>All fees must be paid according to institutional schedules.</p>

            <h3>5. Intellectual Property</h3>
            <p>All content remains the property of LISTEC unless stated otherwise.</p>

            <h3>6. Limitation of Liability</h3>
            <p>We are not liable for indirect losses arising from use of our services.</p>

            <h3>7. Amendments</h3>
            <p>We may update these terms at any time.</p>

            <h3>8. Governing Law</h3>
            <p>These terms are governed by South African law.</p>

            <h3>9. POPIA Rights</h3>
            <p>
                Under POPIA, you may request access, correction, deletion, or restriction
                of your personal data and lodge complaints with the Information Regulator.
            </p>

            <h3>10. PAIA Manual</h3>
            <p>
                Access to institutional records is governed by the PAIA Manual available upon request.
            </p>

            <h3>11. Retention of Information</h3>
            <p>
                Data is retained only as long as required for legal and operational purposes.
            </p>

            <h3>12. Updates</h3>
            <p>
                This policy may be updated periodically and published on the website.
            </p>

        </section>

        <!-- FOOTER TEXT -->
        <div class="footer">
            © <?php echo date("Y"); ?> Limpopo Institute of Science and Technology (LISTEC). All rights reserved.
        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>