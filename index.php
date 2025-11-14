<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Golujee Capital </title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="./logo1.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

   
</head>

<body>

    <div id="particles-js"></div>

    <div class="logo-container">
        <img id="main-logo" src="./invest.png" alt="Golujee Capital Logo">
        <div class="headings-container">
            <h1 class="anim-text">GOLUJEE CAPITAL</h1>
            <h3 class="anim-text wave-text">
                <span>Y</span><span>o</span><span>u</span><span>r</span><span>&nbsp;</span><span>F</span><span>u</span><span>t</span><span>u</span><span>r</span><span>e</span><span>,</span><span>&nbsp;</span><span>S</span><span>e</span><span>c</span><span>u</span><span>r</span><span>e</span><span>d</span><span>.</span>
            </h3>
        </div>
    </div>

    <main class="container my-5">
        <section class="row align-items-center content-block gy-4">
            <div class="col-md-6">
                <div class="content-image">
                    <img src="https://d.villagemart.shop//public/Images/funds7.jpg" alt="Mutual Funds Graph Visualization">
                </div>
            </div>
            <div class="col-md-6">
                <div class="content-text">
                    <h2>What are Mutual Funds?</h2>
                    <ul>
                        <li>A mutual fund is a company that pools money from many investors and invests the money in securities such as stocks, bonds, and short-term debt.</li>
                        <li>Mutual funds are a popular investment choice for several reasons. For starters, they're diversified and professionally managed investment vehicles.</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="row align-items-center content-block gy-4">
            <div class="col-md-6 order-md-last">
                <div class="content-image">
                    <img src="https://d.villagemart.shop//public/Images/funds6.jpg" alt="NAV Growth Chart">
                </div>
            </div>
            <div class="col-md-6">
                <div class="content-text">
                    <h2>What is NAV?</h2>
                    <ul>
                        <li>NAV stands for Net Asset Value, which is a calculation that represents the value of a fund or investment.</li>
                        <li>Net asset value is commonly used in the context of open-end funds. Shares and interests in such funds are not traded between investors.</li>
                    </ul>
                </div>
            </div>
        </section>
    </main>

    <div class="corner-nav">
        <a href="#" class="corner-icon" aria-label="Notifications"><i class="fa-solid fa-bell"></i></a>
        <a href="#" class="corner-icon" aria-label="User Profile"><i class="fa-solid fa-user-circle"></i></a>
    </div>

    <nav id="dock-container">
        <div class="dock">
            <a href="#" class="nav-icon home-icon" id="dock-home-button"><i class="fa-solid fa-bars"></i></a>
            <div class="arc-container">
                <a href="#" class="nav-icon arc-icon"><i class="fa-solid fa-sack-dollar"></i></a>
                <a href="#" class="nav-icon arc-icon"><i class="fa-solid fa-comments"></i></a>
                <a href="#" class="nav-icon arc-icon"><i class="fa-solid fa-blog"></i></a>
                <a href="#" class="nav-icon arc-icon"><i class="fa-solid fa-briefcase"></i></a>
                <a href="#" class="nav-icon arc-icon"><i class="fa-solid fa-calculator"></i></a>
                <a href="#" class="nav-icon arc-icon"><i class="fa-solid fa-star"></i></a>
            </div>
        </div>
    </nav>

    <!-- Scripts -->
    <script src="script.js"></script>
     <!-- Anime.js Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script>
        particlesJS("particles-js", {
            particles: {
                number: {
                    value: 60,
                    density: {
                        enable: true,
                        value_area: 800
                    }
                },
                color: {
                    value: "#2a9d8f"
                },
                shape: {
                    type: "circle"
                },
                opacity: {
                    value: 0.4,
                    anim: {
                        enable: true,
                        speed: 1,
                        opacity_min: 0.1
                    }
                },
                size: {
                    value: 3,
                    random: true
                },
                line_linked: {
                    enable: false
                },
                move: {
                    enable: true,
                    speed: 2,
                    random: true,
                    out_mode: "out"
                }
            },
            interactivity: {
                detect_on: "canvas",
                events: {
                    resize: true
                }
            },
            retina_detect: true
        });
    </script>
</body>

</html>