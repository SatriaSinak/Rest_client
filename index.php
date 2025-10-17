<?php
//load config.php
include("config.php");
 
//untuk api_key newsapi.org
$api_key="f65bec4530a249dcb098a252419b2acf";
 
//url api untuk ambil berita headline di Indonesia
$url="https://newsapi.org/v2/top-headlines?country=us&apiKey=".$api_key;
 
//menyimpan hasil dalam variabel
$data=http_request_get($url);
 
//konversi data json ke array
$hasil=json_decode($data,true);
 
?>
<!DOCTYPE html>
<html>
<head>
    <title>NewsPortal - Berita Terkini</title>
    <!-- CSS Bootstrap -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        .custom-navbar {
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
            box-shadow: 0 4px 20px rgba(116, 185, 255, 0.2);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }
        
        .custom-navbar:hover {
            box-shadow: 0 6px 30px rgba(116, 185, 255, 0.3);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #fff !important;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .navbar-brand:hover {
            transform: translateY(-2px);
            text-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }
        
        .brand-text {
            background: linear-gradient(45deg, #fff, #f0f0f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            padding: 0.75rem 1rem !important;
            margin: 0 0.25rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .nav-link:hover::before {
            left: 100%;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-2px);
            color: #fff !important;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: #fff !important;
            font-weight: 600;
        }
        
        .navbar-toggler {
            border: none;
            padding: 0.5rem;
        }
        
        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.2rem rgba(255,255,255,0.25);
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='m4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        .fas {
            font-size: 0.9rem;
        }
        
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: rgba(0,0,0,0.1);
                margin-top: 1rem;
                padding: 1rem;
                border-radius: 10px;
                backdrop-filter: blur(10px);
            }
        }
        
        /* Animasi loading untuk navbar */
        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .custom-navbar {
            animation: slideDown 0.6s ease-out;
        }
        
        /* Efek glow pada brand */
        .navbar-brand:hover .fas {
            animation: pulse 1.5s infinite;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }
        
        /* Animasi khusus untuk menu Berita */
        .news-animation {
            position: relative;
            overflow: hidden;
        }
        
        .news-animation::after {
            content: '📰';
            position: absolute;
            right: -30px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.2rem;
            opacity: 0;
            transition: all 0.4s ease;
        }
        
        .news-animation:hover::after {
            right: 10px;
            opacity: 1;
            animation: bounceIn 0.6s ease-out;
        }
        
        @keyframes bounceIn {
            0% {
                transform: translateY(-50%) scale(0.3);
                opacity: 0;
            }
            50% {
                transform: translateY(-50%) scale(1.1);
                opacity: 1;
            }
            100% {
                transform: translateY(-50%) scale(1);
                opacity: 1;
            }
        }
        
        /* Animasi icon koran berputar */
        .news-animation .fas {
            transition: all 0.3s ease;
        }
        
        .news-animation:hover .fas {
            animation: newspaperSpin 0.8s ease-in-out;
        }
        
        @keyframes newspaperSpin {
            0% {
                transform: rotate(0deg);
            }
            25% {
                transform: rotate(-10deg) scale(1.1);
            }
            50% {
                transform: rotate(0deg) scale(1.2);
            }
            75% {
                transform: rotate(10deg) scale(1.1);
            }
            100% {
                transform: rotate(0deg) scale(1);
            }
        }
        
        /* Efek glow khusus untuk menu berita */
        .news-animation:hover {
            background: rgba(255,255,255,0.25) !important;
            box-shadow: 0 0 20px rgba(116, 185, 255, 0.5);
            transform: translateY(-3px) scale(1.05);
        }
        
        /* Animasi text bergerak */
        .news-animation:hover {
            animation: textShake 0.5s ease-in-out;
        }
        
        @keyframes textShake {
            0%, 100% {
                transform: translateX(0);
            }
            25% {
                transform: translateX(-2px);
            }
            75% {
                transform: translateX(2px);
            }
        }
        
        /* Animasi khusus untuk menu Home */
        .home-animation {
            position: relative;
            overflow: hidden;
        }
        
        .home-animation::after {
            content: '🏠';
            position: absolute;
            right: -30px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.2rem;
            opacity: 0;
            transition: all 0.4s ease;
        }
        
        .home-animation:hover::after {
            right: 10px;
            opacity: 1;
            animation: homeBounce 0.6s ease-out;
        }
        
        @keyframes homeBounce {
            0% {
                transform: translateY(-50%) scale(0.3);
                opacity: 0;
            }
            50% {
                transform: translateY(-50%) scale(1.2);
                opacity: 1;
            }
            100% {
                transform: translateY(-50%) scale(1);
                opacity: 1;
            }
        }
        
        .home-animation:hover .fas {
            animation: homeIcon 0.8s ease-in-out;
        }
        
        @keyframes homeIcon {
            0% {
                transform: rotate(0deg) scale(1);
            }
            25% {
                transform: rotate(-5deg) scale(1.1);
            }
            50% {
                transform: rotate(0deg) scale(1.2);
            }
            75% {
                transform: rotate(5deg) scale(1.1);
            }
            100% {
                transform: rotate(0deg) scale(1);
            }
        }
        
        .home-animation:hover {
            background: rgba(255,255,255,0.25) !important;
            box-shadow: 0 0 20px rgba(116, 185, 255, 0.5);
            transform: translateY(-3px) scale(1.05);
            animation: homeShake 0.5s ease-in-out;
        }
        
        @keyframes homeShake {
            0%, 100% {
                transform: translateY(-3px) scale(1.05) translateX(0);
            }
            25% {
                transform: translateY(-3px) scale(1.05) translateX(-1px);
            }
            75% {
                transform: translateY(-3px) scale(1.05) translateX(1px);
            }
        }
        
        /* Animasi khusus untuk menu Tentang */
        .about-animation {
            position: relative;
            overflow: hidden;
        }
        
        .about-animation::after {
            content: 'ℹ️';
            position: absolute;
            right: -30px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.2rem;
            opacity: 0;
            transition: all 0.4s ease;
        }
        
        .about-animation:hover::after {
            right: 10px;
            opacity: 1;
            animation: aboutSpin 0.6s ease-out;
        }
        
        @keyframes aboutSpin {
            0% {
                transform: translateY(-50%) scale(0.3) rotate(0deg);
                opacity: 0;
            }
            50% {
                transform: translateY(-50%) scale(1.2) rotate(180deg);
                opacity: 1;
            }
            100% {
                transform: translateY(-50%) scale(1) rotate(360deg);
                opacity: 1;
            }
        }
        
        .about-animation:hover .fas {
            animation: aboutIcon 0.8s ease-in-out;
        }
        
        @keyframes aboutIcon {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }
        
        .about-animation:hover {
            background: rgba(255,255,255,0.25) !important;
            box-shadow: 0 0 20px rgba(116, 185, 255, 0.5);
            transform: translateY(-3px) scale(1.05);
            animation: aboutFloat 0.8s ease-in-out infinite;
        }
        
        @keyframes aboutFloat {
            0%, 100% {
                transform: translateY(-3px) scale(1.05);
            }
            50% {
                transform: translateY(-5px) scale(1.08);
            }
        }
        
        /* Animasi khusus untuk menu Kontak */
        .contact-animation {
            position: relative;
            overflow: hidden;
        }
        
        .contact-animation::after {
            content: '📧';
            position: absolute;
            right: -30px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.2rem;
            opacity: 0;
            transition: all 0.4s ease;
        }
        
        .contact-animation:hover::after {
            right: 10px;
            opacity: 1;
            animation: contactWave 0.6s ease-out;
        }
        
        @keyframes contactWave {
            0% {
                transform: translateY(-50%) scale(0.3);
                opacity: 0;
            }
            25% {
                transform: translateY(-60%) scale(1.1);
                opacity: 1;
            }
            50% {
                transform: translateY(-40%) scale(1.2);
                opacity: 1;
            }
            75% {
                transform: translateY(-55%) scale(1.1);
                opacity: 1;
            }
            100% {
                transform: translateY(-50%) scale(1);
                opacity: 1;
            }
        }
        
        .contact-animation:hover .fas {
            animation: contactIcon 0.8s ease-in-out;
        }
        
        @keyframes contactIcon {
            0% {
                transform: scale(1);
            }
            25% {
                transform: scale(1.1) rotate(-5deg);
            }
            50% {
                transform: scale(1.2) rotate(0deg);
            }
            75% {
                transform: scale(1.1) rotate(5deg);
            }
            100% {
                transform: scale(1) rotate(0deg);
            }
        }
        
        .contact-animation:hover {
            background: rgba(255,255,255,0.25) !important;
            box-shadow: 0 0 20px rgba(116, 185, 255, 0.5);
            transform: translateY(-3px) scale(1.05);
            animation: contactPulse 0.6s ease-in-out;
        }
        
        @keyframes contactPulse {
            0%, 100% {
                transform: translateY(-3px) scale(1.05);
            }
            50% {
                transform: translateY(-3px) scale(1.08);
            }
        }
    </style>
