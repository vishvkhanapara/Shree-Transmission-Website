# Shree Transmission — Complete 3D Index Page

```php
<?php
require_once "database.php";

/* =========================================================
   FEATURED PRODUCTS
========================================================= */

$featured_products = [];

$result = $conn->query("
    SELECT *
    FROM products
    ORDER BY id DESC
    LIMIT 6
");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $featured_products[] = $row;
    }
}

/* =========================================================
   CATEGORIES
========================================================= */

$categories = [
    [
        "name" => "Belts",
        "short" => "BELTS",
        "description" => "Industrial power transmission belts for reliable and efficient operation.",
        "icon" => "◉"
    ],
    [
        "name" => "Pulleys",
        "short" => "PULLEYS",
        "description" => "Precision pulleys designed for smooth and dependable power transfer.",
        "icon" => "◎"
    ],
    [
        "name" => "Gear Boxes",
        "short" => "GEAR BOXES",
        "description" => "Heavy-duty gear boxes for industrial machinery and transmission systems.",
        "icon" => "⚙"
    ],
    [
        "name" => "Motors",
        "short" => "MOTORS",
        "description" => "Industrial motors built for dependable continuous operation.",
        "icon" => "◈"
    ],
    [
        "name" => "Chains",
        "short" => "CHAINS",
        "description" => "Durable industrial chains for demanding transmission applications.",
        "icon" => "⛓"
    ],
    [
        "name" => "Sprockets",
        "short" => "SPROCKETS",
        "description" => "Precision sprockets engineered for accurate chain engagement.",
        "icon" => "✥"
    ],
    [
        "name" => "Couplings",
        "short" => "COUPLINGS",
        "description" => "Reliable couplings for connecting shafts and transmitting power.",
        "icon" => "◌"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta name="description"
content="Shree Transmission - Industrial power transmission solutions.">

<title>Shree Transmission | Industrial Power Transmission</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
rel="stylesheet">

<style>

/* =========================================================
   RESET
========================================================= */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{
    background:#030303;
    color:#fff;
    font-family:"Inter",sans-serif;
    overflow-x:hidden;
}

a{
    text-decoration:none;
    color:inherit;
}

button,
input,
textarea{
    font-family:inherit;
}

/* =========================================================
   SCROLLBAR
========================================================= */

::-webkit-scrollbar{
    width:7px;
}

::-webkit-scrollbar-track{
    background:#030303;
}

::-webkit-scrollbar-thumb{
    background:#444;
}

/* =========================================================
   LOADER
========================================================= */

.loader{
    position:fixed;
    inset:0;
    z-index:99999;
    background:#030303;
    display:flex;
    justify-content:center;
    align-items:center;
    transition:.7s ease;
}

.loader.hide{
    opacity:0;
    visibility:hidden;
}

.loader-content{
    text-align:center;
}

.loader-logo{
    font-family:"Space Grotesk";
    font-size:28px;
    font-weight:700;
    letter-spacing:6px;
}

.loader-line{
    width:220px;
    height:2px;
    background:#222;
    margin:20px auto;
    overflow:hidden;
}

.loader-line::after{
    content:"";
    display:block;
    width:50%;
    height:100%;
    background:#fff;
    animation:loader 1s infinite;
}

@keyframes loader{

    from{
        transform:translateX(-100%);
    }

    to{
        transform:translateX(300%);
    }

}

/* =========================================================
   NAVBAR
========================================================= */

.navbar{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:82px;
    z-index:1000;

    display:flex;
    align-items:center;
    justify-content:space-between;

    padding:0 6%;

    background:rgba(3,3,3,.75);
    backdrop-filter:blur(20px);

    border-bottom:1px solid rgba(255,255,255,.08);
}

.brand{
    display:flex;
    flex-direction:column;
}

.brand span{
    color:#666;
    font-size:8px;
    letter-spacing:5px;
}

.brand strong{
    margin-top:5px;
    font-family:"Space Grotesk";
    font-size:20px;
    letter-spacing:2px;
}

.nav-links{
    display:flex;
    gap:35px;
}

.nav-links a{
    position:relative;
    color:#777;
    font-size:10px;
    letter-spacing:2px;
    transition:.3s;
}

.nav-links a:hover{
    color:#fff;
}

.nav-links a::after{
    content:"";
    position:absolute;
    bottom:-8px;
    left:0;
    width:0;
    height:1px;
    background:#fff;
    transition:.3s;
}

.nav-links a:hover::after{
    width:100%;
}

.nav-quote{
    padding:12px 20px;
    border:1px solid #444;
    font-size:9px;
    letter-spacing:2px;
    transition:.3s;
}

.nav-quote:hover{
    background:#fff;
    color:#000;
}

.menu-btn{
    display:none;
    background:none;
    border:0;
    color:#fff;
    font-size:25px;
}

/* =========================================================
   HERO
========================================================= */

.hero{
    min-height:100vh;
    position:relative;

    display:flex;
    align-items:center;

    overflow:hidden;

    padding:140px 7% 80px;

    background:
        radial-gradient(
            circle at 78% 45%,
            rgba(255,255,255,.12),
            transparent 20%
        ),
        radial-gradient(
            circle at 20% 80%,
            rgba(255,255,255,.04),
            transparent 25%
        ),
        #030303;
}

/* =========================================================
   MOVING GRID
========================================================= */

.hero-grid{
    position:absolute;
    inset:0;

    opacity:.16;

    background-image:
        linear-gradient(
            rgba(255,255,255,.08) 1px,
            transparent 1px
        ),
        linear-gradient(
            90deg,
            rgba(255,255,255,.08) 1px,
            transparent 1px
        );

    background-size:70px 70px;

    transform:perspective(500px)
              rotateX(55deg)
              scale(1.5);

    transform-origin:center bottom;

    animation:gridMove 8s linear infinite;
}

@keyframes gridMove{

    from{
        background-position:0 0;
    }

    to{
        background-position:0 140px;
    }

}

/* =========================================================
   HERO CONTENT
========================================================= */

.hero-content{
    position:relative;
    z-index:10;
    width:52%;
}

.hero-label{
    display:flex;
    align-items:center;
    gap:12px;

    color:#777;
    font-size:10px;
    letter-spacing:4px;
    margin-bottom:25px;
}

.hero-label::before{
    content:"";
    width:40px;
    height:1px;
    background:#777;
}

.hero h1{
    font-family:"Space Grotesk";
    font-size:clamp(65px,9vw,145px);
    line-height:.82;
    letter-spacing:-7px;
    font-weight:600;
}

.hero h1 span{
    color:#555;
}

.hero-text{
    max-width:580px;
    margin-top:35px;

    color:#777;
    font-size:14px;
    line-height:1.9;
}

.hero-buttons{
    display:flex;
    gap:12px;
    margin-top:40px;
}

.btn-primary{
    padding:17px 25px;
    background:#fff;
    color:#000;

    font-size:10px;
    font-weight:700;
    letter-spacing:1px;

    transition:.4s;
}

.btn-primary:hover{
    transform:translateY(-5px);
    box-shadow:0 20px 50px rgba(255,255,255,.15);
}

.btn-secondary{
    padding:16px 25px;

    border:1px solid #333;

    font-size:10px;
    font-weight:600;
    letter-spacing:1px;

    transition:.4s;
}

.btn-secondary:hover{
    border-color:#aaa;
    transform:translateY(-5px);
}

/* =========================================================
   3D INDUSTRIAL OBJECT
========================================================= */

.hero-object{
    position:absolute;

    right:3%;
    top:50%;

    width:570px;
    height:570px;

    transform:
        translateY(-50%)
        rotateX(0deg)
        rotateY(0deg);

    transform-style:preserve-3d;

    perspective:1200px;

    transition:
        transform .15s ease-out;
}

/* =========================================================
   OUTER ORBIT
========================================================= */

.orbit-one,
.orbit-two,
.orbit-three{

    position:absolute;

    left:50%;
    top:50%;

    border-radius:50%;

    transform-style:preserve-3d;
}

.orbit-one{
    width:520px;
    height:520px;

    transform:
        translate(-50%,-50%)
        rotateX(68deg);

    border:1px solid #292929;

    animation:
        orbitA 10s linear infinite;
}

.orbit-two{
    width:430px;
    height:430px;

    transform:
        translate(-50%,-50%)
        rotateY(65deg);

    border:1px dashed #333;

    animation:
        orbitB 7s linear infinite reverse;
}

.orbit-three{
    width:340px;
    height:340px;

    transform:
        translate(-50%,-50%)
        rotateX(75deg)
        rotateY(25deg);

    border:1px solid #444;

    animation:
        orbitC 5s linear infinite;
}

@keyframes orbitA{

    from{
        transform:
            translate(-50%,-50%)
            rotateX(68deg)
            rotateZ(0deg);
    }

    to{
        transform:
            translate(-50%,-50%)
            rotateX(68deg)
            rotateZ(360deg);
    }

}

@keyframes orbitB{

    from{
        transform:
            translate(-50%,-50%)
            rotateY(65deg)
            rotateZ(0deg);
    }

    to{
        transform:
            translate(-50%,-50%)
            rotateY(65deg)
            rotateZ(360deg);
    }

}

@keyframes orbitC{

    from{
        transform:
            translate(-50%,-50%)
            rotateX(75deg)
            rotateY(25deg)
            rotateZ(0deg);
    }

    to{
        transform:
            translate(-50%,-50%)
            rotateX(75deg)
            rotateY(25deg)
            rotateZ(360deg);
    }

}

/* =========================================================
   INDUSTRIAL ROTOR
========================================================= */

.rotor{
    position:absolute;

    left:50%;
    top:50%;

    width:285px;
    height:285px;

    transform:
        translate(-50%,-50%)
        rotateX(58deg);

    transform-style:preserve-3d;

    border-radius:50%;

    background:
        radial-gradient(
            circle,
            #3c3c3c 0%,
            #171717 48%,
            #070707 70%
        );

    border:18px solid #262626;

    box-shadow:
        inset 0 0 40px rgba(255,255,255,.08),
        0 30px 90px rgba(0,0,0,.9);

    animation:
        rotorSpin 3.5s linear infinite;
}

@keyframes rotorSpin{

    from{
        transform:
            translate(-50%,-50%)
            rotateX(58deg)
            rotateZ(0deg);
    }

    to{
        transform:
            translate(-50%,-50%)
            rotateX(58deg)
            rotateZ(360deg);
    }

}

/* =========================================================
   ROTOR TEETH
========================================================= */

.rotor::before{
    content:"";

    position:absolute;

    inset:-35px;

    border-radius:50%;

    border:
        22px dotted #4a4a4a;

    filter:
        drop-shadow(0 0 8px rgba(255,255,255,.08));
}

/* =========================================================
   INNER HUB
========================================================= */

.rotor-hub{
    position:absolute;

    left:50%;
    top:50%;

    width:110px;
    height:110px;

    transform:
        translate(-50%,-50%);

    border-radius:50%;

    background:
        radial-gradient(
            circle,
            #4b4b4b,
            #111
        );

    border:14px solid #303030;

    box-shadow:
        inset 0 0 25px #000,
        0 0 30px rgba(255,255,255,.08);
}

.rotor-hub::after{
    content:"";

    position:absolute;

    left:50%;
    top:50%;

    width:35px;
    height:35px;

    transform:
        translate(-50%,-50%);

    border-radius:50%;

    background:#050505;

    border:7px solid #555;
}

/* =========================================================
   ROTOR BLADES
========================================================= */

.blade{
    position:absolute;

    left:50%;
    top:50%;

    width:25px;
    height:105px;

    transform-origin:center 100%;

    background:
        linear-gradient(
            90deg,
            #111,
            #555,
            #171717
        );

    border:1px solid #666;

    border-radius:5px;
}

.blade:nth-child(1){
    transform:
        translate(-50%,-100%)
        rotate(0deg);
}

.blade:nth-child(2){
    transform:
        translate(-50%,-100%)
        rotate(45deg);
}

.blade:nth-child(3){
    transform:
        translate(-50%,-100%)
        rotate(90deg);
}

.blade:nth-child(4){
    transform:
        translate(-50%,-100%)
        rotate(135deg);
}

.blade:nth-child(5){
    transform:
        translate(-50%,-100%)
        rotate(180deg);
}

.blade:nth-child(6){
    transform:
        translate(-50%,-100%)
        rotate(225deg);
}

.blade:nth-child(7){
    transform:
        translate(-50%,-100%)
        rotate(270deg);
}

.blade:nth-child(8){
    transform:
        translate(-50%,-100%)
        rotate(315deg);
}

/* =========================================================
   FLOATING INDUSTRIAL PARTICLES
========================================================= */

.particle{
    position:absolute;

    width:6px;
    height:6px;

    border-radius:50%;

    background:#fff;

    box-shadow:0 0 20px #fff;

    animation:particleFloat 4s ease-in-out infinite;
}

.p1{
    left:10%;
    top:20%;
}

.p2{
    right:12%;
    top:30%;
    animation-delay:1s;
}

.p3{
    left:18%;
    bottom:20%;
    animation-delay:2s;
}

.p4{
    right:20%;
    bottom:15%;
    animation-delay:3s;
}

@keyframes particleFloat{

    0%,100%{
        transform:translateY(0) scale(1);
        opacity:.3;
    }

    50%{
        transform:translateY(-30px) scale(1.5);
        opacity:1;
    }

}

/* =========================================================
   STATS
========================================================= */

.hero-stats{
    position:absolute;

    right:7%;
    bottom:45px;

    display:flex;
    gap:40px;

    z-index:10;
}

.stat{
    padding-left:18px;
    border-left:1px solid #333;
}

.stat strong{
    display:block;

    font-family:"Space Grotesk";

    font-size:25px;
}

.stat span{
    display:block;

    margin-top:5px;

    color:#555;

    font-size:8px;

    letter-spacing:2px;
}

/* =========================================================
   SECTION
========================================================= */

.section{
    position:relative;
    padding:130px 7%;
}

.section-header{
    max-width:700px;
    margin-bottom:65px;
}

.section-label{
    color:#666;
    font-size:9px;
    letter-spacing:4px;
}

.section-title{
    margin-top:15px;

    font-family:"Space Grotesk";

    font-size:clamp(40px,6vw,80px);

    line-height:.95;
}

.section-title span{
    color:#555;
}

.section-description{
    margin-top:20px;

    color:#666;

    line-height:1.8;

    font-size:13px;
}

/* =========================================================
   PRODUCTS
========================================================= */

.products-section{
    background:#080808;
}

.category-grid{
    display:grid;

    grid-template-columns:
        repeat(4,1fr);

    gap:16px;

    perspective:1000px;
}

.category-card{
    position:relative;

    min-height:290px;

    padding:30px;

    display:flex;
    flex-direction:column;
    justify-content:flex-end;

    overflow:hidden;

    background:
        linear-gradient(
            145deg,
            #1c1c1c,
            #080808
        );

    border:1px solid #242424;

    transform-style:preserve-3d;

    transition:
        transform .15s ease,
        box-shadow .4s ease,
        border-color .4s ease;
}

.category-card:hover{
    border-color:#666;

    box-shadow:
        0 30px 70px rgba(0,0,0,.7);
}

.category-number{
    position:absolute;

    right:25px;
    top:25px;

    color:#333;

    font-family:"Space Grotesk";
}

.category-icon{
    position:absolute;

    top:35px;
    left:30px;

    width:85px;
    height:85px;

    display:flex;
    justify-content:center;
    align-items:center;

    border:1px solid #333;

    border-radius:50%;

    font-size:25px;

    color:#666;

    transform:translateZ(40px);

    transition:.4s;
}

.category-card:hover .category-icon{
    color:#fff;

    border-color:#777;

    box-shadow:
        0 0 30px rgba(255,255,255,.1);
}

.category-card h3{
    font-family:"Space Grotesk";
    font-size:23px;

    transform:translateZ(30px);
}

.category-card p{
    margin-top:10px;

    color:#666;

    font-size:11px;

    line-height:1.7;

    transform:translateZ(20px);
}

.category-link{
    margin-top:20px;

    color:#aaa;

    font-size:9px;

    letter-spacing:2px;

    transform:translateZ(35px);
}

/* =========================================================
   FEATURED
========================================================= */

.featured-grid{
    display:grid;

    grid-template-columns:
        repeat(3,1fr);

    gap:20px;

    perspective:1000px;
}

.product-card{
    background:#101010;

    border:1px solid #242424;

    overflow:hidden;

    transform-style:preserve-3d;

    transition:
        transform .15s ease,
        border-color .3s;
}

.product-card:hover{
    border-color:#666;
}

.product-image{
    height:300px;

    display:flex;
    justify-content:center;
    align-items:center;

    padding:25px;

    background:
        radial-gradient(
            circle,
            #292929,
            #090909 70%
        );

    overflow:hidden;
}

.product-image img{
    width:100%;
    height:100%;

    object-fit:contain;

    transition:.6s;
}

.product-card:hover
.product-image img{
    transform:
        scale(1.1)
        translateZ(20px);
}

.product-info{
    padding:25px;
}

.product-category{
    color:#555;

    font-size:9px;

    letter-spacing:3px;
}

.product-info h3{
    margin-top:10px;

    font-family:"Space Grotesk";

    font-size:22px;
}

.product-info p{
    margin-top:10px;

    color:#666;

    font-size:11px;

    line-height:1.7;
}

.product-link{
    display:inline-block;

    margin-top:18px;

    font-size:9px;

    letter-spacing:2px;
}

/* =========================================================
   ABOUT
========================================================= */

.about-section{
    background:#050505;
}

.about-grid{
    display:grid;

    grid-template-columns:
        1fr 1fr;

    gap:90px;

    align-items:center;
}

.about-visual{
    position:relative;

    min-height:520px;

    background:
        linear-gradient(
            145deg,
            #191919,
            #070707
        );

    border:1px solid #242424;

    overflow:hidden;
}

.about-ring{
    position:absolute;

    left:50%;
    top:50%;

    width:340px;
    height:340px;

    transform:
        translate(-50%,-50%);

    border:1px solid #444;

    border-radius:50%;

    animation:
        aboutRotate 8s linear infinite;
}

.about-ring::before{
    content:"";

    position:absolute;

    inset:50px;

    border:1px dashed #444;

    border-radius:50%;
}

@keyframes aboutRotate{

    from{
        transform:
            translate(-50%,-50%)
            rotate(0);
    }

    to{
        transform:
            translate(-50%,-50%)
            rotate(360deg);
    }

}

.about-center{
    position:absolute;

    left:50%;
    top:50%;

    transform:
        translate(-50%,-50%);

    text-align:center;
}

.about-center strong{
    display:block;

    font-family:"Space Grotesk";

    font-size:55px;
}

.about-center span{
    color:#555;

    font-size:9px;

    letter-spacing:3px;
}

.about-content h2{
    font-family:"Space Grotesk";

    font-size:clamp(40px,5vw,70px);

    line-height:.95;
}

.about-content h2 span{
    color:#555;
}

.about-content p{
    margin-top:25px;

    color:#777;

    font-size:13px;

    line-height:1.9;
}

.about-points{
    margin-top:35px;

    display:grid;

    gap:15px;
}

.about-point{
    display:flex;

    gap:15px;

    padding-bottom:15px;

    border-bottom:1px solid #222;
}

.about-point b{
    font-size:11px;
}

.about-point span{
    color:#555;

    font-size:11px;
}

/* =========================================================
   WHY US
========================================================= */

.why-section{
    background:#090909;
}

.why-grid{
    display:grid;

    grid-template-columns:
        repeat(4,1fr);

    gap:15px;
}

.why-card{
    padding:35px 25px;

    background:#101010;

    border:1px solid #222;

    transition:.4s;
}

.why-card:hover{
    transform:translateY(-10px);
    border-color:#666;
}

.why-number{
    color:#444;

    font-family:"Space Grotesk";
}

.why-card h3{
    margin-top:45px;

    font-size:18px;
}

.why-card p{
    margin-top:12px;

    color:#666;

    font-size:11px;

    line-height:1.7;
}

/* =========================================================
   CTA
========================================================= */

.cta-section{
    padding:150px 7%;

    text-align:center;

    background:
        radial-gradient(
            circle,
            #181818,
            #050505 60%
        );
}

.cta-section h2{
    max-width:900px;

    margin:20px auto;

    font-family:"Space Grotesk";

    font-size:clamp(45px,7vw,95px);

    line-height:.9;
}

.cta-section p{
    max-width:550px;

    margin:25px auto;

    color:#666;

    font-size:13px;

    line-height:1.8;
}

.cta-buttons{
    display:flex;

    justify-content:center;

    gap:12px;

    margin-top:35px;
}

/* =========================================================
   FOOTER
========================================================= */

footer{
    padding:70px 7% 30px;

    background:#030303;

    border-top:1px solid #1c1c1c;
}

.footer-grid{
    display:grid;

    grid-template-columns:
        2fr 1fr 1fr 1fr;

    gap:50px;
}

.footer-brand strong{
    font-family:"Space Grotesk";

    font-size:25px;

    letter-spacing:2px;
}

.footer-brand p{
    max-width:350px;

    margin-top:18px;

    color:#555;

    font-size:11px;

    line-height:1.8;
}

.footer-column h4{
    color:#777;

    font-size:9px;

    letter-spacing:3px;
}

.footer-column a{
    display:block;

    margin-top:15px;

    color:#555;

    font-size:11px;

    transition:.3s;
}

.footer-column a:hover{
    color:#fff;
}

.footer-bottom{
    display:flex;

    justify-content:space-between;

    margin-top:70px;

    padding-top:25px;

    border-top:1px solid #1c1c1c;

    color:#444;

    font-size:9px;
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width:1100px){

    .hero-content{
        width:65%;
    }

    .hero-object{
        right:-150px;
        opacity:.55;
    }

    .category-grid{
        grid-template-columns:
            repeat(2,1fr);
    }

    .why-grid{
        grid-template-columns:
            repeat(2,1fr);
    }

}

@media(max-width:800px){

    .navbar{
        height:70px;
    }

    .nav-links{
        position:fixed;

        top:70px;
        left:0;

        width:100%;

        padding:30px;

        display:none;

        flex-direction:column;

        background:#090909;
    }

    .nav-links.active{
        display:flex;
    }

    .menu-btn{
        display:block;
    }

    .nav-quote{
        display:none;
    }

    .hero{
        min-height:900px;

        align-items:flex-start;

        padding-top:150px;
    }

    .hero-content{
        width:100%;
    }

    .hero-object{
        top:70%;

        right:-160px;

        transform:
            translateY(-50%)
            scale(.7);

        opacity:.4;
    }

    .hero-stats{
        display:none;
    }

    .featured-grid{
        grid-template-columns:1fr;
    }

    .about-grid{
        grid-template-columns:1fr;
    }

    .footer-grid{
        grid-template-columns:
            1fr 1fr;
    }

}

@media(max-width:550px){

    .section{
        padding:90px 20px;
    }

    .category-grid{
        grid-template-columns:1fr;
    }

    .why-grid{
        grid-template-columns:1fr;
    }

    .footer-grid{
        grid-template-columns:1fr;
    }

    .footer-bottom{
        flex-direction:column;
        gap:10px;
    }

    .hero-buttons{
        flex-direction:column;
        align-items:flex-start;
    }

    .cta-buttons{
        flex-direction:column;
        align-items:center;
    }

    .hero-object{
        right:-220px;
        transform:
            translateY(-50%)
            scale(.55);
    }

}

/* =========================================================
   CURSOR GLOW
========================================================= */

.cursor-glow{
    position:fixed;

    width:250px;
    height:250px;

    border-radius:50%;

    pointer-events:none;

    z-index:9998;

    background:
        radial-gradient(
            circle,
            rgba(255,255,255,.08),
            transparent 65%
        );

    transform:
        translate(-50%,-50%);

    transition:
        width .2s,
        height .2s;
}

</style>

</head>

<body>

<!-- =====================================================
     CURSOR GLOW
====================================================== -->

<div class="cursor-glow" id="cursorGlow"></div>

<!-- =====================================================
     LOADER
====================================================== -->

<div class="loader" id="loader">

    <div class="loader-content">

        <div class="loader-logo">
            SHREE TRANSMISSION
        </div>

        <div class="loader-line"></div>

    </div>

</div>

<!-- =====================================================
     NAVBAR
====================================================== -->

<header class="navbar">

    <a href="index.php" class="brand">

        <span>INDUSTRIAL POWER</span>

        <strong>SHREE TRANSMISSION</strong>

    </a>

    <nav class="nav-links" id="navLinks">

        <a href="#home">HOME</a>

        <a href="#products">PRODUCTS</a>

        <a href="#about">ABOUT</a>

        <a href="#why">WHY US</a>

        <a href="#contact">CONTACT</a>

    </nav>

    <a href="contact.php" class="nav-quote">
        GET QUOTE
    </a>

    <button class="menu-btn" id="menuBtn">
        ☰
    </button>

</header>

<!-- =====================================================
     HERO
====================================================== -->

<section class="hero" id="home">

    <div class="hero-grid"></div>

    <div class="hero-content">

        <div class="hero-label">
            ENGINEERED FOR POWER TRANSMISSION
        </div>

        <h1>
            POWER
            <span>IN MOTION.</span>
        </h1>

        <p class="hero-text">

            Shree Transmission delivers reliable
            industrial power transmission solutions
            including belts, pulleys, gear boxes,
            motors, chains, sprockets and couplings.

            Built for performance.
            Designed for industry.

        </p>

        <div class="hero-buttons">

            <a href="#products" class="btn-primary">
                EXPLORE PRODUCTS →
            </a>

            <a href="contact.php" class="btn-secondary">
                CONTACT US
            </a>

        </div>

    </div>

    <!-- =================================================
         3D INDUSTRIAL OBJECT
    ================================================== -->

    <div class="hero-object" id="heroObject">

        <div class="orbit-one"></div>

        <div class="orbit-two"></div>

        <div class="orbit-three"></div>

        <div class="rotor">

            <div class="blade"></div>
            <div class="blade"></div>
            <div class="blade"></div>
            <div class="blade"></div>
            <div class="blade"></div>
            <div class="blade"></div>
            <div class="blade"></div>
            <div class="blade"></div>

            <div class="rotor-hub"></div>

        </div>

        <div class="particle p1"></div>
        <div class="particle p2"></div>
        <div class="particle p3"></div>
        <div class="particle p4"></div>

    </div>

    <!-- =================================================
         STATS
    ================================================== -->

    <div class="hero-stats">

        <div class="stat">

            <strong>7+</strong>

            <span>PRODUCT CATEGORIES</span>

        </div>

        <div class="stat">

            <strong>24/7</strong>

            <span>INDUSTRIAL SUPPORT</span>

        </div>

        <div class="stat">

            <strong>100%</strong>

            <span>PERFORMANCE FOCUS</span>

        </div>

    </div>

</section>

<!-- =====================================================
     PRODUCTS
====================================================== -->

<section class="section products-section" id="products">

    <div class="section-header">

        <div class="section-label">
            OUR PRODUCTS
        </div>

        <h2 class="section-title">
            TRANSMISSION
            <span>SOLUTIONS.</span>
        </h2>

        <p class="section-description">

            Explore our range of industrial power
            transmission products engineered for
            reliability, durability and efficient
            mechanical performance.

        </p>

    </div>

    <div class="category-grid">

        <?php foreach ($categories as $index => $category): ?>

            <a
                href="category.php?category=<?= urlencode($category["name"]) ?>"
                class="category-card"
            >

                <div class="category-number">
                    0<?= $index + 1 ?>
                </div>

                <div class="category-icon">
                    <?= $category["icon"] ?>
                </div>

                <h3>
                    <?= htmlspecialchars($category["short"]) ?>
                </h3>

                <p>
                    <?= htmlspecialchars($category["description"]) ?>
                </p>

                <span class="category-link">
                    VIEW CATEGORY →
                </span>

            </a>

        <?php endforeach; ?>

    </div>

</section>

<!-- =====================================================
     FEATURED PRODUCTS
====================================================== -->

<?php if (!empty($featured_products)): ?>

<section class="section">

    <div class="section-header">

        <div class="section-label">
            LATEST PRODUCTS
        </div>

        <h2 class="section-title">
            FEATURED
            <span>PRODUCTS.</span>
        </h2>

        <p class="section-description">
            Our latest products added to the
            Shree Transmission catalogue.
        </p>

    </div>

    <div class="featured-grid">

        <?php foreach ($featured_products as $product): ?>

            <a
                href="product.php?id=<?= (int)$product["id"] ?>"
                class="product-card"
            >

                <div class="product-image">

                    <?php if (!empty($product["image"])): ?>

                        <?php
                        $image_file = basename($product["image"]);
                        ?>

                        <img
                            src="uploads/<?= htmlspecialchars($image_file) ?>"
                            alt="<?= htmlspecialchars($product["product_name"]) ?>"
                            loading="lazy"
                        >

                    <?php else: ?>

                        <span style="
                            color:#444;
                            font-size:10px;
                            letter-spacing:3px;
                        ">
                            NO IMAGE
                        </span>

                    <?php endif; ?>

                </div>

                <div class="product-info">

                    <div class="product-category">
                        <?= htmlspecialchars($product["category"]) ?>
                    </div>

                    <h3>
                        <?= htmlspecialchars($product["product_name"]) ?>
                    </h3>

                    <p>

                        <?= htmlspecialchars(
                            substr(
                                $product["description"] ?? "",
                                0,
                                100
                            )
                        ) ?>

                        <?php if (
                            strlen(
                                $product["description"] ?? ""
                            ) > 100
                        ): ?>
                            ...
                        <?php endif; ?>

                    </p>

                    <span class="product-link">
                        VIEW PRODUCT →
                    </span>

                </div>

            </a>

        <?php endforeach; ?>

    </div>

</section>

<?php endif; ?>

<!-- =====================================================
     ABOUT
====================================================== -->

<section class="section about-section" id="about">

    <div class="about-grid">

        <div class="about-visual">

            <div class="about-ring"></div>

            <div class="about-center">

                <strong>ST</strong>

                <span>
                    SHREE TRANSMISSION
                </span>

            </div>

        </div>

        <div class="about-content">

            <div class="section-label">
                ABOUT SHREE TRANSMISSION
            </div>

            <h2>
                ENGINEERED
                <span>TO PERFORM.</span>
            </h2>

            <p>

                Shree Transmission is focused on
                providing dependable industrial power
                transmission components for machinery,
                manufacturing and engineering applications.

            </p>

            <p>

                From belts and pulleys to gear boxes,
                motors, chains, sprockets and couplings,
                we provide products selected for
                durability and consistent performance.

            </p>

            <div class="about-points">

                <div class="about-point">

                    <b>01</b>

                    <span>
                        Reliable industrial products
                    </span>

                </div>

                <div class="about-point">

                    <b>02</b>

                    <span>
                        Performance-focused solutions
                    </span>

                </div>

                <div class="about-point">

                    <b>03</b>

                    <span>
                        Professional customer support
                    </span>

                </div>

                <div class="about-point">

                    <b>04</b>

                    <span>
                        Solutions for diverse applications
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
     WHY US
====================================================== -->

<section class="section why-section" id="why">

    <div class="section-header">

        <div class="section-label">
            WHY SHREE TRANSMISSION
        </div>

        <h2 class="section-title">
            BUILT FOR
            <span>INDUSTRY.</span>
        </h2>

    </div>

    <div class="why-grid">

        <div class="why-card">

            <div class="why-number">01</div>

            <h3>Quality Focus</h3>

            <p>
                Products selected with focus on
                reliability, durability and industrial
                performance.
            </p>

        </div>

        <div class="why-card">

            <div class="why-number">02</div>

            <h3>Wide Range</h3>

            <p>
                Belts, pulleys, gear boxes, motors,
                chains, sprockets and couplings.
            </p>

        </div>

        <div class="why-card">

            <div class="why-number">03</div>

            <h3>Fast Response</h3>

            <p>
                Quick communication for product
                requirements, enquiries and quotations.
            </p>

        </div>

        <div class="why-card">

            <div class="why-number">04</div>

            <h3>Technical Support</h3>

            <p>
                Professional assistance to help identify
                suitable transmission solutions.
            </p>

        </div>

    </div>

</section>

<!-- =====================================================
     CTA
====================================================== -->

<section class="cta-section" id="contact">

    <div class="section-label">
        READY TO TRANSMIT POWER?
    </div>

    <h2>
        LET'S BUILD
        THE RIGHT
        SOLUTION.
    </h2>

    <p>
        Tell us what product or transmission
        component you need and our team will
        help you find the right solution.
    </p>

    <div class="cta-buttons">

        <a href="contact.php" class="btn-primary">
            REQUEST A QUOTE →
        </a>

        <?php

        $whatsapp_message =
            "Hello Shree Transmission, I would like to know more about your industrial transmission products.";

        ?>

        <a
            href="https://wa.me/+918866527839?text=<?= urlencode($whatsapp_message) ?>"
            target="_blank"
            class="btn-secondary"
        >
            WHATSAPP US
        </a>

    </div>

</section>

<!-- =====================================================
     FOOTER
====================================================== -->

<footer>

    <div class="footer-grid">

        <div class="footer-brand">

            <strong>
                SHREE TRANSMISSION
            </strong>

            <p>
                Industrial power transmission
                solutions for belts, pulleys,
                gear boxes, motors, chains,
                sprockets and couplings.
            </p>

        </div>

        <div class="footer-column">

            <h4>NAVIGATION</h4>

            <a href="#home">Home</a>

            <a href="#products">Products</a>

            <a href="#about">About</a>

            <a href="#why">Why Us</a>

            <a href="#contact">Contact</a>

        </div>

        <div class="footer-column">

            <h4>PRODUCTS</h4>

            <a href="category.php?category=Belts">
                Belts
            </a>

            <a href="category.php?category=Pulleys">
                Pulleys
            </a>

            <a href="category.php?category=Gear%20Boxes">
                Gear Boxes
            </a>

            <a href="category.php?category=Motors">
                Motors
            </a>

        </div>

        <div class="footer-column">

            <h4>MORE</h4>

            <a href="category.php?category=Chains">
                Chains
            </a>

            <a href="category.php?category=Sprockets">
                Sprockets
            </a>

            <a href="category.php?category=Couplings">
                Couplings
            </a>

        </div>

    </div>

    <div class="footer-bottom">

        <span>
            © <?= date("Y") ?>
            Shree Transmission.
            All Rights Reserved.
        </span>

        <span>
            POWER • MOTION • PERFORMANCE
        </span>

    </div>

</footer>

<!-- =====================================================
     JAVASCRIPT
====================================================== -->

<script>

/* =========================================================
   LOADER
========================================================= */

window.addEventListener("load", function(){

    const loader =
        document.getElementById("loader");

    setTimeout(function(){

        loader.classList.add("hide");

    },700);

});


/* =========================================================
   MOBILE MENU
========================================================= */

const menuBtn =
    document.getElementById("menuBtn");

const navLinks =
    document.getElementById("navLinks");

menuBtn.addEventListener("click",function(){

    navLinks.classList.toggle("active");

});

document.querySelectorAll(".nav-links a")
.forEach(function(link){

    link.addEventListener("click",function(){

        navLinks.classList.remove("active");

    });

});


/* =========================================================
   MOUSE GLOW
========================================================= */

const cursorGlow =
    document.getElementById("cursorGlow");

document.addEventListener("mousemove",function(e){

    cursorGlow.style.left =
        e.clientX + "px";

    cursorGlow.style.top =
        e.clientY + "px";

});


/* =========================================================
   3D HERO MOUSE POINTING
========================================================= */

const heroObject =
    document.getElementById("heroObject");

document.addEventListener("mousemove",function(e){

    if(!heroObject){
        return;
    }

    const x =
        (e.clientX / window.innerWidth - 0.5);

    const y =
        (e.clientY / window.innerHeight - 0.5);

    const rotateY =
        x * 28;

    const rotateX =
        y * -20;

    const moveX =
        x * 35;

    const moveY =
        y * 25;

    heroObject.style.transform =
        `
        translateY(-50%)
        translate(${moveX}px,${moveY}px)
        rotateX(${rotateX}deg)
        rotateY(${rotateY}deg)
        `;

});


/* =========================================================
   3D CATEGORY CARD MOUSE EFFECT
========================================================= */

const cards =
    document.querySelectorAll(
        ".category-card"
    );

cards.forEach(function(card){

    card.addEventListener(
        "mousemove",
        function(e){

            const rect =
                card.getBoundingClientRect();

            const x =
                e.clientX - rect.left;

            const y =
                e.clientY - rect.top;

            const centerX =
                rect.width / 2;

            const centerY =
                rect.height / 2;

            const rotateX =
                ((y - centerY) / centerY) * -8;

            const rotateY =
                ((x - centerX) / centerX) * 8;

            card.style.transform =
                `
                perspective(900px)
                rotateX(${rotateX}deg)
                rotateY(${rotateY}deg)
                translateZ(15px)
                scale(1.02)
                `;

        }
    );

    card.addEventListener(
        "mouseleave",
        function(){

            card.style.transform =
                "";

        }
    );

});


/* =========================================================
   3D PRODUCT CARD
========================================================= */

const productCards =
    document.querySelectorAll(
        ".product-card"
    );

productCards.forEach(function(card){

    card.addEventListener(
        "mousemove",
        function(e){

            const rect =
                card.getBoundingClientRect();

            const x =
                e.clientX - rect.left;

            const y =
                e.clientY - rect.top;

            const centerX =
                rect.width / 2;

            const centerY =
                rect.height / 2;

            const rotateX =
                ((y - centerY) / centerY) * -6;

            const rotateY =
                ((x - centerX) / centerX) * 6;

            card.style.transform =
                `
                perspective(1000px)
                rotateX(${rotateX}deg)
                rotateY(${rotateY}deg)
                translateZ(15px)
                `;

        }
    );

    card.addEventListener(
        "mouseleave",
        function(){

            card.style.transform =
                "";

        }
    );

});


/* =========================================================
   SCROLL REVEAL
========================================================= */

const revealElements =
    document.querySelectorAll(
        ".section-header, .category-card, .product-card, .why-card, .about-content"
    );

const observer =
    new IntersectionObserver(
        function(entries){

            entries.forEach(function(entry){

                if(entry.isIntersecting){

                    entry.target.style.opacity =
                        "1";

                    entry.target.style.transform =
                        "translateY(0)";

                }

            });

        },
        {
            threshold:.12
        }
    );

revealElements.forEach(function(element){

    element.style.opacity = "0";

    element.style.transform =
        "translateY(35px)";

    element.style.transition =
        "opacity .7s ease, transform .7s ease";

    observer.observe(element);

});


/* =========================================================
   PARALLAX ON SCROLL
========================================================= */

window.addEventListener(
    "scroll",
    function(){

        if(!heroObject){
            return;
        }

        if(window.innerWidth > 800){

            const scroll =
                window.scrollY;

            heroObject.style.marginTop =
                (scroll * .08) + "px";

        }

    }
);


/* =========================================================
   BUTTON MAGNET EFFECT
========================================================= */

const buttons =
    document.querySelectorAll(
        ".btn-primary,.btn-secondary,.nav-quote"
    );

buttons.forEach(function(button){

    button.addEventListener(
        "mousemove",
        function(e){

            const rect =
                button.getBoundingClientRect();

            const x =
                e.clientX -
                rect.left -
                rect.width / 2;

            const y =
                e.clientY -
                rect.top -
                rect.height / 2;

            button.style.transform =
                `
                translate(${x * .12}px,${y * .12}px)
                `;

        }
    );

    button.addEventListener(
        "mouseleave",
        function(){

            button.style.transform =
                "";

        }
    );

});

</script>

</body>
</html>
```
