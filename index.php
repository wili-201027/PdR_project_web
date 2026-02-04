<?php
session_start();
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Protegir pàgines que requereixen autenticació
if ($page === 'profile' && !isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroJobs — Troba la teva feina ideal</title>
    <meta name="description" content="La millor plataforma d'ofertes de treball a Catalunya. Connectem talent amb oportunitats professionals.">
    <meta name="keywords" content="feina catalunya, ofertes treball, borsa treball, portal feina, cercar feina">
    <meta name="author" content="AgroJobs">

    <meta property="og:title" content="AgroJobs — Troba la teva feina ideal">
    <meta property="og:description" content="La millor plataforma d'ofertes de treball a Catalunya. Connectem talent amb oportunitats professionals.">
    <meta property="og:type" content="website">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'components/navbar.php'; ?>
    
    <main class="content">
        <?php
        $allowed_pages = ['home', 'about', 'contact', 'login', 'profile', 'logout', 'download'];
        if (in_array($page, $allowed_pages)) {
            include "pages/" . $page . ".php";
        } else {
            include "pages/home.php";
        }
        ?>
    </main>

    <?php include 'components/footer.php'; ?>
</body>
</html>
