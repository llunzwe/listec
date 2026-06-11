<?php

$faculties = [
    [
        "id" => 1,
        "faculty" => "Faculty of Economic and Management Sciences",
        "level" => "N4 - N6",
        "duration" => "26 - 48 Months",
        "image" => "assets/images/DSC_5302.jpg",
        "accreditation" => "Fully Accredited Programmes",
        "description" => "Develop practical business, finance, and administration skills for modern workplaces.",
        "courses" => [
            "Business Management",
            "Financial Management",
            "Public Management",
            "Human Resource Management",
            "Bookkeeper L5"
        ]
    ],

    [
        "id" => 2,
        "faculty" => "Faculty of Engineering Sciences",
        "level" => "N1 - N6",
        "duration" => "12 - 36 Months",
        "image" => "assets/images/DSC_8193.jpg",
        "accreditation" => "Industry Recognised Accreditation",
        "description" => "Technical and engineering programmes designed for hands-on industry experience.",
        "courses" => [
            "Electrical Engineering",
            "Mechanical Engineering",
            "Engineering Studies"
        ]
    ],

    [
        "id" => 3,
        "faculty" => "Faculty of Information Technology",
        "level" => "Certificate & Diploma",
        "duration" => "12 - 36 Months",
        "image" => "assets/images/WhatsApp-Image-2024-10-09-at-13.02.43_fb2f491d.jpg",
        "accreditation" => "Accredited IT Qualifications",
        "description" => "Build digital, networking, software, and computer literacy skills for the tech industry.",
        "courses" => [
            "Information Technology",
            "Computer Practice",
            "End User Computing",
            "Networking",
            "Cyber Security Fundamentals"
        ]
    ],

    [
            "id" => 4,
            "faculty" => "Faculty of Health Science",
            "level" => "Certificate & Diploma",
            "duration" => "12 - 24 Months",
            "image" => "assets/images/DSC_1712.jpg",
            "accreditation" => "Industry Recognised Accreditation",
            "description" => "Prepare for a rewarding career in healthcare through training in patient care, health promotion, community health, and medical support services.",
            "courses" => [
                "Health Promotions Officer L3",
                "Occupational Health and Safety L4",
            ]
        ],
    [
                "id" => 5,
                "faculty" => "Faculty of Somatology",
                "level" => "Certificate & Diploma",
                "duration" => "12 - 24 Months",
                "image" => "assets/images/beauty.jpg",
                "accreditation" => "Industry Recognised Accreditation",
                "description" => "Develop professional beauty, haircare, wellness, and personal care skills for the health and beauty industry.",
                "courses" => [
                    "Beauty Therapy L4",
                    "Hair Dressing L4",
                ]
        ],
        [
                    "id" => 6,
                    "faculty" => "Faculty of Social Science",
                    "level" => "Certificate & Diploma",
                    "duration" => "12 - 24 Months",
                    "image" => "assets/images/DSC_5298.jpg",
                    "accreditation" => "Industry Recognised Accreditation",
                    "description" => "Gain practical knowledge in community development, child care, legal support services, and social welfare professions.",
                    "courses" => [
                        "Early ChildHood Development L4",
                        "Paralegal L5",
                    ]
            ]
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="/assets/css/main.css">

<style>

.section{
    padding:80px 20px;
}

.container{
    max-width:1200px;
    margin:auto;
}

.header{
    text-align:center;
    max-width:800px;
    margin:0 auto 60px;
}

.badge{
    display:inline-block;
    color:#F01E00;
    font-size:14px;
    font-weight:600;
    text-transform:uppercase;
    margin-bottom:15px;
}

.header h2{
    font-size:42px;
    color:#0f172a;
    margin-bottom:20px;
}

.header p{
    color:#64748b;
    line-height:1.8;
    font-size:17px;
}

.faculty-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(350px,1fr));
    gap:30px;
}

.card{
    background:#fff;
    border:1px solid #f1f5f9;
    border-radius:20px;
    overflow:hidden;
    transition:0.3s ease;
    box-shadow:0 3px 10px rgba(0,0,0,0.05);
}

.card:hover{
    transform:translateY(-6px);
    box-shadow:0 15px 30px rgba(0,0,0,0.12);
}

