<?php include 'includes/header.php'; ?>

<!-- Page Banner -->
<section class="bg-warning text-dark text-center py-5">
    <div class="container">
        <h1>Temple Gallery</h1>
        <p class="lead">Moments of Devotion & Celebration</p>
    </div>
</section>

<!-- Gallery Filter Buttons -->
<section class="container py-4 text-center">
    <button class="btn btn-outline-dark m-2 filter-btn" data-filter="all">All</button>
    <button class="btn btn-outline-dark m-2 filter-btn" data-filter="festival">Festivals</button>
    <button class="btn btn-outline-dark m-2 filter-btn" data-filter="aarti">Aarti</button>
    <button class="btn btn-outline-dark m-2 filter-btn" data-filter="temple">Temple</button>
</section>

<!-- Gallery Grid -->
<section class="container pb-5">
    <div class="row" id="gallery">

        <!-- Festival Images -->
        <div class="col-md-4 mb-4 gallery-item festival">
            <img src="assets/images/kundaura-mahadev-courtyard.jpg" class="img-fluid rounded shadow" alt="Temple beneath the trees at Kundaura">
        </div>

        <div class="col-md-4 mb-4 gallery-item festival">
            <img src="assets/images/kundaura-temple-festival.jpg" class="img-fluid rounded shadow" alt="Wide view of the temple grounds during a gathering">
        </div>

        <!-- Aarti Images -->
        <div class="col-md-4 mb-4 gallery-item aarti">
            <img src="assets/images/kundaura-night-aarti.jpg" class="img-fluid rounded shadow" alt="Temple lit at night">
        </div>

        <div class="col-md-4 mb-4 gallery-item aarti">
            <img src="assets/images/devotees-at-kundaura.jpg" class="img-fluid rounded shadow" alt="Devotees at Kundaura Mahadev Temple">
        </div>

        <!-- Temple Images -->
        <div class="col-md-4 mb-4 gallery-item temple">
            <img src="assets/images/kundaura-temple-front.jpg" class="img-fluid rounded shadow" alt="Front view of Kundaura Mahadev Temple">
        </div>

        <div class="col-md-4 mb-4 gallery-item temple">
            <img src="assets/images/kundaura-temple-sunset.jpg" class="img-fluid rounded shadow" alt="Temple beside the pond at sunset">
        </div>

    </div>
</section>

<!-- Simple Filter Script -->
<script>
document.querySelectorAll(".filter-btn").forEach(button => {
    button.addEventListener("click", function() {
        let filter = this.getAttribute("data-filter");
        document.querySelectorAll(".gallery-item").forEach(item => {
            if (filter === "all") {
                item.style.display = "block";
            } else {
                item.style.display = item.classList.contains(filter) ? "block" : "none";
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>