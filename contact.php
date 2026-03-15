<?php include 'includes/header.php'; ?>

<!-- Page Banner -->
<section class="bg-warning text-dark text-center py-5">
    <div class="container">
        <h1>Contact Us</h1>
        <p class="lead">We are here to assist you</p>
    </div>
</section>

<!-- Contact Section -->
<section class="container py-5">
    <div class="row">

        <!-- Contact Form -->
        <div class="col-md-6 mb-4">
            <h3>Send Us a Message</h3>
            <form action="process-contact.php" method="POST">
                
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" rows="4" class="form-control" required></textarea>
                </div>

                <button type="submit" class="btn btn-warning">Send Message</button>

            </form>
        </div>

        <!-- Contact Information -->
        <div class="col-md-6">
            <h3>Temple Information</h3>

            <p><strong>Address:</strong><br>
            Kundaura Village,<br>
            Uttar Pradesh, India</p>

            <p><strong>Phone:</strong><br>
            +91-9876543210</p>

            <p><strong>Email:</strong><br>
            info@kundauratemple.in</p>

            <p><strong>Temple Timings:</strong><br>
            Morning: 5:00 AM - 12:00 PM<br>
            Evening: 4:00 PM - 9:00 PM</p>
        </div>

    </div>
</section>

<!-- Google Map Section -->
<section class="container pb-5">
    <h3 class="text-center mb-4">Find Us on Map</h3>
    <div class="ratio ratio-16x9">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3602.608796311852!2d82.27732497539012!3d25.451339277548158!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398ffe2278c1d5c5%3A0x3fd8468e0c1776cb!2sKundaura%20Mahadev!5e0!3m2!1sen!2sin!4v1771706408823!5m2!1sen!2sin"
             width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</section>

<?php include 'includes/footer.php'; ?>