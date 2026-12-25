<?php
$halaman = $_GET['page'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelompok7</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="kelompok7.css">
    <script src="jquery-4.1.0.min.js" type="text/javascript"></script>
    <script>
        $(document).ready(function() {
            $(".menu-load").click(function(e) {
                e.preventDefault();
                let file = $(this).attr("data-file");
                $("#content").hide();
                $("#content-load").show();
                // $("#content-load").empty();
                $("#content-load").load(file, function(response, status, xhr) {
                    if (status == "error") {
                        $("#content-load").html(
                            "Gagal dimuat : " + xhr.status + " " + xhr.statusText
                        );
                    }
                });
            });
            $(".nav-section").click(function(e) {
                e.preventDefault();
                let tujuan = $(this).attr("href");
                $("#content-load").hide();
                $("#content").show();
                $("html, body").scrollTop($(tujuan).offset().top);
            });
        });
    </script>
</head>

<body>
    <div class=" nav-kelompok7 color-1 nav-kelompok7-sm">
        <!-- bagian nizhar -->
        <div class="logo">
            <h2>KAVORA</h2>
        </div>
        <!-- <div class="kelompok7">
                <a href="kelompok7.php" class="nav-menu">Home</a>
                <a href="#about" class="nav-menu">About</a>
                <a href="#gallery" class="nav-menu">Gallery</a>
                <a href="kelompok7.php?page=produk" class="nav-menu">Produk</a>
                <a href="kelompok7.php?page=review" class="nav-menu">Review</a>
                <a href="#location" class="nav-menu">Location</a>
                <a href="kelompok7.php?page=contact" class="nav-menu">Contact</a>
            </div> -->
        <div class="kelompok7">
            <a href="#home" class="nav-menu nav-section">Home</a>
            <a href="#about" class="nav-menu nav-section">About</a>
            <a href="#gallery" class="nav-menu nav-section">Gallery</a>
            <a href="800.php" class="nav-menu menu-load" data-file="800.php">Produk</a>
            <a href="803.php" class="nav-menu menu-load" data-file="803.php">Review</a>
            <a href="#location" class="nav-menu nav-section">Location</a>
            <a href="804.php" class="nav-menu menu-load" data-file="804.php">Contact</a>
        </div>
    </div>
    <div id="content">
        <?php if ($halaman == 'home') { ?>
            <div class="landing-full-kelompok7 bg-0" id="home">
                <div class="hero color-2">
                    <div class="hero-text">
                        <h1>NO.1 COFFEE BRAND IN ASIA</h1>
                        <p>KAVORA : Nyalakan Harimu, Teguk Inspirasimu</p>
                        <p>Hidup bergerak cepat, dan harimu butuh dorongan yang tepat. KAVORA hadir untuk<br> menemani setiap langkah kreatif dan ambisiusmu dari pagi yang sibuk hingga malam penuh ide.</p>
                        <div class="hero-button">
                            <a href="" class="button-1">Produk Kami</a>
                            <a href="" class="button-1">Lokasi</a>
                        </div>
                    </div>
                    <img src="gambar/Kavora1 4per3.png" alt="GAMBAR BRAND" width="700" height="450">
                </div>
            </div>

            <div class="landing-full-kelompok7 about" id="about">
                <!-- bagian nizhar -->
                <div class="container-kelompok7 color-2 font-1">
                    <h1 class="text-1">ABOUT KAVORA</h1>
                    <img src="gambar/Kavora2.png" alt="gambar" width="1120" height="400" class="rounded">
                    <div class="about-text flex">
                        <h2 class="about-text">At Kavora, we believe great coffee is more than just a daily ritual. It's a moment to slow down, take a breath, and enjoy the little things.</h2>
                        <p class="justify-text">Inspired by nature and crafted with care, we bring together quality coffee beans, thoughtful brewing, and a passion for creating meaningful moments in every cup.
                            Whether it's the start of a busy morning or a quiet afternoon, Kavora is here to make your everyday coffee feel a little more special.
                            Rooted in nature. Brewed with purpose. Made for you.</p>
                    </div>
                </div>
            </div>

            <!-- <div class="landing-full produk" id="produk"> -->
            <!-- bagian nizhar -->
            <!-- <div class="container color-2 font-1">
            <h1 class="text-1">PRODUK KAMI</h1>
            <form action="kelompok7.php#produk" method="post"">
                 <div class=" produk-form">
                <div class="flex">
                    <input type="text" name="search800" placeholder="Telusuri produk lainnya">
                    <button type="submit">Search</button>
                </div>
        </div>
        </form>

        <div class="flex card-container">
            <div class="card">
                <img src="gambar/bijiarabika.jpg" alt="robusta" height="240px" width="240px">
                <h2>Arabika</h2>
                <p>Kopi dengan aroma harum dan cita rasa lembut.</p>
            </div>
            <div class="card">
                <img src="gambar/bijirobusta.jpg" alt="robusta" height="240px" width="240px">
                <h2>Robusta</h2>
                <p>Kopi dengan karakter rasa kuat dan pekat.</p>
            </div>
            <div class="card">
                <img src="gambar/bijiliberika.jpg" alt="robusta" height="240px" width="240px">
                <h2>Liberika</h2>
                <p>Kopi dengan karakter unik dan aroma khas.</p>
            </div>
        </div>
    </div>
    </div> -->

            <div class="landing-full-kelompok7 location" id="location">
                <!-- bagian nizhar -->
                <div class="container-kelompok7">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.2799546461424!2d110.80504429999999!3d-7.5444182!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a141e6090dc49%3A0x5dd0894249c2f99c!2sJl.%20Kutai%20Utara%20No.1%2C%20Sumber%2C%20Kec.%20Banjarsari%2C%20Kota%20Surakarta%2C%20Jawa%20Tengah%2057138!5e0!3m2!1sid!2sid!4v1793201279073!5m2!1sid!2sid"
                        width="1180" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    <div class="text-didalam font-1 color-2">
                        <h2>Lokasi Coffeeshop Kami</h2>
                        <p>Kami memiliki beberapa cabang yang tersebar di seluruh pulau di Indonesia, dan untuk cabang utama kami berada di kota Solo.</p>
                    </div>
                </div>
            </div>

            <div class="uts color-1" id="gallery">
                <div class="container-sm">
                    <div class="row g-4 align-items-center">
                        <div class="col-12 col-lg-3">
                            <h2>Pilihan Terbaik</h2>
                            <p>
                                Setiap biji kopi Kavora dipilih dengan teliti
                                untuk menghadirkan kualitas dan cita rasa
                                terbaik dalam setiap sajian.
                            </p>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="row g-3">
                                <div class="col-6 col-md-4 col-lg-3 gambar-kopi">
                                    <img src="gambar/bijiarabika.jpg"
                                        class="img-fluid w-100" alt="Arabika">
                                    <h2>Arabika</h2>
                                    <p>Kopi dengan aroma harum dan cita rasa lembut.</p>
                                </div>
                                <div class="col-6 col-md-4 col-lg-3 gambar-kopi">
                                    <img src="gambar/bijirobusta.jpg"
                                        class="img-fluid w-100" alt="Robusta">
                                    <h2>Robusta</h2>
                                    <p>Kopi dengan rasa kuat dan karakter yang khas.</p>
                                </div>
                                <div class="col-6 col-md-4 col-lg-3 gambar-kopi">
                                    <img src="gambar/bijiliberika.jpg"
                                        class="img-fluid w-100" alt="Liberika">
                                    <h2>Liberika</h2>
                                    <p>Kopi dengan aroma unik dan cita rasa istimewa.</p>
                                </div>
                                <div class="col-6 col-md-4 col-lg-3 gambar-kopi">
                                    <img src="gambar/bijiarabika.jpg"
                                        class="img-fluid w-100" alt="Excelsa">
                                    <h2>Excelsa</h2>
                                    <p>Kopi dengan perpaduan rasa asam dan fruity.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-3">
                            <h2>Kualitas Kavora</h2>
                            <p>
                                Kami mengutamakan kualitas biji kopi pilihan
                                dengan proses pengolahan yang diperhatikan
                                untuk menjaga aroma dan karakter alami kopi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        <?php } elseif ($halaman == 'produk') {
        ?>
            <?php include("800.php");
            ?>
        <?php } elseif ($halaman == 'review') {
        ?>
            <?php include("803.php");
            ?>
        <?php } elseif ($halaman == 'contact') {
        ?>
            <?php include("804.php");
            ?>
        <?php } ?>
    </div>
    <div id="content-load" style="display: none;"></div>

    <div class="footer-kelompok7 footer-kelompok7-sm" id="footer">
        <div class="footer-container font-1">
            <h1 class="footer-brand">KAVORA</h1>
            <div class="flex footer-grub">
                <div class="grub-menu">
                    <a href="" class="footer-menu">About KAVORA</a>
                    <a href="" class="footer-menu">Careers</a>
                    <a href="" class="footer-menu">Customer Care</a>
                    <a href="" class="footer-menu">Customer Care</a>
                    <a href="" class="footer-menu">Customer Care</a>
                </div>
                <div class="footer-form">
                    <p class="footer-text">Dapatkan kabar terbaru dari KAVORA</p>
                    <div class="flex">
                        <form action="kelompok7.php#footer" method="post">
                            <input type="email" name="email800" placeholder="Your email here">
                            <button type="submit">Subscribe</button>
                        </form>
                        <?php
                        include '800_ke2.php';
                        ?>
                    </div>
                </div>
            </div>
            <hr class="line">
            <p>© 2026 KAVORA. All rights reserved.</p>
        </div>
    </div>
</body>

</html>