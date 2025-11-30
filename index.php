<?php include 'includes/style.php';

?>

<body>
<?php  
include 'includes/header.php';
include 'includes/sidebar.php';
?>

  

  <main id="main" class="main">
<?php
$page = $_GET['page'] ?? 'dashboard';

switch ($page) {
    case 'tokyo':
        include __DIR__ . '/module/tokyo.php';
        break;
        case 'paris':
        include __DIR__ . '/module/paris.php';
        break;
        case 'london':
        include __DIR__ . '/module/london.php';
        break;
    case 'dashboard':
    default:
        include __DIR__ . '/module/dashboard.php';
        break;
}
?>

  </main><!-- End #main -->
<?php
include 'includes/footer.php';
?>