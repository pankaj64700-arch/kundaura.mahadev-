<?php include 'includes/header.php'; ?>

<section id="heroCarousel" class="carousel slide carousel-fade temple-hero" data-bs-ride="carousel" data-bs-interval="6500" aria-label="Temple highlights">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Show welcome"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Show festivals"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Show temple information"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active">
            <div class="hero-slide scene-welcome">
                <div class="hero-art" aria-hidden="true">
                    <span class="temple-spire"></span>
                    <span class="temple-dome"></span>
                    <span class="temple-opening"></span>
                    <span class="temple-base"></span>
                </div>
                <div class="hero-copy">
                    <span class="hero-eyebrow">Welcome to the Mandir</span>
                    <h1>Kundaura Mahadev</h1>
                    <p>A place to pause, pray and find your way into the temple’s story and traditions.</p>
                    <a href="about.php" class="btn btn-warning">Discover the temple <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <div class="hero-slide scene-festival">
                <div class="hero-art" aria-hidden="true">
                    <span class="temple-spire"></span>
                    <span class="temple-dome"></span>
                    <span class="temple-opening"></span>
                    <span class="temple-base"></span>
                </div>
                <div class="hero-copy">
                    <span class="hero-eyebrow">Gather in devotion</span>
                    <h1>Traditions shared together</h1>
                    <p>Explore the celebrations, events and announcements connected with the Mandir.</p>
                    <a href="events.php" class="btn btn-warning">See temple events <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <div class="hero-slide scene-heritage">
                <div class="hero-art" aria-hidden="true">
                    <span class="temple-spire"></span>
                    <span class="temple-dome"></span>
                    <span class="temple-opening"></span>
                    <span class="temple-base"></span>
                </div>
                <div class="hero-copy">
                    <span class="hero-eyebrow">A living heritage</span>
                    <h1>Rooted in faith</h1>
                    <p>Learn about the place, the people and the practices that give the temple its meaning.</p>
                    <a href="history.php" class="btn btn-warning">Read the history <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Previous highlight">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Next highlight">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>
</section>

<section class="home-intro" aria-labelledby="welcome-heading">
    <div>
        <span class="section-kicker">Welcome, devotee</span>
        <h2 id="welcome-heading">A quieter corner of the day.</h2>
        <p>Find your way around the temple’s history, festivals and visitor information through a simple, welcoming guide.</p>
    </div>
    <div class="welcome-seal">May your visit bring a moment of peace.</div>
</section>

<section class="home-card-grid" aria-label="Explore Kundaura Mahadev Mandir">
    <a class="home-card" href="history.php">
        <span class="home-card-index">01 / THE PLACE</span>
        <h3>Temple history</h3>
        <p>Follow the story and milestones shared on the history page.</p>
        <span class="home-card-arrow" aria-hidden="true">↗</span>
    </a>
    <a class="home-card" href="events.php">
        <span class="home-card-index">02 / THE CALENDAR</span>
        <h3>Events &amp; festivals</h3>
        <p>Browse the listed celebrations and temple announcements.</p>
        <span class="home-card-arrow" aria-hidden="true">↗</span>
    </a>
    <a class="home-card" href="seva-booking.php">
        <span class="home-card-index">03 / VISITOR GUIDE</span>
        <h3>Seva information</h3>
        <p>See the example seva details and current booking information.</p>
        <span class="home-card-arrow" aria-hidden="true">↗</span>
    </a>
</section>

<?php include 'includes/footer.php'; ?>