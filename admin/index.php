<!DOCTYPE html>
<html lang="en">

<?php include('partials/head.php') ?>

<body>
    <div class="admin-shell">
        <!-- Sidebar Start -->
        <?php include('components/sidebar.php') ?>
        <!-- Sidebar End -->

        <div class="admin-main">
            <!-- Header Start -->
            <?php include('components/header.php') ?>
            <!-- Header End -->

            <main class="dashboard-content">
                <?php
                $page = isset($_GET['page']) ? $_GET['page'] : "dashboard";
                // Fungsinya untuk mengubah halaman inti admin
                switch ($page) {
                    // untuk menamai halaman yang mau diarahkan
                    // Dashboard 
                    case 'dashboard':
                        // halaman yang dibuka
                        include 'pages/dashboard.php';
                        // menahan unlimited looping
                        break;
                    // About Page
                    case 'about':
                        include 'pages/about/about.php';
                        break;
                    case 'about-tambah':
                        include 'pages/about/tambah.php';
                        break;

                    // Hero Page
                    case 'hero':
                        include 'pages/hero/hero.php';
                        break;

                    // Portfolio Page
                    case 'portfolio':
                        include 'pages/portfolio/portfolio.php';
                        break;

                    // Contact Page
                    case 'contact':
                        include 'pages/contact/contact.php';
                        break;
                }
                ?>
            </main>

            <!-- Footer Start -->
            <?php include('components/footer.php') ?>
            <!-- Footer End -->
        </div>
    </div>

    <!-- Script Start -->
    <?php include('partials/script.php') ?>
    <!-- Script End -->
</body>

</html>