</head>
<body>
 
<!-- navbar -->
<nav class="navbar fixed-top navbar-expand-lg navbar-dark custom-navbar">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <i class="fas fa-newspaper me-2"></i>
      <span class="brand-text">BERITA TERKINI</span>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link home-animation" href="#">
            <i class="fas fa-home me-1"></i>Home
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link news-animation" href="#">
            <i class="fas fa-newspaper me-1"></i>Berita
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link about-animation" href="#">
            <i class="fas fa-info-circle me-1"></i>Tentang
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link contact-animation" href="#">
            <i class="fas fa-envelope me-1"></i>Kontak
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<!-- navbar -->
<div class="container" style="margin-top: 90px;">
    <div class="row">
 
<!-- looping hasil data di array article -->
<?php foreach ($hasil['articles'] as $row) { ?>
 
        <div class="col-md" style="margin-top: 10px; margin-bottom: 10px;">
            <div class="card" style="width: 18rem;">
              <img src="<?php echo $row['urlToImage']; ?>" class="card-img-top" height="180px">
              <div class="card-body">
                <p class="card-text"><i>Oleh <?php echo $row['author']; ?></i> ~ <?php echo $row['title']; ?></p>
                <p class="text-right"><a href="<?php echo $row['urlToImage']; ?>" target="_blank">Selengkapnya..</a></p>
              </div>
            </div>
        </div>
 
<?php } ?>
 
    </div>
</div>
 
<!-- JS Bootstrap -->
<script src="js/jquery-3.4.1.slim.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>