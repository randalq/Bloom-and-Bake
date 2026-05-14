<!-- Member: Shaden Alqahtani -->
<!-- CONTACT PAGE: -->
<!-- Allows users to contact via email or WhatsApp directly. -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="../assets/Style.css">
</head>

<body>

<?php include '../components/Header.php'; ?>

    <main class="contact-page">
        <h2> Contact Us </h2>
        <p> Feel free to reach out to us anytime :) </p>

        <!-- EMAIL -->
        <div class="contact-item">

            <a href="mailto:Bloom&Bake@gmail.com">Bloom&Bake@gmail.com</a>
        </div>

        <!-- WHATSAPP -->
        <div class="contact-item">

            <a href="https://wa.me/966548929263" target="_blank">
            Chat with us on WhatsApp
        </a>
        </div>

        <!-- SOCIAL-->
        <div class="contact-item">

            <a href="https://instagram.com/" target="_blank">Instagram</a>
        </div>

        <!-- 
        Map :
        goal is to show the store location.
        - Static map for now (will be replaced later with real map using )
        -->

        <!-- 
Map :
goal is to show the store location.
- Displays real Google map
- Allows users to view and navigate location
-->

<section class="map-section">
    <h3>Our Location</h3>

    <!-- Google Map -->
    <iframe 
        src="https://www.google.com/maps?q=Alkhobar,+Saudi+Arabia&output=embed"
        width="100%" 
        height="300" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy">
    </iframe>

    <p>📍 Alkhobar, Saudi Arabia</p>
</section>
    </main>

    <?php include '../components/Footer.php'; ?>

</body>

</html>