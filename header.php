<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="CSS/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/styles.css">
    <script src="script/script.js"></script>
    <link rel="icon" type="image/png" href="img/logo1.png">
    <title>LS FIRE SERVICES</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        .navbar-brand img {
            width: 45px;
            margin-right: 8px;
        }

        .navbar-toggler {
            border: none;
            outline: none;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3E%3Cpath stroke='white' stroke-width='2' stroke-linecap='round' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background:#000;">
    <div class="container-fluid">

        <a class="navbar-brand" href="#">
            <img src="img/logo1.png" alt="Company Logo">
            FIRE SERVICES
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar">
    <i class="fa fa-bars" style="font-size:28px; color:white;"></i>
</button>


        <div class="collapse navbar-collapse justify-content-end d-none d-lg-flex">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Status</a></li>
                <li class="nav-item"><a class="nav-link" href="#">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Why</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Expertise</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Arrival</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Testimonials</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
            </ul>
        </div>

    </div>
</nav>

<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Quick Links</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Status</a></li>
            <li class="nav-item"><a class="nav-link" href="#">About</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Why</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Expertise</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Arrival</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Services</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Testimonials</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
        </ul>
    </div>
</div>


<section class="hero-section" style="padding-top:150px; text-align:center;">
    <h1 style="color:#ccc;">We Provide <span>Smart Fire Safety Solutions</span></h1>

    <div class="animated-text-container">
        <h2 id="animated-text" class="animated-text animate__animated animate__fadeInUp"></h2>
    </div>

    <p style="color:white">
        We provide comprehensive safety and surveillance solutions, ensuring the protection 
        of your home and business with state-of-the-art technology and reliable service.
    </p>

    <a href="#contact" class="btn-3d">Contact</a>
</section>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const texts = ["Fire Alarm", "Extinguisher Refill", "CCTV"];
    let index = 0;
    const animatedTextElement = document.getElementById('animated-text');

    function animateText() {
        animatedTextElement.classList.remove('animate__fadeInUp', 'animate__fadeOutDown');

        void animatedTextElement.offsetWidth;

        animatedTextElement.classList.add('animate__fadeInUp');
        animatedTextElement.textContent = texts[index];

        setTimeout(() => {
            animatedTextElement.classList.remove('animate__fadeInUp');
            animatedTextElement.classList.add('animate__fadeOutDown');
        }, 4000);

        setTimeout(() => {
            index = (index + 1) % texts.length;
            animateText();
        }, 5000);
    }

    animateText();
});
</script>

</body>
</html>
