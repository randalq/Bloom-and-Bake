<?php
// Member: Shaden Alqahtani
// CONTACT PAGE:
// Allows users to reach out.

include '../layouts/MainLayout.php';
renderHeader("Contact");
?>

<main>
    <h2>Contact Us</h2>
<!--اضيف روابط تودي لصفحه الايميل والواتس --> 
    <form>
        <label>Name:Bloom</label><br>
        <input type="text"><br><br>

        <label>Email: </label><br>
        <input type="email"><br><br>

        <label>Message:</label><br>
        <textarea></textarea><br><br>

        <button type="submit">Send</button>
    </form>
</main>

<?php renderFooter(); ?>