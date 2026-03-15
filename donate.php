<?php include 'includes/header.php'; ?>

<!-- Page Banner -->
<section class="bg-warning text-dark text-center py-5">
    <div class="container">
        <h1>Support Kundaura Temple</h1>
        <p class="lead">Your generous contribution helps maintain temple activities</p>
    </div>
</section>

<!-- Donation Section -->
<section class="container py-5">
    <div class="row">

        <!-- Donation Information -->
        <div class="col-md-6 mb-4">
            <h3>Why Donate?</h3>
            <p>
                Your donation helps in:
            </p>
            <ul>
                <li>Daily पूजा एवं आरती</li>
                <li>Temple maintenance</li>
                <li>Festival organization</li>
                <li>Community welfare activities</li>
            </ul>

            <div class="alert alert-success mt-4">
                All donations are secure and encrypted.
            </div>
        </div>

        <!-- Donation Form -->
        <div class="col-md-6">
            <h3>Make a Donation</h3>

            <form action="create-order.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>

                <!-- Quick Amount Buttons -->
                <label class="form-label">Select Amount</label>
                <div class="mb-3">
                    <button type="button" class="btn btn-outline-warning m-1 amount-btn" data-amount="101">₹101</button>
                    <button type="button" class="btn btn-outline-warning m-1 amount-btn" data-amount="501">₹501</button>
                    <button type="button" class="btn btn-outline-warning m-1 amount-btn" data-amount="1100">₹1100</button>
                    <button type="button" class="btn btn-outline-warning m-1 amount-btn" data-amount="2100">₹2100</button>
                </div>

                <div class="mb-3">
                    <label class="form-label">Custom Amount (₹)</label>
                    <input type="number" name="amount" id="amount" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Purpose (Optional)</label>
                    <input type="text" name="purpose" class="form-control">
                </div>

                <button type="submit" class="btn btn-warning w-100">
                    Proceed to Payment
                </button>

            </form>
        </div>

    </div>
</section>

<!-- Script to Auto Fill Amount -->
<script>
document.querySelectorAll(".amount-btn").forEach(button => {
    button.addEventListener("click", function() {
        document.getElementById("amount").value = this.dataset.amount;
    });
});
</script>

<?php include 'includes/footer.php'; ?>