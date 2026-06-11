<?php
// Mock Data Objects mirroring the React asset and item schemas
$podcastEpisodes = [
    [
        "id" => 1,
        "title" => "Student Success Stories",
        "description" => "Hear inspiring stories from students who transformed their futures through education.",
        "duration" => "1 min",
        "video" => "assets/images/LISTECPROMO12052026.mp4"
    ],
    [
        "id" => 2,
        "title" => "Join Us With Listec Students",
        "description" => "Students discuss career pathways and employment opportunities for graduates.",
        "duration" => "28 min",
        "video" => "assets/images/Sequence01final.mp4"
    ]
];

$galleryCategories = [
    [
        "category" => "Campus Life",
        "images" => [
            "assets/images/DSC_1769-2048x1365.jpg", "assets/DSC_5291.jpg", 
            "assets/images/WhatsApp-Image-2024-10-09-at-13.02.43_fb2f491d.jpg", "assets/DSC_5299.jpg",
            "assets/images/DSC_5302.jpg", "assets/DSC_5481.jpg", 
            "assets/images/DSC_5300.jpg", "assets/DSC_8193.jpg"
        ]
    ],
    [
        "category" => "Graduation",
        "images" => [
            "assets/images/image11.jpeg", "assets/IMG-20250828-WA0043.jpg", "assets/IMG-20250828-WA0011.jpg",
            "assets/images/IMG-20250828-WA0037.jpg", "assets/IMG-20250828-WA0014.jpg", "assets/IMG-20250828-WA0041.jpg",
            "assets/images/IMG-20250828-WA0047.jpg", "assets/IMG-20250828-WA0050.jpg"
        ]
    ],
    [
        "category" => "Student Events",
        "images" => [
            "assets/images/WhatsApp-Image-2024-10-09-at-13.02.43_fb2f491d.jpg", 
            "assets/images/DSC_1757-2-1536x1024.jpg", "assets/DSC_5426.jpg", "assets/DSC_5291.jpg"
        ]
    ],
    [
        "category" => "Sports & Recreation",
        "images" => [
            "assets/images/DSC_8767.jpg", "assets/DSC_8775.jpg"
        ]
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTEC | Podcasts & Gallery</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>

    <div class="media-center-page">
        <?php include_once 'includes/navbar.php'; ?>

        <section class="hero-section">
            <img src="/assets/images/DSC_5291.jpg" alt="Media Center" class="hero-bg animate-scale-down">
            <div class="hero-gradient-overlay"></div>
            <div class="hero-container">
                <div class="hero-content">
                    <span class="hero-badge">Podcasts & Gallery</span>
                    <h1 class="hero-title">Explore Student Stories & Campus Moments</h1>
                    <p class="hero-lead">
                        Discover inspiring podcast conversations, student experiences, academic insights, and memorable moments captured across campus life and events.
                    </p>
                </div>
            </div>
        </section>

        <section class="podcast-section">
            <div class="section-container">
                <div class="section-header">
                    <span class="section-badge">Podcast Series</span>
                    <h2 class="section-title text-navy">Listen To Our Latest Episodes</h2>
                    <p class="section-lead">
                        Tune into insightful discussions with students, educators, industry experts, and alumni sharing valuable experiences and professional advice.
                    </p>
                </div>

                <div class="podcast-layout-grid">
                    <div class="episode-list">
                        <?php foreach ($podcastEpisodes as $index => $episode): ?>
                            <button 
                                type="button"
                                class="episode-row-btn" 
                                data-id="<?php echo $episode['id']; ?>"
                                data-title="<?php echo htmlspecialchars($episode['title']); ?>"
                                data-desc="<?php echo htmlspecialchars($episode['description']); ?>"
                                data-video="<?php echo htmlspecialchars($episode['video']); ?>"
                                data-duration="<?php echo htmlspecialchars($episode['duration']); ?>"
                                data-active="<?php echo $index === 0 ? 'true' : 'false'; ?>">
                                
                                <div class="episode-btn-inner">
                                    <div class="episode-main-info">
                                        <span class="episode-number-tag">Episode <?php echo $episode['id']; ?></span>
                                        <h3 class="episode-row-title"><?php echo htmlspecialchars($episode['title']); ?></h3>
                                        <p class="episode-row-desc"><?php echo htmlspecialchars($episode['description']); ?></p>
                                    </div>
                                    <span class="episode-row-duration"><?php echo htmlspecialchars($episode['duration']); ?></span>
                                </div>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="active-player-panel" id="podcast-player-zone">
                        <span class="player-live-badge">Now Playing</span>
                        <h3 class="player-title" id="player-target-title"><?php echo htmlspecialchars($podcastEpisodes[0]['title']); ?></h3>
                        <p class="player-desc" id="player-target-desc"><?php echo htmlspecialchars($podcastEpisodes[0]['description']); ?></p>

                        <div class="video-frame shadow-deep">
                            <video 
                                id="main-video-element"
                                controls 
                                autoplay 
                                muted 
                                playsinline>
                                <source id="video-source-element" src="<?php echo htmlspecialchars($podcastEpisodes[0]['video']); ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>

                        <div class="meta-cards-row">
                            <div class="player-meta-card">
                                <span class="meta-card-label">Duration</span>
                                <p class="meta-card-value" id="player-target-duration"><?php echo htmlspecialchars($podcastEpisodes[0]['duration']); ?></p>
                            </div>
                            <div class="player-meta-card">
                                <span class="meta-card-label">Category</span>
                                <p class="meta-card-value">Education & Student Life</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="gallery-section bg-gray-light">
            <div class="section-container">
                <div class="section-header">
                    <span class="section-badge">Campus Gallery</span>
                    <h2 class="section-title text-navy">Explore Our Gallery</h2>
                    <p class="section-lead">
                        Browse memorable moments from student life, graduations, campus events, sports activities, and academic experiences.
                    </p>
                </div>

                <div class="gallery-tabs-row">
                    <?php foreach ($galleryCategories as $index => $catBlock): ?>
                        <button 
                            type="button" 
                            class="tab-toggle-btn" 
                            data-category-target="cat-id-<?php echo $index; ?>"
                            data-tab-active="<?php echo $index === 0 ? 'true' : 'false'; ?>">
                            <?php echo htmlspecialchars($catBlock['category']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="gallery-master-grid">
                    <?php foreach ($galleryCategories as $index => $catBlock): ?>
                        <div 
                            class="gallery-group-wrapper" 
                            id="cat-id-<?php echo $index; ?>" 
                            data-visible="<?php echo $index === 0 ? 'true' : 'false'; ?>">
                            
                            <div class="responsive-gallery-columns">
                                <?php foreach ($catBlock['images'] as $imgIndex => $imagePath): ?>
                                    <div class="gallery-item-card group">
                                        <div class="card-img-overflow">
                                            <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="<?php echo htmlspecialchars($catBlock['category']) . ' ' . ($imgIndex + 1); ?>" loading="lazy">
                                        </div>
                                        <div class="gallery-card-overlay-gradient"></div>
                                        <div class="gallery-card-hover-details">
                                            <span class="hover-badge-tag"><?php echo htmlspecialchars($catBlock['category']); ?></span>
                                            <h3 class="hover-card-title">Campus Experience</h3>
                                            <p class="hover-card-desc">Capturing inspiring moments, achievements, and vibrant student life across campus.</p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <?php include "includes/chatbot.php"; ?>

        <?php include_once 'includes/footer.php'; ?>
    </div>

    <script src="js/app.js"></script>
</body>
</html>