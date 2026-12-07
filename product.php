<?php

require_once "database.php";

/* =========================================================
   GET PRODUCT ID
========================================================= */

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php#products");
    exit;
}


/* =========================================================
   FETCH PRODUCT
========================================================= */

$stmt = $conn->prepare(
    "SELECT *
     FROM products
     WHERE id = ?
     LIMIT 1"
);

if (!$stmt) {
    die("Database Error: " . $conn->error);
}

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

$product = $result->fetch_assoc();

$stmt->close();


/* =========================================================
   PRODUCT NOT FOUND
========================================================= */

if (!$product) {
    header("Location: index.php#products");
    exit;
}


/* =========================================================
   PRODUCT DATA
========================================================= */

$product_name = $product['product_name'] ?? 'Product';

$category = $product['category'] ?? 'Industrial Product';

$product_code = $product['product_code'] ?? '';

$description = $product['description'] ?? '';

$specifications = $product['specifications'] ?? '';

$image = trim($product['image'] ?? '');


/* =========================================================
   IMAGE PATH
========================================================= */

/*
   Database ma image aa rite hoy:

   product_123.jpg
   OR
   uploads/product_123.jpg

   banne handle thashe.
*/

$image_path = "";

if ($image !== "") {

    $image = str_replace("\\", "/", $image);

    $image = basename($image);

    $image_path = "uploads/" . $image;
}


/* =========================================================
   CHECK IMAGE EXISTS
========================================================= */

$image_exists = false;

