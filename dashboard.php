<?php

session_start();

require_once "database.php";


/* =========================================================
   ADMIN LOGIN CHECK
========================================================= */

if (!isset($_SESSION['admin_id'])) {

    header("Location: login.php");

    exit;
}


/* =========================================================
   ADMIN NAME
========================================================= */

$admin_username =
    $_SESSION['admin_username'] ?? 'Admin';


/* =========================================================
   PRODUCT COUNT
========================================================= */

$product_count = 0;

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM products"
);

if ($result) {

    $row = $result->fetch_assoc();

    $product_count =
        (int)$row['total'];
}


/* =========================================================
   ENQUIRY COUNT
========================================================= */

$enquiry_count = 0;

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM enquiries"
);

if ($result) {

    $row = $result->fetch_assoc();

    $enquiry_count =
        (int)$row['total'];
}


/* =========================================================
   PRODUCT CATEGORIES
========================================================= */

$category_count = 7;

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>

<title>
Dashboard | Shree Transmission
</title>


<!-- =====================================================
     GOOGLE FONT
====================================================== -->

<link
rel="preconnect"
href="https://fonts.googleapis.com"
>

<link
rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin
>

<link
href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
rel="stylesheet"
>


<style>

/* =========================================================
   RESET
========================================================= */

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;

}


html {

    scroll-behavior: smooth;

}


body {

    min-height: 100vh;

    background:
        radial-gradient(
            circle at 80% 10%,
            rgba(255,255,255,.05),
            transparent 25%
        ),
        #050505;

    color: #ffffff;

    font-family:
        "Inter",
        Arial,
        sans-serif;

}


/* =========================================================
   SCROLLBAR
========================================================= */

::-webkit-scrollbar {

    width: 7px;

}

::-webkit-scrollbar-track {

    background: #050505;

}

::-webkit-scrollbar-thumb {

    background: #333;

}


/* =========================================================
   SIDEBAR
========================================================= */

.sidebar {

    position: fixed;

    top: 0;

    left: 0;

    width: 250px;

    height: 100vh;

    padding: 30px 18px;

    background:
        linear-gradient(
            160deg,
            #151515,
            #080808 70%
        );

    border-right:
        1px solid #242424;

    z-index: 1000;

    overflow-y: auto;

}


/* =========================================================
   LOGO
========================================================= */

.logo {

    padding:
        5px 12px 30px;

    border-bottom:
        1px solid #242424;

}


.logo small {

    display: block;

    margin-bottom: 8px;

    color: #666;

    font-size: 8px;

    letter-spacing: 4px;

}


.logo strong {

    display: block;

    font-family:
        "Space Grotesk",
        sans-serif;

    font-size: 19px;

    letter-spacing: 2px;

}


/* =========================================================
   ADMIN LABEL
========================================================= */

.admin-label {

    margin:
        25px 12px 12px;

    color: #555;

    font-size: 8px;

    letter-spacing: 3px;

}


/* =========================================================
   MENU
========================================================= */

.menu {

    display: flex;

    flex-direction: column;

    gap: 6px;

}


.menu a {

    position: relative;

    display: flex;

    align-items: center;

    gap: 13px;

    padding:
        14px 14px;

    color: #777;

    text-decoration: none;

    font-size: 11px;

    font-weight: 500;

    border:
        1px solid transparent;

    transition:
        .3s ease;

}


.menu a:hover {

    color: white;

    background:
        linear-gradient(
            90deg,
            #1d1d1d,
            #111
        );

    border-color: #292929;

    transform:
        translateX(4px);

}


.menu a.active {

    color: white;

    background:
        linear-gradient(
            90deg,
            #222,
            #111
        );

    border-color: #333;

    box-shadow:
        inset 3px 0 0 white;

}


.menu-icon {

    width: 25px;

    height: 25px;

    display: flex;

    align-items: center;

    justify-content: center;

    border:
        1px solid #333;

    color: #777;

    font-size: 10px;

}


.menu a:hover .menu-icon,
.menu a.active .menu-icon {

    color: white;

    border-color: #666;

}


/* =========================================================
   SIDEBAR BOTTOM
========================================================= */

.sidebar-bottom {

    position: absolute;

    left: 18px;

    right: 18px;

    bottom: 25px;

}


.sidebar-line {

    height: 1px;

    margin-bottom: 18px;

    background: #222;

}


.sidebar-bottom p {

    color: #444;

    font-size: 8px;

    line-height: 1.7;

    letter-spacing: 1px;

}


/* =========================================================
   MAIN
========================================================= */

.main {

    min-height: 100vh;

    margin-left: 250px;

    padding:
        35px 45px 50px;

}


/* =========================================================
   TOPBAR
========================================================= */

.topbar {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding-bottom: 30px;

    border-bottom:
        1px solid #1f1f1f;

}


