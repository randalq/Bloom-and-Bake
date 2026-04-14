<?php
// Member: Shaden Alqahtani
// CONTACT PAGE:
// Allows users to contact via email or WhatsApp directly.

include '../layouts/MainLayout.php';
renderHeader("Contact");
?>

<main>
    <h2> Contact Us </h2>
    <p> Feel free to reach out to us anytime :) </p>

    <!-- EMAIL -->
    <div class="contact-item">
        <span>📧</span>
        <a href="mailto:Bloom&Bake@gmail.com">Bloom&Bake@gmail.com</a>
    </div>

    <!-- WHATSAPP -->
    <div class="contact-item">
        <span>💬</span>
        <a href="https://wa.me/966548929263" target="_blank">
            Chat with us on WhatsApp
        </a>
    </div>

    <!-- SOCIAL -->
    <div class="contact-item">
        <span>📷</span>
        <a href="https://instagram.com/" target="_blank">Instagram</a>
    </div>

</main>

<?php renderFooter(); ?>