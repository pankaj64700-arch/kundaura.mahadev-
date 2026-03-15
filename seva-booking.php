<?php include 'includes/header.php'; ?>

<!-- Page Banner -->
<section class="bg-warning text-dark text-center py-5">
    <div class="container">
        <h1>Book a Seva</h1>
        <p class="lead">Participate in Divine Rituals & Offerings</p>
    </div>
</section>

<!-- Seva List Section -->
<section class="container py-5">
    <h2 class="text-center mb-5">Available Sevas</h2>

    <div class="row">

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm text-center p-3">
                <h5>Morning Aarti Seva</h5>
                <p>Time: 6:00 AM</p>
                <p><strong>Donation:</strong> ₹501</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm text-center p-3">
                <h5>Evening Aarti Seva</h5>
                <p>Time: 7:00 PM</p>
                <p><strong>Donation:</strong> ₹701</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm text-center p-3">
                <h5>Special Festival Seva</h5>
                <p>Festival Days</p>
                <p><strong>Donation:</strong> ₹1100</p>
            </div>
        </div>

    </div>
</section>

<!-- Booking Form -->
<section class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-4">Seva Booking Form</h2>

        <div class="row justify-content-center">
            <div class="col-md-8">

                <form action="#" method="POST">

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Seva</label>
                        <select class="form-select" required>
                            <option value="">-- Select Seva --</option>
                            <option>Morning Aarti</option>
                            <option>Evening Aarti</option>
                            <option>Special Festival Seva</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preferred Date</label>
                        <input type="date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Additional Notes (Optional)</label>
                        <textarea class="form-control" rows="3"></textarea>
                    </div>

                    <button type="submit" class="btn btn-warning w-100">
                        Submit Booking Request
                    </button>

                </form>

            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>