.page-title small {

    display: block;

    margin-bottom: 8px;

    color: #555;

    font-size: 8px;

    letter-spacing: 4px;

}


.page-title h1 {

    font-family:
        "Space Grotesk",
        sans-serif;

    font-size:
        clamp(28px, 4vw, 42px);

    letter-spacing: -1px;

}


.user-box {

    display: flex;

    align-items: center;

    gap: 14px;

    padding:
        10px 15px;

    background: #101010;

    border:
        1px solid #252525;

}


.user-avatar {

    width: 35px;

    height: 35px;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
        linear-gradient(
            145deg,
            #333,
            #111
        );

    border:
        1px solid #444;

    font-family:
        "Space Grotesk";

    font-size: 12px;

}


.user-info span {

    display: block;

    color: #444;

    font-size: 8px;

    letter-spacing: 2px;

}


.user-info strong {

    display: block;

    margin-top: 4px;

    color: #ddd;

    font-size: 11px;

}


/* =========================================================
   DASHBOARD INTRO
========================================================= */

.intro {

    margin-top: 35px;

    padding:
        28px 30px;

    background:
        linear-gradient(
            120deg,
            #151515,
            #090909
        );

    border:
        1px solid #242424;

    position: relative;

    overflow: hidden;

}


.intro::after {

    content: "";

    position: absolute;

    width: 220px;

    height: 220px;

    right: -70px;

    top: -100px;

    border:
        1px solid #333;

    border-radius: 50%;

}


.intro h2 {

    position: relative;

    z-index: 2;

    font-family:
        "Space Grotesk";

    font-size: 24px;

}


.intro p {

    position: relative;

    z-index: 2;

    max-width: 700px;

    margin-top: 10px;

    color: #666;

    font-size: 11px;

    line-height: 1.8;

}


/* =========================================================
   SECTION TITLE
========================================================= */

.section-title {

    margin:
        40px 0 18px;

    color: #666;

    font-size: 9px;

    letter-spacing: 4px;

}


/* =========================================================
   STAT CARDS
========================================================= */

.cards {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 18px;

}


.card {

    position: relative;

    min-height: 190px;

    padding: 27px;

    overflow: hidden;

    background:
        linear-gradient(
            145deg,
            #1a1a1a,
            #090909
        );

    border:
        1px solid #282828;

    transition:
        transform .4s ease,
        border-color .4s ease,
        box-shadow .4s ease;

    transform-style:
        preserve-3d;

}


.card::before {

    content: "";

    position: absolute;

    width: 130px;

    height: 130px;

    right: -50px;

    top: -50px;

    border:
        1px solid #333;

    border-radius: 50%;

}


.card::after {

    content: "";

    position: absolute;

    width: 70px;

    height: 70px;

    right: -20px;

    top: -20px;

    border:
        1px dashed #333;

    border-radius: 50%;

}


.card:hover {

    transform:
        translateY(-8px)
        rotateX(2deg)
        rotateY(-2deg);

    border-color: #555;

    box-shadow:
        0 25px 50px
        rgba(0,0,0,.5);

}


.card-top {

    display: flex;

    align-items: center;

    justify-content: space-between;

}


.card-icon {

    width: 42px;

    height: 42px;

    display: flex;

    align-items: center;

    justify-content: center;

    border:
        1px solid #333;

    color: #aaa;

    font-size: 16px;

}


.card h3 {

    margin-top: 28px;

    color: #666;

    font-size: 9px;

    font-weight: 600;

    letter-spacing: 3px;

}


.card strong {

    display: block;

    margin-top: 8px;

    font-family:
        "Space Grotesk";

    font-size: 42px;

    font-weight: 500;

}


/* =========================================================
   QUICK ACTIONS
========================================================= */

.actions {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 15px;

}


.action {

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding:
        22px 24px;

    background: #0e0e0e;

    border:
        1px solid #222;

    color: white;

    text-decoration: none;

    transition: .3s;

}


.action:hover {

    background: #171717;

    border-color: #444;

    transform:
        translateY(-5px);

}


.action-info strong {

    display: block;

    font-family:
        "Space Grotesk";

    font-size: 14px;

}


.action-info span {

    display: block;

    margin-top: 6px;

    color: #555;

    font-size: 9px;

}


.action-arrow {

    color: #555;

    font-size: 18px;

    transition: .3s;

}


.action:hover .action-arrow {

    color: white;

    transform:
        translateX(5px);

}


/* =========================================================
   INFO AREA
========================================================= */

.info-grid {

    display: grid;

    grid-template-columns:
        1.5fr 1fr;

    gap: 18px;

}


.info-box {

    padding: 28px;

    background:
        linear-gradient(
            145deg,
            #131313,
            #090909
        );

    border:
        1px solid #222;

}


