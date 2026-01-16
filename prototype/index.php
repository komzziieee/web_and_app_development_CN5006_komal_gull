<?php
require_once __DIR__ . '/init.php';
AuthController::initSession();
$page_title = 'Metropolitan College Athens | Home';
$page_description = 'Metropolitan College Athens - Excellence in Higher Education';
$base_url = '';
$include_leaflet = true;
include INCLUDES_PATH . '/header.php';
include INCLUDES_PATH . '/navigation.php';

?>

<section id="home" class="hero">
    <div class="hero-content">
        <h1 class="hero-title">Metropolitan College Athens</h1>
        <p class="hero-subtitle">Excellence in Higher Education since 1982. Shaping tomorrow's leaders in the heart of Greece.</p>
        <div class="cta-buttons">
            <?php if (!AuthController::isLoggedIn()): ?>
                <a href="views/register.php" class="btn btn-primary">Join Us</a>
                <a href="#about" class="btn btn-secondary">Learn More</a>
            <?php else: ?>
                <a href="views/dashboard.php" class="btn btn-primary">Go to Dashboard</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-gallery">
        <div class="gallery-card">
            <img src="./pictures/image-1.jpg" alt="Campus Building"
                 >
        </div>
        <div class="gallery-card">
            <img src="./pictures/library.jpg" alt="Library"
                 >
        </div>
        <div class="gallery-card">
            <img src="./pictures/campus.jpg" alt="campus"
                 >
        </div>
        <div class="gallery-card">
            <img src="./pictures/image-2.jpg" alt="Graduation"
                 >
        </div>
    </div>
</section>

<section id="about" class="about-section">
    <div class="about-container">
        <div class="about-header">
            <span class="about-label">Who We Are</span>
            <h2 class="about-main-title">About Metropolitan College</h2>
        </div>
        <div class="about-content-grid">
            <div class="about-text-column">
                <p class="about-intro">
                    Metropolitan College is the only college in Greece that collaborates with 5 top
                    British universities through exclusive partnerships, offering highly sought-after
                    Bachelor's, Master's, and Doctoral degrees.
                </p>
                <p class="about-description">
                    The trust of world-renowned academic institutions, combined with the leading position
                    of Metropolitan College, demonstrates the high level of education provided and creates
                    new standards in Greek private higher education. All academic courses are approved by
                    our partner universities, delivered entirely in Greece across our campuses in Athens,
                    Piraeus, Thessaloniki, Heraklion, Rhodes, Larissa, and Patras, providing students with
                    internationally recognized degrees and exceptional career opportunities.
                </p>
            </div>
            <div class="about-features-column">
                <div class="about-feature-card">
                    <div class="feature-number">01</div>
                    <h3>5 Top British Universities</h3>
                    <p>Exclusive partnerships offering validated Bachelor's, Master's, and Doctoral programs with full international recognition.</p>
                </div>

                <div class="about-feature-card">
                    <div class="feature-number">02</div>
                    <h3>National Recognition</h3>
                    <p>4th place in Greece for "Quality Education" at THE Impact Rankings 2025. QAA-recognized Best Practice in UK Transnational Education.</p>
                </div>

                <div class="about-feature-card">
                    <div class="feature-number">03</div>
                    <h3>7 Campuses Nationwide</h3>
                    <p>Modern facilities across Athens, Piraeus, Thessaloniki, Heraklion, Rhodes, Larissa, and Patras with cutting-edge learning environments.</p>
                </div>
            </div>
        </div>
    </div>
</section>





<section id="gallery" class="scroll-gallery">
    <div class="scroll-gallery-wrapper">
        <div class="scroll-gallery-label-left">Featured Project</div>
        <div class="scroll-gallery-label-right">METROPOLITAN</div>
        <div class="scroll-gallery-main">
            <div class="scroll-gallery-row">
                <div class="scroll-scale-item scale-active">
                    <div class="scroll-scale-image">
                        <img src="./pictures/gallery.png" alt="Modern Architecture">

                    </div>
                </div>

                <div class="scroll-scale-item">
                    <div class="scroll-scale-image">
                        <img src="./pictures/gallery2.png" alt="Campus Interior">

                    </div>
                </div>

                <div class="scroll-scale-item">
                    <div class="scroll-scale-image">
                        <img src="./pictures/gallery3.png" alt="Green Campus">

                    </div>
                </div>
            </div>


            <div class="scroll-gallery-hero">
                <div class="scroll-hero-item scale-active">
                    <div class="scroll-hero-image">
                        <img src="./pictures/image-1.jpg" alt="Students Collaboration">
                        <div class="scroll-hero-text">
                            <span class="scroll-hero-label">Campus Life</span>
                            <h3 class="scroll-hero-title">Where Ideas Come to Life</h3>
                        </div>
                    </div>
                </div>
            </div>


            <div class="scroll-gallery-row">
                <div class="scroll-scale-item">
                    <div class="scroll-scale-image">
                        <img src="./pictures/gallery4.png" alt="Architecture Blue">

                    </div>
                </div>

                <div class="scroll-scale-item">
                    <div class="scroll-scale-image">
                        <img src="./pictures/gallery5.png" alt="Office Space">
                    </div>
                </div>

                <div class="scroll-scale-item">
                    <div class="scroll-scale-image">
                        <img src="./pictures/gallery6.png" alt="Nature">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>





