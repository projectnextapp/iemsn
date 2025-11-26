<?php
$page_title = "Contact";
$page_description = "Contact the Institute of Economic Management and Sciences of Nigeria (IEMS-Nigeria) for membership, programmes, conference, and partnership enquiries.";
include "inc/header.php";
?>

<section class="page-hero">
    <div class="container">
        <h1>Contact IEMS-Nigeria</h1>
        <p>Reach out for enquiries on membership, programmes, conferences, and partnerships.</p>
    </div>
</section>

<section class="two-column-section">
    <div class="container two-col">
        <div>
            <h2>Contact Details</h2>
            <p>Institute of Economic Management and Sciences of Nigeria (IEMS-Nigeria)</p>
            <p>Address: 2nd Floor Left Wing, Katoka Building, KM 24 Lagos, Badagry Expressway, Mebamu, Lagos, Nigeria<br>
               Phone: 09060479339<br>
               Email: info@iesn.org</p>
            <p>For induction and certification programme enquiries, please also contact the respective partner institutes via their official channels.</p>
        </div>
        <div>
            <h2>Send a Message</h2>
            <form class="contact-form" method="post" action="contact.php">
                <div class="form-row">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-row">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-row">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject">
                </div>
                <div class="form-row">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn primary">Submit</button>
            </form>

            <?php
            // Very simple handling (replace with proper mail or DB in production)
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                echo '<p class="form-success">Thank you for contacting IEMS-Nigeria. Your message has been received.</p>';
            }
            ?>
        </div>
    </div>
</section>
<script src="assests/js/main.js"></script>
<?php include "inc/footer.php"; ?>
