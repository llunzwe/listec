<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTEC | Finance & Payments</title>
    <style>
@import url('https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:"Lato", sans-serif;
    background:#f9fafb;
    color:#333;
}

.container{
    max-width:1200px;
    margin:auto;
    padding:0 24px;
}

.section{
    padding:40px 0;
}

.section-bottom{
    padding:0 0 70px;
}

.hero{
    background:#062958;
    padding:90px 20px;
    text-align:center;
}

.hero h1{
    color:white;
    font-size:3rem;
    margin-bottom:20px;
}

.hero p{
    color:#d1d5db;
    max-width:800px;
    margin:auto;
}

.notice-card{
    background:#fffbeb;
    border:1px solid #fcd34d;
    border-radius:20px;
    padding:30px;
    display:flex;
    gap:20px;
    align-items:flex-start;
}

.notice-icon{
    font-size:40px;
}

.notice-card h2{
    color:#92400e;
    margin-bottom:10px;
}

.notice-card p{
    color:#a16207;
}

.card{
    background:white;
    border-radius:24px;
    padding:40px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.card h2{
    color:#062958;
    margin-bottom:30px;
}

.bank-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.bank-item{
    border:1px solid #ddd;
    border-radius:16px;
    padding:20px;
}

.bank-item span{
    display:block;
    color:#777;
    font-size:14px;
    margin-bottom:5px;
}

.steps{
    display:flex;
    flex-direction:column;
    gap:20px;
}

.step{
    display:flex;
    gap:15px;
}

.number{
    width:35px;
    height:35px;
    background:#062958;
    color:white;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-weight:bold;
}

.help-section{
    background:#062958;
    color:white;
    text-align:center;
    border-radius:24px;
    padding:50px;
}

.help-section p{
    color:#d1d5db;
    margin-top:15px;
}

.buttons{
    margin-top:25px;
    display:flex;
    justify-content:center;
    gap:15px;
    flex-wrap:wrap;
}

.btn-primary{
    background:white;
    color:#062958;
    padding:14px 25px;
    border-radius:50px;
    text-decoration:none;
    font-weight:bold;
}

.btn-outline{
    border:1px solid white;
    color:white;
    padding:14px 25px;
    border-radius:50px;
    text-decoration:none;
    font-weight:bold;
}

.floating-btn{
    position:fixed;
    right:25px;
    bottom:25px;
    width:60px;
    height:60px;
    border:none;
    border-radius:50%;
    background:#062958;
    color:white;
    font-size:24px;
    cursor:pointer;
    box-shadow:0 4px 15px rgba(0,0,0,.2);
}

.chatbot-hidden{
    display:none;
}

.chatbot-visible{
    display:block;
    position:fixed;
    right:20px;
    bottom:100px;
    z-index:1000;
}

@media(max-width:768px){

    .hero h1{
        font-size:2.2rem;
    }

    .notice-card{
        flex-direction:column;
    }

    .card{
        padding:25px;
    }
}
    </style>
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<div class="page-wrapper">

    <!-- Hero Section -->
    <section class="hero">
        <div class="container text-center">
            <h1>Finance & Payments</h1>

            <p>
                Securely make payments for tuition, registration, application
                fees, and other student-related accounts.
            </p>
        </div>
    </section>

    <!-- Online Payments Notice -->
    <section class="container section">
        <div class="notice-card">
            <div class="notice-icon">🚧</div>

            <div>
                <h2>Online Payments Coming Soon</h2>

                <p>
                    We are currently developing a secure online payment portal.
                    Until then, students and applicants can make payments
                    directly into the institute's bank account using the
                    banking details below.
                </p>
            </div>
        </div>
    </section>

    <!-- Banking Details -->
    <section class="container section">
        <div class="card">
            <h2>Banking Details</h2>

            <div class="bank-grid">

                <div class="bank-item">
                    <span>Bank Name</span>
                    <strong>FNB</strong>
                </div>

                <div class="bank-item">
                    <span>Account Name</span>
                    <strong>Limpopo Institute of Science and Technology</strong>
                </div>

                <div class="bank-item">
                    <span>Account Number</span>
                    <strong>63092628363</strong>
                </div>

                <div class="bank-item">
                    <span>Branch Code</span>
                    <strong>250 655</strong>
                </div>

                <div class="bank-item">
                    <span>Account Type</span>
                    <strong>Business / Current Account</strong>
                </div>

                <div class="bank-item">
                    <span>Reference</span>
                    <strong>Student Number / ID Number</strong>
                </div>

            </div>
        </div>
    </section>

    <!-- Payment Instructions -->
    <section class="container section">
        <div class="card">
            <h2>Payment Instructions</h2>

            <div class="steps">

                <div class="step">
                    <div class="number">1</div>
                    <p>Make payment using the banking details provided above.</p>
                </div>

                <div class="step">
                    <div class="number">2</div>
                    <p>
                        Use your Student Number, ID Number, or Application
                        Number as your payment reference.
                    </p>
                </div>

                <div class="step">
                    <div class="number">3</div>
                    <p>
                        Save your proof of payment after completing the
                        transaction.
                    </p>
                </div>

                <div class="step">
                    <div class="number">4</div>
                    <p>
                        Email your proof of payment to
                        <strong>financelistec@gmail.com</strong>
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- Finance Help -->
    <section class="container section-bottom">
        <div class="help-section">

            <h2>Need Assistance?</h2>

            <p>
                Our finance team is available to assist with payment
                confirmations, outstanding balances, and student account
                enquiries.
            </p>

            <div class="buttons">

                <a href="mailto:financelistec@gmail.com" class="btn-primary">
                    Email Finance
                </a>

                <a href="tel:+27150010813" class="btn-outline">
                    Call Finance Office
                </a>

            </div>

        </div>
    </section>

</div>

<!-- Chatbot -->
 <?php include "includes/chatbot.php"; ?>


<?php include '../includes/footer.php'; ?>

<script>
    const chatButton = document.getElementById("chatToggle");
    const chatContainer = document.getElementById("chatbot-container");

    let isOpen = false;

    chatButton.addEventListener("click", () => {

        isOpen = !isOpen;

        if (isOpen) {
            chatContainer.classList.remove("chatbot-hidden");
            chatContainer.classList.add("chatbot-visible");
        } else {
            chatContainer.classList.remove("chatbot-visible");
            chatContainer.classList.add("chatbot-hidden");
        }
    });
</script>

</body>
</html>