<section class="featured-section">
    <div class="featured-bg-text">
        METROPOLITAN COLLEGE ATHENS METROPOLITAN COLLEGE ATHENS
        METROPOLITAN COLLEGE ATHENS METROPOLITAN COLLEGE ATHENS
        METROPOLITAN COLLEGE ATHENS METROPOLITAN COLLEGE ATHENS
    </div>
    <div class="featured-content">
        <p class="featured-label">Featured Program</p>
        <h2 class="featured-title">BSc Computer Science</h2>
        <p style="opacity: 0.8; margin-bottom: 30px;">Transform your passion for technology into a rewarding career</p>
        <?php if (!AuthController::isLoggedIn()): ?>
            <a href="views/register.php" class="btn btn-white">Apply Now</a>
        <?php endif; ?>
    </div>
</section>


<section id="campus" class="campus-showcase">
    <div class="campus-showcase-container">
        <div class="campus-showcase-header">
            <span class="campus-label">Explore</span>
            <h2 class="campus-showcase-title">Our Campus</h2>
            <p class="campus-showcase-subtitle">World-class facilities designed for modern education</p>
        </div>
        <div class="campus-bento-grid">
            <div class="campus-bento-item campus-bento-large">
                <div class="campus-bento-image">
                    <img src="./pictures/library.jpg" alt="Modern Library"
                        >
                    <div class="campus-bento-overlay"></div>
                </div>
                <div class="campus-bento-content">
                    <div class="campus-bento-icon">
                        <img src="./pictures/library.svg" alt="">
                    </div>
                    <h3>Modern Library</h3>
                    <p>Access thousands of digital and physical resources in our state-of-the-art library with quiet study spaces and collaborative group rooms.</p>
                </div>
            </div>



            <div class="campus-bento-item campus-bento-wide">
                <div class="campus-bento-image">
                    <img src="./pictures/class.jpg" alt="Computer Labs">
                    <div class="campus-bento-overlay"></div>
                </div>
                <div class="campus-bento-content campus-bento-content-row">
                    <div class="campus-bento-icon">
                        <img src="./pictures/computer-lab.svg" alt="">
                    </div>
                    <div class="campus-bento-text">
                        <h3>Computer Labs</h3>
                        <p>Fully equipped labs with the latest software and hardware for all your computing needs</p>
                    </div>
                </div>
            </div>

            <div class="campus-bento-item campus-bento-wide">
                <div class="campus-bento-image">
                    <img src="./pictures/feature.jpg" alt="Student Services">

                    <div class="campus-bento-overlay"></div>
                </div>
                <div class="campus-bento-content campus-bento-content-row">
                    <div class="campus-bento-icon">
                        <img src="./pictures/student-icon.svg" alt="">
                    </div>
                    <div class="campus-bento-text">
                        <h3>Student Services</h3>
                        <p>Comprehensive support including academic advising, career counseling, mental health services, and disability support to help you succeed.</p>
                    </div>
                    <div class="campus-bento-features">
                        <span class="campus-feature-tag">Counseling</span>
                        <span class="campus-feature-tag">Career Support</span>
                        <span class="campus-feature-tag">Advising</span>
                    </div>
                </div>
            </div>
        </div>



    </div>
</section>


<section id="map" class="map-section">
    <div class="map-container">
        <h2 class="section-title">Find Us</h2>
        <div class="map-wrapper">
            <div id="campus-map"></div>
        </div>
    </div>
</section>


<section class="cta-section">
    <div class="container">
        <h2 class="section-title">Ready to Begin Your Journey?</h2>
        <p style="color: var(--text-light); max-width: 600px; margin: 0 auto;">
            Join thousands of successful graduates who started their journey at Metropolitan College.
        </p>
        <?php if (!AuthController::isLoggedIn()): ?>
            <div class="cta-buttons">
                <a href="views/register.php" class="btn btn-primary">Register Now</a>
                <a href="views/login.php" class="btn btn-secondary">Sign In</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php

include INCLUDES_PATH . '/footer.php';
?>