.info-box h3 {

    font-family:
        "Space Grotesk";

    font-size: 20px;

}


.info-box p {

    margin-top: 12px;

    color: #666;

    font-size: 11px;

    line-height: 1.8;

}


.category-list {

    margin-top: 20px;

    display: flex;

    flex-wrap: wrap;

    gap: 8px;

}


.category {

    padding:
        9px 12px;

    color: #888;

    background: #101010;

    border:
        1px solid #252525;

    font-size: 8px;

    letter-spacing: 1px;

}


/* =========================================================
   FOOTER
========================================================= */

.footer {

    margin-top: 55px;

    padding-top: 20px;

    border-top:
        1px solid #1d1d1d;

    display: flex;

    justify-content: space-between;

    color: #444;

    font-size: 8px;

    letter-spacing: 1px;

}


/* =========================================================
   MOBILE MENU BUTTON
========================================================= */

.mobile-menu {

    display: none;

    width: 40px;

    height: 40px;

    border:
        1px solid #333;

    background: #111;

    color: white;

    cursor: pointer;

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width:1000px) {

    .cards {

        grid-template-columns:
            repeat(2,1fr);

    }

    .actions {

        grid-template-columns:
            repeat(2,1fr);

    }

    .info-grid {

        grid-template-columns:
            1fr;

    }

}


@media(max-width:750px) {

    .sidebar {

        transform:
            translateX(-100%);

        transition:
            transform .3s ease;

    }

    .sidebar.active {

        transform:
            translateX(0);

    }

    .main {

        margin-left: 0;

        padding:
            25px 18px 40px;

    }

    .mobile-menu {

        display: block;

    }

    .topbar {

        gap: 15px;

    }

    .user-box {

        display: none;

    }

}


@media(max-width:550px) {

    .cards {

        grid-template-columns:
            1fr;

    }

    .actions {

        grid-template-columns:
            1fr;

    }

    .intro {

        padding: 22px;

    }

    .footer {

        flex-direction:
            column;

        gap: 10px;

    }

}

</style>

</head>


<body>


<!-- =========================================================
     SIDEBAR
========================================================= -->

<aside
class="sidebar"
id="sidebar"
>


<div class="logo">

<small>
INDUSTRIAL POWER
</small>

<strong>
SHREE TRANSMISSION
</strong>

</div>


<div class="admin-label">
ADMIN PANEL
</div>


<nav class="menu">


<a
href="dashboard.php"
class="active"
>

<span class="menu-icon">
⌂
</span>

Dashboard

</a>


<a
href="products.php"
>

<span class="menu-icon">
◈
</span>

Products

</a>


<a
href="product_add.php"
>

<span class="menu-icon">
+
</span>

Add Product

</a>


<a
href="enquiries.php"
>

<span class="menu-icon">
✉
</span>

Enquiries

</a>


<a
href="index.php"
target="_blank"
>

<span class="menu-icon">
↗
</span>

View Website

</a>


<a
href="logout.php"
>

<span class="menu-icon">
⇥
</span>

Logout

</a>


</nav>


<div class="sidebar-bottom">

<div class="sidebar-line"></div>

<p>
SHREE TRANSMISSION<br>
POWER • MOTION • PERFORMANCE
</p>

</div>


</aside>


<!-- =========================================================
     MAIN
========================================================= -->

<main class="main">


<!-- =========================================================
     TOPBAR
========================================================= -->

<div class="topbar">


<div class="page-title">

<small>
ADMINISTRATION
</small>

<h1>
Dashboard
</h1>

</div>


<div style="
display:flex;
align-items:center;
gap:12px;
">


<button
class="mobile-menu"
id="mobileMenu"
>
☰
</button>


<div class="user-box">

<div class="user-avatar">

<?= strtoupper(
    substr(
        $admin_username,
        0,
        1
    )
) ?>

</div>


<div class="user-info">

<span>
LOGGED IN AS
</span>

<strong>
<?= htmlspecialchars(
    $admin_username
) ?>
</strong>

</div>

</div>


</div>


</div>


<!-- =========================================================
     INTRO
========================================================= -->

<section class="intro">

<h2>
Welcome back, <?= htmlspecialchars(
    $admin_username
) ?>
</h2>

<p>
Manage your Shree Transmission products,
customer enquiries and website content
from this administration panel.
</p>

</section>


<!-- =========================================================
     STATISTICS
========================================================= -->

<div class="section-title">
OVERVIEW
</div>


<div class="cards">


<!-- PRODUCTS -->

<div class="card">

<div class="card-top">

<div class="card-icon">
◈
</div>

</div>

<h3>
TOTAL PRODUCTS
</h3>

<strong>
<?= $product_count ?>
</strong>

</div>


