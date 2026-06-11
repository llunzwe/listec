<?php

$media = [
    [
        "id" => 1,
        "type" => "image",
        "src" => "assets/images/DSC_5289.jpg",
        "title" => "Student Life",
        "description" => "Celebrating teamwork, fitness, leadership, and campus sports culture."
    ],

    [
        "id" => 2,
        "type" => "video",
        "src" => "assets/LISTECPROMO12052026.mp4",
        "thumbnail" => "assets/DSC_5292.jpg",
        "title" => "Institute Podcast",
        "description" => "Engaging discussions, student voices, and expert educational insights."
    ],

    [
        "id" => 3,
        "type" => "image",
        "src" => "assets/images/DSC_5302.jpg",
        "title" => "Practical Education",
        "description" => "Hands-on learning experiences designed for real-world success."
    ]
];

?>

<section class="podcast-section">

    <div class="container">

        <!-- Header -->
        <div class="section-header">

            <span class="section-badge">
                Podcast & Media
            </span>

            <p>
                Discover insightful conversations, student stories, industry
                discussions, and educational media designed to inspire and
                inform our academic community.
            </p>

        </div>

        <!-- Showcase -->
        <div class="media-showcase">

            <?php foreach($media as $index => $item): ?>

                <div class="media-slide <?= $index === 0 ? 'active' : ''; ?>">

                    <?php if($item['type'] === 'image'): ?>

                        <img
                            src="<?= $item['src']; ?>"
                            alt="<?= $item['title']; ?>"
                        >

                    <?php else: ?>

                        <video
                            controls
                            muted
                            loop
                            poster="<?= $item['thumbnail']; ?>"
                        >
                            <source
                                src="<?= $item['src']; ?>"
                                type="video/mp4"
                            >
                        </video>

                    <?php endif; ?>

                    <div class="overlay"></div>

                    <div class="slide-content">

                        <span class="media-tag">
                            <?= $item['type'] === 'video'
                                ? 'Featured Podcast'
                                : 'Campus Experience'; ?>
                        </span>

                        <h2>
                            <?= $item['title']; ?>
                        </h2>

                        <p>
                            <?= $item['description']; ?>
                        </p>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- Indicators -->
        <div class="slider-indicators">

            <?php foreach($media as $index => $item): ?>

                <button
                    class="indicator <?= $index === 0 ? 'active' : ''; ?>"
                    data-slide="<?= $index; ?>"
                ></button>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<style>

.podcast-section{
    background:#062958;
    padding:80px 20px;
}

.container{
    max-width:1400px;
    margin:auto;
}

.section-header{
    text-align:center;
    max-width:850px;
    margin:0 auto;
}

.section-badge{
    display:inline-block;
    color:#F01E00;
    font-size:14px;
    font-weight:700;
    text-transform:uppercase;
    margin-bottom:20px;
}

.section-header p{
    color:white;
    line-height:1.8;
    font-size:18px;
}

.media-showcase{
    margin-top:60px;
    position:relative;
    overflow:hidden;
    border-radius:20px;
    background:#111827;
    box-shadow:0 25px 50px rgba(0,0,0,.35);
}

.media-slide{
    display:none;
    position:relative;
}

.media-slide.active{
    display:block;
}

.media-slide img,
.media-slide video{
    width:100%;
    height:650px;
    object-fit:cover;
}

.overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(
        to top,
        rgba(0,0,0,.85),
        rgba(0,0,0,.2),
        transparent
    );
}

.slide-content{
    position:absolute;
    left:0;
    bottom:0;
    z-index:2;
    width:100%;
    padding:60px;
}

.media-tag{
    display:inline-block;
    background:rgba(240,30,0,.9);
    color:white;
    padding:8px 18px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:1px;
}

.slide-content h2{
    margin-top:20px;
    color:white;
    font-size:42px;
    font-weight:700;
}

.slide-content p{
    margin-top:15px;
    color:#e5e7eb;
    font-size:18px;
    line-height:1.8;
    max-width:700px;
}

.slider-indicators{
    display:flex;
    justify-content:center;
    gap:15px;
    margin-top:35px;
}

.indicator{
    width:32px;
    height:6px;
    border:none;
    border-radius:30px;
    background:#6b7280;
    cursor:pointer;
    transition:.3s;
}

.indicator.active{
    width:65px;
    background:#F01E00;
}

.indicator:hover{
    background:#d1d5db;
}

@media(max-width:992px){

    .media-slide img,
    .media-slide video{
        height:450px;
    }

    .slide-content{
        padding:40px;
    }

    .slide-content h2{
        font-size:32px;
    }
}

@media(max-width:768px){

    .media-slide img,
    .media-slide video{
        height:350px;
    }

    .slide-content{
        padding:25px;
    }

    .slide-content h2{
        font-size:24px;
    }

    .slide-content p{
        font-size:15px;
    }
}

</style>

<script>

const slides = document.querySelectorAll('.media-slide');
const indicators = document.querySelectorAll('.indicator');

let currentSlide = 0;

function showSlide(index){

    slides.forEach(slide =>
        slide.classList.remove('active')
    );

    indicators.forEach(btn =>
        btn.classList.remove('active')
    );

    slides[index].classList.add('active');
    indicators[index].classList.add('active');

    currentSlide = index;
}

function nextSlide(){

    let next = currentSlide + 1;

    if(next >= slides.length){
        next = 0;
    }

    showSlide(next);
}

setInterval(nextSlide, 8000);

indicators.forEach(button => {

    button.addEventListener('click', function(){

        showSlide(
            parseInt(this.dataset.slide)
        );

    });

});

</script>