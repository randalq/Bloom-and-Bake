<?php 
// Member : Shaden ALqahtani
// This is the PHP layout file.
// It is used to avoid repeating header and footer in every page.
// The goal is to keep the design consistent across all pages.

function renderHeader($title) {
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- 
    HEAD SECTION:
    This section defines the page settings.
    The goal is to control how the page appears in the browser.
    -->

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Dynamic title based on page -->
    <title><?= $title ?></title>
    <link rel="stylesheet" href="/src/assets/Style.css">

</head>

<body>

<!-- Navbar component included here to reuse it across all pages -->
<?php include '../components/Navbar.php'; ?>

<?php
}

function renderFooter() {
?>

<!-- 
FOOTER SECTION:
The goal is to show basic information such as:
- Copyright
- Branding
- Social media reference
appears at the bottom of every page.
-->

<footer>
    <p>&copy 2026 Bloom & Bake Gift Shop | Follow us on social media!</p>
</footer>

</body>
</html>

<?php
}
?>