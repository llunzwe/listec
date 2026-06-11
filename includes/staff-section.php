<section class="principal-section">

    <div class="container">

        <div class="principal-grid">

            <!-- Content -->
            <div class="principal-content">

                <div class="content-wrapper">

                    <h2>
                        Empowering the Future Through Innovation & Education
                    </h2>

                    <p>
                        At Limpopo Institute of Technology, we believe education
                        is the foundation of transformation. Our commitment to
                        excellence, innovation, and student success drives
                        everything we do.
                    </p>

                    <p>
                        We're not just preparing you for a career—we're
                        empowering you to shape the future through AI-powered
                        learning and cutting-edge programs.
                    </p>

                    <div class="principal-details">

                        <h4>
                            Mr. B. S. Mathumba (Principal)
                        </h4>

                        <span>
                            M.Ed, Educational Leadership |
                            Limpopo Institute of Science & Technology
                        </span>

                    </div>

                    <div class="button-wrapper">

                        <a href="faculty.php" class="cta-button">
                            Explore Our Programs
                        </a>

                    </div>

                </div>

            </div>

            <!-- Image -->
            <div class="principal-image">

                <img
                    src="/assets/images/mtumba.png"
                    alt="Limpopo Institute of Science and Technology Principal"
                >

            </div>

        </div>

    </div>

</section>

<style>

.principal-section{
    overflow:hidden;
    background:#fff;
    padding:80px 20px;
}

.container{
    max-width:1400px;
    margin:auto;
}

.principal-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    align-items:center;
    gap:60px;
}

/* Content */

.content-wrapper{
    max-width:600px;
}

.content-wrapper h2{
    font-size: 38px;
    font-weight: 600;
    color: #111827;
    line-height: 1.2;
}

.content-wrapper p{
    margin-top:24px;
    color:#6b7280;
    font-size:18px;
    line-height:1.8;
}

.principal-details{
    margin-top:35px;
}

.principal-details h4{
    font-size:20px;
    font-weight:700;
    color:#111827;
    margin-bottom:6px;
}

.principal-details span{
    color:#6b7280;
    font-size:14px;
}

.button-wrapper{
    margin-top:35px;
}

.cta-button{
    display:inline-block;
    background:#062958;
    color:#ffffff;
    text-decoration:none;
    padding:14px 40px;
    border-radius:6px;
    font-size:15px;
    font-weight:600;
    transition:all .3s ease;
}

.cta-button:hover{
    background:#0b3f85;
    transform:translateY(-2px);
}

/* Image */

.principal-image{
    text-align:center;
}

.principal-image img{
    width:100%;
    max-width:420px;
    height:auto;
    border-radius:24px;
    object-fit:cover;
    transition:.4s;
}

.principal-image img:hover{
    transform:scale(1.03);
}

/* Responsive */

@media(max-width:992px){

    .principal-grid{
        grid-template-columns:1fr;
        text-align:center;
    }

    .content-wrapper{
        max-width:100%;
    }

    .principal-image{
        order:-1;
    }

    .content-wrapper h2{
        font-size:38px;
    }
}

@media(max-width:768px){

    .principal-section{
        padding:60px 15px;
    }

    .content-wrapper h2{
        font-size:30px;
    }

    .content-wrapper p{
        font-size:16px;
    }

    .cta-button{
        width:100%;
        max-width:300px;
        text-align:center;
    }

    .principal-image img{
        max-width:300px;
    }
}

</style>