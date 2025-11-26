<?php
$page_title = "Home";
$page_description = "Official website of the Institute of Economic Management and Sciences of Nigeria (IEMS-Nigeria), a premier professional body for economic management, research, policy development, training, and certifications.";
include "inc/header.php";
?>

<section class="hero-slider">
    <div class="hero-slide active" style="background-image:url('assests/img/hero-1.png');">
        <div class="hero-content">
            <h1>Driving Economic Management Excellence in Nigeria</h1>
            <p>IEMS-Nigeria promotes excellence in economic management, research, and policy development for sustainable growth.</p>
            <a href="about.php" class="btn primary">Learn More</a>
        </div>
    </div>
    <div class="hero-slide" style="background-image:url('assests/img/hero-2.png');">
        <div class="hero-content">
            <h1>Professional Training, Certification, and Research</h1>
            <p>Advance your career with specialized programmes and globally recognized certifications.</p>
            <a href="programmes.php" class="btn secondary">View Programmes</a>
        </div>
    </div>
    <div class="hero-slide" style="background-image:url('assests/img/hero-3.png');">
        <div class="hero-content">
            <h1>International African Economic Leadership & Technology Conference</h1>
            <p>Join leaders and experts on 26–27 March 2026 at Lagos Oriental Hotel, Victoria Island.</p>
            <a href="conference.php" class="btn primary">Conference Details</a>
        </div>
    </div>
    <div class="hero-dots" id="heroDots"></div>
</section>

<section class="info-cards-section">
    <div class="container">
        <div class="section-heading">
            <h2>Vision, Mission & Objectives</h2>
            <p>Discover the strategic direction and core mandate of IEMS-Nigeria.</p>
        </div>
        <div class="info-cards-grid">
            <article class="info-card">
                <div class="icon-circle">
                    <span class="icon-placeholder">👁</span>
                </div>
                <h3>Vision</h3>
                <p>To be a world-class professional body, recognized for excellence in economic management, research, and policy development, and for contributions to Nigeria's economic growth and development.</p>
            </article>
            <article class="info-card">
                <div class="icon-circle">
                    <span class="icon-placeholder">🎯</span>
                </div>
                <h3>Mission</h3>
                <p>To promote excellence in economic management, research, and policy development, and to foster a community of professionals dedicated to driving economic growth and development.</p>
            </article>
            <article class="info-card">
                <div class="icon-circle">
                    <span class="icon-placeholder">📊</span>
                </div>
                <h3>Core Objectives</h3>
                <ul class="mini-list">
                    <li>Promote economic management excellence.</li>
                    <li>Provide training, education, and certification.</li>
                    <li>Conduct research and policy development.</li>
                    <li>Foster networking and collaboration.</li>
                    <li>Advocate for growth and stability.</li>
                </ul>
            </article>
        </div>
    </div>
</section>

<section class="ratings-section">
    <div class="container ratings-inner">
        <div class="ratings-text">
            <h2>Trusted Economic Management Community</h2>
            <p>IEMS-Nigeria brings together fellows, members, associates, and students dedicated to professional excellence and impactful economic leadership.</p>
            <div class="rating-badges">
                <div class="rating-badge">
                    <span class="rating-score">100%</span>
                    <span class="rating-label">Stakeholder Satisfaction</span>
                </div>
                <div class="rating-badge">
                    <span class="rating-score">100%</span>
                    <span class="rating-label">Professionals Reached</span>
                </div>
                <div class="rating-badge">
                    <span class="rating-score">100%</span>
                    <span class="rating-label">Strategic Partners</span>
                </div>
            </div>
        </div>
        <div class="ratings-cards">
            <div class="rating-card">
                <div class="icon-circle small">
                    <span class="icon-placeholder">🏛</span>
                </div>
                <h3>Governance</h3>
                <p>Led by a National Council comprising the President, Vice President, Secretary, Treasurer, and Council Members providing strategic direction.</p>
            </div>
            <div class="rating-card">
                <div class="icon-circle small">
                    <span class="icon-placeholder">🧠</span>
                </div>
                <h3>Technical Committees</h3>
                <p>Specialized committees on research, training, membership development, and publications advancing economic policy and practice.</p>
            </div>
            <div class="rating-card">
                <div class="icon-circle small">
                    <span class="icon-placeholder">🤝</span>
                </div>
                <h3>Professional Network</h3>
                <p>A vibrant platform for collaboration among economists, policy experts, researchers, and development practitioners.</p>
            </div>
        </div>
    </div>
</section>

<section class="latest-info-slider">
    <div class="container">
        <div class="section-heading">
            <h2>Latest Information & Highlights</h2>
        </div>
        <div class="info-slider" id="infoSlider">
            <article class="info-slide active">
                <h3>International African Economic Leadership & Technology Development Conference 2026</h3>
                <p>Date: 26–27 March 2026 | Venue: Lagos Oriental Hotel, Victoria Island, Lagos, Nigeria.</p>
                <a href="conference.php" class="text-link">View Conference Details →</a>
            </article>
            <article class="info-slide">
                <h3>Induction & Certification Programme</h3>
                <p>Featuring CIEM-USA, CICMEC-USA, and CIIT-USA with Fellow, Member, Associate, and Graduate categories.</p>
                <a href="membership.php" class="text-link">Explore Membership →</a>
            </article>
            <article class="info-slide">
                <h3>Honorary Doctorate Degree Awards</h3>
                <p>In partnership with Royal American University, International American University Los Angeles, and University of America Curacao.</p>
                <a href="awards.php" class="text-link">Learn about Honorary Awards →</a>
            </article>
        </div>
        <div class="info-slider-controls">
            <button class="slider-btn" data-direction="prev">Prev</button>
            <button class="slider-btn" data-direction="next">Next</button>
        </div>
    </div>
</section>
<script src="assests/js/main.js"></script>
<?php include "inc/footer.php"; ?>