if ($image_path !== "") {

    $server_image_path =
        __DIR__ . DIRECTORY_SEPARATOR . "uploads" .
        DIRECTORY_SEPARATOR . $image;

    if (is_file($server_image_path)) {

        $image_exists = true;

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<meta
    name="description"
    content="<?= htmlspecialchars($product_name) ?> - Shree Transmission"
>

<title>
<?= htmlspecialchars($product_name) ?> | Shree Transmission
</title>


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

    background:
        radial-gradient(
            circle at 15% 15%,
            rgba(255,255,255,.06),
            transparent 30%
        ),
        radial-gradient(
            circle at 85% 70%,
            rgba(255,255,255,.04),
            transparent 30%
        ),
        #050505;

    color: #fff;

    font-family:
        "Segoe UI",
        Arial,
        sans-serif;

    min-height: 100vh;
}


/* =========================================================
   NAVBAR
========================================================= */

.navbar {

    position: sticky;

    top: 0;

    z-index: 1000;

    height: 78px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 0 6%;

    background:
        rgba(5,5,5,.88);

    backdrop-filter: blur(18px);

    border-bottom:
        1px solid rgba(255,255,255,.08);
}


.brand {

    color: white;

    text-decoration: none;

    display: flex;

    flex-direction: column;

    line-height: 1;
}


.brand span {

    color: #777;

    font-size: 10px;

    letter-spacing: 4px;
}


.brand strong {

    margin-top: 5px;

    font-size: 16px;

    letter-spacing: 2px;
}


.nav-links {

    display: flex;

    align-items: center;

    gap: 30px;
}


.nav-links a {

    color: #888;

    text-decoration: none;

    font-size: 12px;

    letter-spacing: 1px;

    transition: .3s;
}


.nav-links a:hover {

    color: white;
}


.nav-quote {

    color: #000 !important;

    background: white;

    padding: 12px 18px;

    font-weight: 700;
}


.menu-toggle {

    display: none;

    border: 1px solid #333;

    background: transparent;

    color: white;

    padding: 8px 11px;

    cursor: pointer;
}


/* =========================================================
   PAGE
========================================================= */

.product-page {

    max-width: 1350px;

    margin: auto;

    padding:
        70px 6% 100px;
}


/* =========================================================
   BREADCRUMB
========================================================= */

.breadcrumb {

    display: flex;

    align-items: center;

    gap: 10px;

    margin-bottom: 45px;

    color: #555;

    font-size: 11px;

    letter-spacing: 1px;
}


.breadcrumb a {

    color: #777;

    text-decoration: none;
}


.breadcrumb a:hover {

    color: white;
}


.breadcrumb .current {

    color: #aaa;

    max-width: 300px;

    overflow: hidden;

    text-overflow: ellipsis;

    white-space: nowrap;
}


/* =========================================================
   PRODUCT GRID
========================================================= */

.product-layout {

    display: grid;

    grid-template-columns:
        1.05fr .95fr;

    gap: 70px;

    align-items: start;
}


/* =========================================================
   IMAGE AREA
========================================================= */

.product-visual {

    position: relative;

    min-height: 600px;

    display: flex;

    align-items: center;

    justify-content: center;

    overflow: hidden;

    background:
        radial-gradient(
            circle,
            #1b1b1b 0%,
            #0b0b0b 55%,
            #050505 100%
        );

    border:
        1px solid #292929;

    box-shadow:
        0 30px 90px
        rgba(0,0,0,.45);

    perspective: 1000px;
}


.product-visual::before {

    content: "";

    position: absolute;

    width: 420px;

    height: 420px;

    border-radius: 50%;

    border:
        1px solid rgba(255,255,255,.06);

    box-shadow:
        0 0 100px
        rgba(255,255,255,.04);
}


.product-visual::after {

    content: "";

    position: absolute;

    width: 260px;

    height: 1px;

    background:
        rgba(255,255,255,.12);

    transform:
        rotate(-25deg);
}


/* =========================================================
   PRODUCT IMAGE
========================================================= */

.product-image {

    position: relative;

    z-index: 2;

    display: block;

    width: auto;

    max-width: 85%;

    height: auto;

    max-height: 520px;

    object-fit: contain;

    filter:
        drop-shadow(
            0 30px 35px
            rgba(0,0,0,.65)
        );

    transition:
        transform .5s ease;
}


.product-visual:hover
.product-image {

    transform:
        scale(1.04)
        rotateY(-3deg)
        rotateX(2deg);
}


/* =========================================================
   NO IMAGE
========================================================= */

.no-image {

    position: relative;

    z-index: 2;

    width: 240px;

    height: 240px;

    display: flex;

    align-items: center;

    justify-content: center;

    text-align: center;

    color: #555;

    border:
        1px solid #292929;

    background: #0b0b0b;

    font-size: 11px;

    letter-spacing: 2px;
}


/* =========================================================
   IMAGE LABEL
========================================================= */

.image-label {

    position: absolute;

    left: 25px;

    bottom: 22px;

    z-index: 5;

    color: #555;

    font-size: 9px;

    letter-spacing: 3px;
}


/* =========================================================
   PRODUCT INFORMATION
========================================================= */

.product-info {

    padding-top: 10px;
}


.category-label {

    display: inline-block;

    color: #777;

    font-size: 10px;

    letter-spacing: 4px;

    text-transform: uppercase;

    margin-bottom: 18px;
}


.product-title {

    font-size:
        clamp(42px,5vw,76px);

    line-height: .94;

    letter-spacing: -3px;

    margin-bottom: 25px;
}


.product-description {

    color: #888;

    font-size: 15px;

    line-height: 1.9;

    max-width: 650px;

    margin-bottom: 30px;
}


/* =========================================================
   PRODUCT CODE
========================================================= */

.product-code {

    display: inline-flex;

    align-items: center;

    gap: 12px;

    padding: 10px 14px;

    margin-bottom: 35px;

    border:
        1px solid #292929;

    background: #0b0b0b;

    color: #777;

    font-family: monospace;

    font-size: 11px;
}


.product-code strong {

    color: #ddd;
}


/* =========================================================
   QUOTE BUTTON
========================================================= */

.quote-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 12px;

    padding:
        17px 28px;

    background: white;

    color: black;

    text-decoration: none;

    font-size: 12px;

    font-weight: 800;

    letter-spacing: 1px;

    transition:
        transform .3s,
        box-shadow .3s;
}


