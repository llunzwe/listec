<?php

$features = [
    [
        "name" => "Welcome & Registration",
        "description" => "Get introduced to campus life, complete registration, and receive your orientation materials for the new academic year.",
        "icon" => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
</svg>
SVG
    ],
    [
        "name" => "Student Support Services",
        "description" => "Learn about academic support, student wellness programs, accommodation, and important campus resources available to all students.",
        "icon" => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5S21.75 12 21.75 12s-3.75 7.5-9.75 7.5S2.25 12 2.25 12Z" />
    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15.75A3.75 3.75 0 1 0 12 8.25a3.75 3.75 0 0 0 0 7.5Z" />
</svg>
SVG
    ],
    [
        "name" => "Technology & Innovation",
        "description" => "Explore the institute’s science and technology facilities, digital learning systems, laboratories, and innovation programs.",
        "icon" => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12a7.5 7.5 0 0 1 15 0m-15 0a7.5 7.5 0 0 0 15 0m-15 0H3m1.5 0h15M12 4.5V3m0 18v-1.5" />
</svg>
SVG
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
@import url('https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap');

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body{
    font-family: "Lato",sans-serif;
    background: #fff;
}

.orientation-section{
    overflow:hidden;
    padding:100px 20px;
}

.section-header{
    max-width:750px;
    margin:0 auto;
    text-align:center;
}

.section-header h3{
    color: #F01E00;
    font-size: 16px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 12px;
}

.section-header p{
    margin-top:24px;
    color:#6b7280;
    line-height:1.8;
}

.content-container{
    max-width:1280px;
    margin:80px auto 0;
}

.content-grid{
    display:grid;
    grid-template-columns:1fr;
    gap:60px;
    align-items:center;
}

.text-content h3{
    color: #F01E00;
    text-transform: uppercase;
    font-size: 16px;
    font-weight: 600;
}

.text-content h1{
    margin-top: 10px;
    font-size: 1rem;
    color: #111827;
    font-weight: 700;
    line-height: 1.1;
}

.text-content .intro{
    margin-top:24px;
    color:#374151;
    line-height:1.8;
    font-size:1.05rem;
}

.features{
    margin-top:40px;
}

.feature-item{
    position:relative;
    padding-left:56px;
    margin-bottom:32px;
}

.feature-icon{
    position:absolute;
    left:0;
    top:2px;
    width:28px;
    height:28px;
    color:#F01E00;
}

.feature-icon svg{
    width:100%;
    height:100%;
    display:block;
}

.feature-title{
    display:block;
    margin-bottom:6px;
    font-size:1rem;
    font-weight:700;
    color:#111827;
}

.feature-description{
    color:#6b7280;
    line-height:1.7;
}

.image-content{
    position: relative;
}

.image-content img{
    width: 125%;      /* increase image size */
    max-width: none;  /* remove width limit */
    height: auto;
    display: block;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
}

@media (min-width:1024px){

    .content-grid{
        grid-template-columns:1fr 1fr;
        gap:80px;
    }

    .text-content h1{
        font-size:4rem;
    }
}
</style>
</head>
<body>

<section class="orientation-section">

    <div class="section-header">
        <h3>Orientation Program</h3>

        <p>
            Join us for an exciting orientation experience designed to help new
            students settle into campus life, discover academic opportunities,
            and connect with the vibrant community at Limpopo Institute of
            Science and Technology in Polokwane.
        </p>
    </div>

    <div class="content-container">

        <div class="content-grid">

            <div class="text-content">

                <h3>Student Experience</h3>

                <h1>Discover Your Future</h1>

                <p class="intro">
                    Orientation week provides students with the opportunity to meet
                    faculty members, explore campus facilities, participate in
                    engaging activities, and build lasting connections with fellow
                    students.
                </p>

                <div class="features">

                    <?php foreach ($features as $feature): ?>

                        <div class="feature-item">

                            <div class="feature-icon">
                                <?= $feature['icon']; ?>
                            </div>

                            <div>
                                <span class="feature-title">
                                    <?= htmlspecialchars($feature['name']); ?>
                                </span>

                                <div class="feature-description">
                                    <?= htmlspecialchars($feature['description']); ?>
                                </div>
                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

            <div class="image-content">
                <img
                    src="/assets/images/homepage.jpg"
                    alt="Limpopo Institute Orientation">
            </div>

        </div>

    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    console.log('Orientation section loaded');
});
</script>

</body>
</html>