<?php include 'includes/header.php'; ?>

<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000" aria-label="Temple highlights">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <div class="hero-slide" style="background-image: url('assets/images/kundaura1.jpg'); height: 400px; background-size: cover; background-position: center;">
                <div class="overlay">
                    <h1>Welcome to Kundaura Temple</h1>
                    <p>Experience Divine Peace and Spiritual Blessings</p>
                    <a href="about.php" class="btn btn-warning">About the Temple</a>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <div class="hero-slide" style="background-image: url('assets/images/kundaura2.jpg'); height: 400px; background-size: cover; background-position: center;">
                <div class="overlay">
                    <h1>Join Our Sacred Festivals</h1>
                    <p>Find information about temple events and celebrations.</p>
                    <a href="events.php" class="btn btn-warning">View Events</a>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <div class="hero-slide" style="background-image: url('assets/images/kundaura3.jpg'); height: 400px; background-size: cover; background-position: center;">
                <div class="overlay">
                    <h1>Support Temple Activities</h1>
                    <p>Online donation processing is not available on this site yet.</p>
                    <a href="donate.php" class="btn btn-warning">Donation Information</a>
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
</div>

<?php include 'includes/footer.php'; ?>