.image-wrapper1{
    position: relative;
    height: 260px;
    overflow: hidden;
}

.image-wrapper1 img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.5s ease;
}

.card:hover img{
    transform:scale(1.05);
}

.level-badge{
    position:absolute;
    top:15px;
    left:15px;
    background:rgba(255,255,255,.9);
    color:#F01E00;
    padding:8px 15px;
    border-radius:30px;
    font-size:12px;
    font-weight:bold;
}

.card-content{
    padding:30px;
}

.duration{
    display:inline-block;
    background:#eff6ff;
    color:#1d4ed8;
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
    margin-bottom:15px;
}

.card-content h3{
    font-size:28px;
    color:#0f172a;
    margin-bottom:12px;
}

.accreditation{
    color:#10b981;
    font-weight:600;
    margin-bottom:15px;
}

.description{
    color:#475569;
    line-height:1.7;
}

.course-title{
    margin-top:25px;
    margin-bottom:12px;
    text-transform:uppercase;
    font-size:13px;
    font-weight:700;
    color:#0f172a;
    letter-spacing:1px;
}

.course-list{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
}

.course-tag{
    background:#f1f5f9;
    padding:8px 14px;
    border-radius:20px;
    font-size:14px;
    color:#334155;
}

.view-link{
    display:inline-flex;
    align-items:center;
    margin-top:25px;
    color:#062958;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
}

.view-link:hover{
    color:#0f3ea0;
}

.view-link span{
    margin-left:8px;
}

.cta{
    text-align:center;
    margin-top:60px;
}

.cta-btn{
    display:inline-flex;
    align-items:center;
    background:#062958;
    color:white;
    text-decoration:none;
    padding:16px 30px;
    border-radius:8px;
    font-weight:600;
    transition:.3s;
}

.cta-btn:hover{
    background:#0b3d87;
}

.cta-btn span{
    margin-left:12px;
}

.size-6 {
    width: 14px;
    height: 14px;
}

@media(max-width:768px){

    .header h2{
        font-size:32px;
    }

    .faculty-grid{
        grid-template-columns:1fr;
    }
}

</style>
</head>
<body>

<section class="section">
    <div class="container">

        <!-- Header -->
        <div class="header">
            <span class="badge">Faculties & Courses</span>

            <h2>Explore Our Faculties</h2>

            <p>
                Limpopo Institute of Science and Technology offers accredited
                career-focused programmes designed to prepare students for
                employment, entrepreneurship, and industry excellence.
            </p>
        </div>

        <!-- Faculty Cards -->
        <div class="faculty-grid">

            <?php foreach($faculties as $faculty): ?>

                <div class="card">

                    <div class="image-wrapper1">
                        <img
                            src="<?= $faculty['image']; ?>"
                            alt="<?= $faculty['faculty']; ?>">

                        <div class="level-badge">
                            <?= $faculty['level']; ?>
                        </div>
                    </div>

                    <div class="card-content">

                        <span class="duration">
                            <?= $faculty['duration']; ?>
                        </span>

                        <h3><?= $faculty['faculty']; ?></h3>

                        <p class="accreditation">
                            <?= $faculty['accreditation']; ?>
                        </p>

                        <p class="description">
                            <?= $faculty['description']; ?>
                        </p>

                        <h4 class="course-title">
                            Available Courses
                        </h4>

                        <div class="course-list">

                            <?php foreach($faculty['courses'] as $course): ?>
                                <span class="course-tag">
                                    <?= $course; ?>
                                </span>
                            <?php endforeach; ?>

                        </div>

                        <a href="faculty.php" class="view-link">
                            View Faculty
                            <span>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                            </svg>
                            </span>
                        </a>

                    </div>
                </div>

            <?php endforeach; ?>

        </div>

        <!-- CTA -->
        <div class="cta">
            <a href="faculty.php" class="cta-btn">
                Explore All Courses
                <span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                </svg>
                </span>
            </a>
        </div>

    </div>
</section>

<script>

// Example JS for future enhancements

document.querySelectorAll('.card').forEach(card => {

    card.addEventListener('mouseenter', () => {
        card.style.cursor = 'pointer';
    });

});

</script>

</body>
</html>