.quote-btn:hover {

    transform:
        translateY(-4px);

    box-shadow:
        0 20px 45px
        rgba(255,255,255,.10);
}


/* =========================================================
   DETAILS
========================================================= */

.details-section {

    margin-top: 100px;

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 25px;
}


.detail-card {

    padding: 35px;

    background:
        linear-gradient(
            145deg,
            #171717,
            #090909
        );

    border:
        1px solid #292929;

    box-shadow:
        0 20px 60px
        rgba(0,0,0,.25);
}


.detail-card h2 {

    margin-bottom: 22px;

    font-size: 19px;
}


.detail-card h2 span {

    display: block;

    color: #555;

    font-size: 9px;

    letter-spacing: 3px;

    margin-bottom: 8px;
}


.detail-text {

    color: #888;

    line-height: 1.9;

    font-size: 13px;

    white-space: pre-line;
}


.specifications {

    white-space: pre-line;

    color: #999;

    line-height: 2;

    font-size: 13px;
}


.empty-spec {

    color: #555;
}


/* =========================================================
   CTA
========================================================= */

.bottom-cta {

    margin-top: 70px;

    padding: 45px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 30px;

    background:
        linear-gradient(
            120deg,
            #191919,
            #080808
        );

    border:
        1px solid #292929;
}


.bottom-cta h2 {

    font-size: 28px;
}


.bottom-cta p {

    margin-top: 8px;

    color: #666;

    font-size: 12px;
}


/* =========================================================
   FOOTER
========================================================= */

.footer {

    margin-top: 100px;

    padding:
        30px 6%;

    border-top:
        1px solid #1d1d1d;

    display: flex;

    justify-content: space-between;

    color: #555;

    font-size: 10px;

    letter-spacing: 1px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width: 900px) {

    .nav-links {

        display: none;

        position: absolute;

        top: 78px;

        left: 0;

        width: 100%;

        padding: 20px 6%;

        flex-direction: column;

        align-items: flex-start;

        background: #080808;

        border-bottom:
            1px solid #292929;
    }


    .nav-links.active {

        display: flex;
    }


    .menu-toggle {

        display: block;
    }


    .product-layout {

        grid-template-columns: 1fr;

        gap: 40px;
    }


    .product-visual {

        min-height: 500px;
    }


    .details-section {

        grid-template-columns: 1fr;
    }

}


@media(max-width: 600px) {

    .product-page {

        padding:
            45px 5% 70px;
    }


    .product-title {

        letter-spacing: -2px;
    }


    .product-visual {

        min-height: 380px;
    }


    .product-visual::before {

        width: 280px;

        height: 280px;
    }


    .product-image {

        max-height: 340px;

        max-width: 90%;
    }


    .detail-card {

        padding: 25px;
    }


    .bottom-cta {

        flex-direction: column;

        align-items: flex-start;

        padding: 30px;
    }


    .quote-btn {

        width: 100%;
    }


    .footer {

        flex-direction: column;

        gap: 10px;
    }

}

</style>

</head>


<body>


<!-- =====================================================
     NAVBAR
===================================================== -->

<header class="navbar">

<a
href="index.php"
class="brand"
>

<span>
SHREE
</span>

<strong>
TRANSMISSION
</strong>

</a>


<nav
class="nav-links"
id="navLinks"
>

<a href="index.php">
HOME
</a>

<a href="index.php#products">
PRODUCTS
</a>

<a href="index.php#about">
ABOUT
</a>

<a href="contact.php">
CONTACT
</a>

<a
href="contact.php"
class="nav-quote"
>
GET QUOTE
</a>

</nav>


<button
class="menu-toggle"
id="menuToggle"
aria-label="Open menu"
>
☰
</button>

</header>


<!-- =====================================================
     PRODUCT PAGE
===================================================== -->

<main class="product-page">


<!-- =====================================================
     BREADCRUMB
