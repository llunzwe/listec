<?php

$testimonials = [
    [
        "id" => 1,
        "name" => "Koketso Ntsadi Mokhine",
        "role" => "Bookeeping (Accountant), Class of 2024",
        "image" => "assets/images/KOKETSO.png",
        "text" => "The Computer Science program at LISTEC has provided me with both theoretical knowledge and practical skills that prepare me for the tech industry. I'm now working as a developer at a leading tech company in Johannesburg, and I credit my success to the comprehensive education and industry connections I gained at LISTEC."
    ],

    [
        "id" => 2,
        "name" => "Recala Hlongwa",
        "role" => "Health Promotion Officer",
        "image" => "assets/images/DSC_1712.jpg",
        "text" => "As a parent, I was concerned about my daughter’s future after high school. When we found LISTEC, I was impressed by their approach that combines theory, practical skills, and workplace experience."
    ],

    [
        "id" => 3,
        "name" => "Rasebotsa Wilcan Mametja",
        "role" => "Public Administrator",
        "image" => "assets/images/DSC_2168.jpg",
        "text" => "The Digital Media & Design program at LISTEC showed me the creative opportunities in technology. The hands-on training and industry-standard equipment helped me build a professional portfolio that impressed employers."
    ]
];

?>

<section class="testimonials-section">

    <div class="container">

        <!-- Header -->
        <div class="section-header">

            <h2>
                What Our Students Say
            </h2>

            <p>
                Discover how LISTEC has helped students build successful careers,
                gain confidence, and achieve their educational goals.
            </p>

        </div>

        <!-- Carousel -->
        <div class="testimonial-carousel">

            <div class="testimonial-slider">

                <?php foreach($testimonials as $testimonial): ?>

                    <div class="testimonial-slide">

                        <div class="testimonial-card">

                            <!-- Quote Icon -->
                            <div class="quote-icon">
                                ❝
                            </div>

                            <!-- Text -->
                            <p class="testimonial-text">
                                "<?= $testimonial['text']; ?>"
                            </p>

                            <!-- User -->
                            <div class="testimonial-user">

                                <img
                                    src="<?= $testimonial['image']; ?>"
                                    alt="<?= $testimonial['name']; ?>"
                                >

                                <div>
                                    <h4>
                                        <?= $testimonial['name']; ?>
                                    </h4>

                                    <span>
                                        <?= $testimonial['role']; ?>
                                    </span>
                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <!-- Prev -->
            <button class="nav-btn prev-btn">
                ❮
            </button>

            <!-- Next -->
            <button class="nav-btn next-btn">
                ❯
            </button>

        </div>

        <!-- Dots -->
        <div class="dots-container">

            <?php foreach($testimonials as $index => $item): ?>

                <button
                    class="dot <?= $index === 0 ? 'active' : ''; ?>"
                    data-index="<?= $index; ?>"
                ></button>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<style>

.testimonials-section{
    padding:100px 20px;
    background:#fff;
}

.container{
    max-width:1200px;
    margin:auto;
}

.section-header{
    text-align:center;
    margin-bottom:60px;
}

.section-header h2{
    font-size: 38px;
    font-weight: 600;
    color: #111827;
    margin-bottom: 20px;
}

.section-header p{
    max-width:700px;
    margin:auto;
    color:#6b7280;
    font-size:18px;
    line-height:1.8;
}

.testimonial-carousel{
    position:relative;
    overflow:hidden;
}

.testimonial-slider{
    display:flex;
    transition:transform .7s ease;
}

.testimonial-slide{
    min-width:100%;
    padding:0 15px;
}

.testimonial-card{
    background:#f9fafb;
    border:1px solid #e5e7eb;
    border-radius:30px;
    padding:50px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,.05);
}

.quote-icon{
    font-size:50px;
    color:#062958;
    margin-bottom:25px;
}

.testimonial-text{
    font-size:24px;
    line-height:1.8;
    color:#1f2937;
    margin-bottom:35px;
}

.testimonial-user{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:15px;
}

.testimonial-user img{
    width:65px;
    height:65px;
    border-radius:50%;
    object-fit:cover;
    box-shadow:0 4px 10px rgba(0,0,0,.1);
}

.testimonial-user h4{
    margin:0;
    font-size:18px;
    color:#111827;
}

.testimonial-user span{
    color:#6b7280;
    font-size:14px;
}

.nav-btn{
    position:absolute;
    top:50%;
    transform:translateY(-50%);
    width:50px;
    height:50px;
    border:none;
    border-radius:50%;
    background:#fff;
    cursor:pointer;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
    font-size:22px;
    transition:.3s;
}

.nav-btn:hover{
    background:#f3f4f6;
}

.prev-btn{
    left:10px;
}

.next-btn{
    right:10px;
}

.dots-container{
    display:flex;
    justify-content:center;
    gap:10px;
    margin-top:30px;
}

.dot{
    width:12px;
    height:12px;
    border:none;
    border-radius:30px;
    background:#d1d5db;
    cursor:pointer;
    transition:.3s;
}

.dot.active{
    width:35px;
    background:#062958;
}

@media(max-width:768px){

    .section-header h2{
        font-size:34px;
    }

    .testimonial-card{
        padding:30px;
    }

    .testimonial-text{
        font-size:18px;
    }

    .nav-btn{
        width:40px;
        height:40px;
    }
}

</style>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const slider = document.querySelector('.testimonial-slider');
    const slides = document.querySelectorAll('.testimonial-slide');
    const dots = document.querySelectorAll('.dot');
    const nextBtn = document.querySelector('.next-btn');
    const prevBtn = document.querySelector('.prev-btn');

    if (!slider || !slides.length) {
        console.error('Testimonial slider elements not found.');
        return;
    }

    let currentSlide = 0;
    const totalSlides = slides.length;
    let autoSlide;

    function updateSlider() {

        slider.style.transform =
            `translateX(-${currentSlide * 100}%)`;

        dots.forEach(dot => {
            dot.classList.remove('active');
        });

        if (dots[currentSlide]) {
            dots[currentSlide].classList.add('active');
        }
    }

    function nextSlide() {

        currentSlide =
            currentSlide >= totalSlides - 1
                ? 0
                : currentSlide + 1;

        updateSlider();
    }

    function prevSlide() {

        currentSlide =
            currentSlide <= 0
                ? totalSlides - 1
                : currentSlide - 1;

        updateSlider();
    }

    function startAutoSlide() {

        autoSlide = setInterval(() => {
            nextSlide();
        }, 4000);
    }

    function resetAutoSlide() {

        clearInterval(autoSlide);
        startAutoSlide();
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            nextSlide();
            resetAutoSlide();
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            prevSlide();
            resetAutoSlide();
        });
    }

    dots.forEach((dot, index) => {

        dot.addEventListener('click', () => {

            currentSlide = index;
            updateSlider();
            resetAutoSlide();

        });

    });

    updateSlider();
    startAutoSlide();

});
</script>