<!-- ENQUIRIES -->

<div class="card">

<div class="card-top">

<div class="card-icon">
✉
</div>

</div>

<h3>
TOTAL ENQUIRIES
</h3>

<strong>
<?= $enquiry_count ?>
</strong>

</div>


<!-- CATEGORIES -->

<div class="card">

<div class="card-top">

<div class="card-icon">
⚙
</div>

</div>

<h3>
PRODUCT CATEGORIES
</h3>

<strong>
<?= $category_count ?>
</strong>

</div>


</div>


<!-- =========================================================
     QUICK ACTIONS
========================================================= -->

<div class="section-title">
QUICK ACTIONS
</div>


<div class="actions">


<a
href="product_add.php"
class="action"
>

<div class="action-info">

<strong>
Add New Product
</strong>

<span>
Add a product to your catalogue
</span>

</div>

<div class="action-arrow">
→
</div>

</a>


<a
href="products.php"
class="action"
>

<div class="action-info">

<strong>
Manage Products
</strong>

<span>
Edit or delete existing products
</span>

</div>

<div class="action-arrow">
→
</div>

</a>


<a
href="enquiries.php"
class="action"
>

<div class="action-info">

<strong>
View Enquiries
</strong>

<span>
Check customer enquiries
</span>

</div>

<div class="action-arrow">
→
</div>

</a>


<a
href="index.php"
target="_blank"
class="action"
>

<div class="action-info">

<strong>
View Website
</strong>

<span>
Open the public website
</span>

</div>

<div class="action-arrow">
↗
</div>

</a>


<a
href="search.php"
class="action"
>

<div class="action-info">

<strong>
Search Products
</strong>

<span>
Find products quickly
</span>

</div>

<div class="action-arrow">
→
</div>

</a>


<a
href="logout.php"
class="action"
>

<div class="action-info">

<strong>
Logout
</strong>

<span>
Securely leave admin panel
</span>

</div>

<div class="action-arrow">
⇥
</div>

</a>


</div>


<!-- =========================================================
     INFORMATION
========================================================= -->

<div class="section-title">
SHREE TRANSMISSION
</div>


<div class="info-grid">


<div class="info-box">

<h3>
Industrial Power Transmission
</h3>

<p>

Manage the complete Shree Transmission
product catalogue from this dashboard.
Your website supports multiple industrial
power transmission categories.

</p>


<div class="category-list">

<span class="category">
BELTS
</span>

<span class="category">
PULLEYS
</span>

<span class="category">
GEAR BOXES
</span>

<span class="category">
MOTORS
</span>

<span class="category">
CHAINS
</span>

<span class="category">
SPROCKETS
</span>

<span class="category">
COUPLINGS
</span>

</div>

</div>


<div class="info-box">

<h3>
System Status
</h3>

<p>

Admin authentication is active and
the dashboard is connected to your
product and enquiry database.

</p>

<div style="
margin-top:20px;
color:#777;
font-size:10px;
">

● Database Connected

</div>

<div style="
margin-top:10px;
color:#777;
font-size:10px;
">

● Admin Session Active

</div>

</div>


</div>


<!-- =========================================================
     FOOTER
========================================================= -->

<div class="footer">

<span>
© <?= date("Y") ?> SHREE TRANSMISSION
</span>

<span>
POWER • MOTION • PERFORMANCE
</span>

</div>


</main>


<!-- =========================================================
     JAVASCRIPT
========================================================= -->

<script>

/* =========================================================
   MOBILE SIDEBAR
========================================================= */

const mobileMenu =
    document.getElementById(
        "mobileMenu"
    );

const sidebar =
    document.getElementById(
        "sidebar"
    );


if (mobileMenu) {

    mobileMenu.addEventListener(
        "click",
        function () {

            sidebar.classList.toggle(
                "active"
            );

        }
    );

}


/* =========================================================
   3D CARD EFFECT
========================================================= */

const cards =
    document.querySelectorAll(
        ".card"
    );


cards.forEach(
    function(card) {

        card.addEventListener(
            "mousemove",
            function(event) {

                const rect =
                    card.getBoundingClientRect();

                const x =
                    event.clientX -
                    rect.left;

                const y =
                    event.clientY -
                    rect.top;

                const centerX =
                    rect.width / 2;

                const centerY =
                    rect.height / 2;

                const rotateX =
                    ((y - centerY) /
                    centerY) * -3;

                const rotateY =
                    ((x - centerX) /
                    centerX) * 3;

                card.style.transform =
                    `translateY(-8px)
                     rotateX(${rotateX}deg)
                     rotateY(${rotateY}deg)`;

            }
        );


        card.addEventListener(
            "mouseleave",
            function() {

                card.style.transform =
                    "";

            }
        );

    }
);

</script>


</body>

</html>