===================================================== -->

<div class="breadcrumb">

<a href="index.php">
Home
</a>

<span>/</span>

<a href="index.php#products">
Products
</a>

<span>/</span>

<span class="current">
<?= htmlspecialchars($product_name) ?>
</span>

</div>


<!-- =====================================================
     PRODUCT MAIN
===================================================== -->

<section class="product-layout">


<!-- =====================================================
     IMAGE
===================================================== -->

<div class="product-visual">

<?php if ($image_exists): ?>

<img
    src="<?= htmlspecialchars($image_path) ?>"
    alt="<?= htmlspecialchars($product_name) ?>"
    class="product-image"
    onerror="this.style.display='none'; document.getElementById('imageError').style.display='flex';"
>

<div
    id="imageError"
    class="no-image"
    style="display:none;"
>
IMAGE<br>
COULD NOT BE LOADED
</div>

<?php else: ?>

<div class="no-image">

PRODUCT IMAGE<br>
NOT AVAILABLE

</div>

<?php endif; ?>


<div class="image-label">
SHREE TRANSMISSION / PRODUCT
</div>

</div>


<!-- =====================================================
     PRODUCT INFORMATION
===================================================== -->

<div class="product-info">

<div class="category-label">

<?= htmlspecialchars($category) ?>

</div>


<h1 class="product-title">

<?= htmlspecialchars($product_name) ?>

</h1>


<?php if ($description !== ""): ?>

<p class="product-description">

<?= nl2br(
    htmlspecialchars($description)
) ?>

</p>

<?php endif; ?>


<?php if ($product_code !== ""): ?>

<div class="product-code">

<span>
PRODUCT CODE
</span>

<strong>
<?= htmlspecialchars($product_code) ?>
</strong>

</div>

<?php endif; ?>


<a
href="contact.php?product=<?= urlencode($product_name) ?>"
class="quote-btn"
>
REQUEST A QUOTE →
</a>

</div>

</section>


<!-- =====================================================
     DETAILS
===================================================== -->

<section class="details-section">


<div class="detail-card">

<h2>

<span>
PRODUCT
</span>

Description

</h2>


<div class="detail-text">

<?php if ($description !== ""): ?>

<?= nl2br(
    htmlspecialchars($description)
) ?>

<?php else: ?>

Product details are available from
our Shree Transmission team.

<?php endif; ?>

</div>

</div>


<div class="detail-card">

<h2>

<span>
TECHNICAL
</span>

Specifications

</h2>


<div class="specifications">

<?php if ($specifications !== ""): ?>

<?= nl2br(
    htmlspecialchars($specifications)
) ?>

<?php else: ?>

<span class="empty-spec">
Technical specifications available on request.
</span>

<?php endif; ?>

</div>

</div>

</section>


<!-- =====================================================
     CTA
===================================================== -->

<section class="bottom-cta">

<div>

<h2>
Need This Product?
</h2>

<p>
Send us your requirement and our team
will get back to you.
</p>

</div>


<a
href="contact.php?product=<?= urlencode($product_name) ?>"
class="quote-btn"
>
GET PRODUCT QUOTE →
</a>

</section>


</main>


<!-- =====================================================
     FOOTER
===================================================== -->

<footer class="footer">

<span>
© <?= date("Y") ?> SHREE TRANSMISSION
</span>

<span>
INDUSTRIAL POWER TRANSMISSION SOLUTIONS
</span>

</footer>


<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>

const menuToggle =
    document.getElementById("menuToggle");

const navLinks =
    document.getElementById("navLinks");


if (menuToggle && navLinks) {

    menuToggle.addEventListener(
        "click",
        function () {

            navLinks.classList.toggle("active");

        }
    );


    document
        .querySelectorAll(".nav-links a")
        .forEach(function (link) {

            link.addEventListener(
                "click",
                function () {

                    navLinks.classList.remove("active");

                }
            );

        });

}

</script>


</body>

</html>