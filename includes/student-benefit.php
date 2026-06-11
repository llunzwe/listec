<?php

$accordionItems = [
    [
        "id" => "01",
        "title" => "Affordable Student Housing",
        "content" => "Secure, comfortable accommodation with up to 50% discount for qualifying students. Modern facilities designed to support your academic success."
    ],

    [
        "id" => "02",
        "title" => "Digital Learning Resources",
        "content" => "24/7 access to comprehensive online library, e-books, research databases, and multimedia learning materials to enhance your educational experience."
    ],

    [
        "id" => "03",
        "title" => "Industry Work Placement",
        "content" => "Guaranteed practical training opportunities with industry partners. Gain real-world experience and build professional networks while completing your studies."
    ]
];

?>

<section class="student-benefits">

    <div class="student-benefits-container">

        <div class="benefits-grid">

            <!-- Left Image -->
            <div class="image-wrapper2">

                <img
                    src="/assets/images/DSC_1769-2048x1365.jpg"
                    alt="Students studying together">

                <div class="image-overlay"></div>

            </div>

            <!-- Right Content -->
            <div class="content-area">

                <span class="section-label">
                    Student Benefits
                </span>

                <h2>
                    Supporting Your Academic Success
                </h2>

                <p class="intro-text">
                    We provide students with the tools, support, and opportunities
                    needed to thrive academically and professionally. Explore our
                    key student support services below.
                </p>

                <!-- Accordion -->
                <div class="accordion">

                    <?php foreach($accordionItems as $index => $item): ?>

                        <details
                            class="accordion-item"
                            <?= $index === 0 ? 'open' : ''; ?>
                        >

                            <summary>

                                <div class="summary-left">

                                    <span class="number-badge">
                                        <?= $item['id']; ?>
                                    </span>

                                    <span class="accordion-title">
                                        <?= $item['title']; ?>
                                    </span>

                                </div>

                                <span class="accordion-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                                </span>

                            </summary>

                            <div class="accordion-content">

                                <p>
                                    <?= $item['content']; ?>
                                </p>

                            </div>

                        </details>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </div>

</section>

<style>

.student-benefits{
    background:#fff;
    padding:90px 20px;
}

.student-benefits-container{
    max-width:1400px;
    margin:0 auto;
    padding: 0 30px;
}
.benefits-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:60px;
    align-items:center;
}

/* Image */

.image-wrapper2{
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    box-shadow: 0 15px 40px rgba(0,0,0,.12);

    aspect-ratio: 4 / 5;
}

.image-wrapper2 img{
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    transition: .5s;
}

.image-wrapper2:hover img{
    transform: scale(1.05);
}

.image-overlay{
    position:absolute;
    inset:0;
    background:rgba(0,0,0,.1);
}

/* Content */

.section-label{
    display:inline-block;
    color:#F01E00;
    font-size:14px;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:1px;
    margin-bottom:15px;
}

.content-area h2{
    font-size:42px;
    font-weight:800;
    color:#111827;
    line-height:1.2;
    margin-bottom:20px;
}

.intro-text{
    font-size:18px;
    color:#6b7280;
    line-height:1.8;
    margin-bottom:35px;
}

/* Accordion */

.accordion{
    border-top:1px solid #e5e7eb;
}

.accordion-item{
    border-bottom:1px solid #e5e7eb;
    padding:5px 0;
}

.accordion-item summary{
    list-style:none;
    cursor:pointer;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    padding:20px 0;
}

.accordion-item summary::-webkit-details-marker{
    display:none;
}

.summary-left{
    display:flex;
    align-items:center;
    gap:15px;
}

.number-badge{
    width:50px;
    height:50px;
    background:#062958;
    color:#fff;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
    font-size:14px;
}

.accordion-title{
    font-size:20px;
    font-weight:600;
    color:#111827;
}

.accordion-icon{
    color:#6b7280;
    transition:.3s;
}

.accordion-item[open] .accordion-icon{
    transform:rotate(180deg);
}

.accordion-content{
    padding:0 0 20px 65px;
}

.accordion-content p{
    color:#4b5563;
    line-height:1.8;
}

/* Responsive */

@media(max-width:992px){

    .benefits-grid{
        grid-template-columns:1fr;
    }

    .content-area h2{
        font-size:36px;
    }
}

@media(max-width:768px){

    .student-benefits{
        padding:70px 15px;
    }

    .content-area h2{
        font-size:30px;
    }

    .intro-text{
        font-size:16px;
    }

    .accordion-title{
        font-size:17px;
    }

    .accordion-content{
        padding-left:0;
    }
}

.size-6 {
    width: 16px;
    height: 16px;
}

</style>