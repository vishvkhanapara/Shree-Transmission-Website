<?php

require_once "database.php";

/*
|--------------------------------------------------------------------------
| GET CATEGORY
|--------------------------------------------------------------------------
*/

$category = trim($_GET['category'] ?? '');


/*
|--------------------------------------------------------------------------
| ALLOWED CATEGORIES
|--------------------------------------------------------------------------
*/

$allowed_categories = [
    "Belts",
    "Pulleys",
    "Gear Boxes",
    "Motors",
    "Chains",
    "Sprockets",
    "Couplings"
];


/*
|--------------------------------------------------------------------------
| CHECK CATEGORY
|--------------------------------------------------------------------------
*/

if (
    $category === "" ||
    !in_array($category, $allowed_categories, true)
) {
    header("Location: index.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| GET PRODUCTS
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    "SELECT
        id,
        category,
        product_name,
        product_code,
        description,
        image,
        created_at
     FROM products
     WHERE category = ?
     ORDER BY id DESC"
);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("s", $category);

$stmt->execute();

$result = $stmt->get_result();


/*
|--------------------------------------------------------------------------
| IMAGE PATH FUNCTION
|--------------------------------------------------------------------------
|
| Database માં image value નીચેમાંથી કોઈ પણ હોઈ શકે:
|
| filename.jpg
| uploads/filename.jpg
| ./uploads/filename.jpg
| ../uploads/filename.jpg
|
|--------------------------------------------------------------------------
*/

function getProductImage($image)
{
    $image = trim((string)$image);

    if ($image === "") {
        return "";
    }

    

    $filename = basename($image);

    if ($filename === "" || $filename === "." || $filename === "..") {
        return "";
    }

    /*
    |---------------------------------------------------------------
    | category.php જે folder માં છે ત્યાં uploads folder
    | હોવું જોઈએ.
    |
    | Example:
    |
    | project/
    | ├── category.php
    | ├── product.php
    | ├── index.php
    | ├── uploads/
    | │   └── product_xxx.jpg
    |
    |---------------------------------------------------------------
    */

    $relative_path = "uploads/" . $filename;

    /*
    |---------------------------------------------------------------
    | Check file exists on server
    |---------------------------------------------------------------
    */

    $physical_path = __DIR__ . DIRECTORY_SEPARATOR . "uploads" .
                     DIRECTORY_SEPARATOR . $filename;

    if (is_file($physical_path)) {
        return $relative_path;
    }

    return "";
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

<title>
<?= htmlspecialchars($category) ?> | Shree Transmission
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


/* =========================================================
   BODY
========================================================= */

body {

    background:
        radial-gradient(
            circle at 80% 10%,
            rgba(255,255,255,.06),
            transparent 30%
        ),
        #050505;

    color: #fff;

    font-family:
        "Segoe UI",
        Arial,
        Helvetica,
        sans-serif;

    min-height: 100vh;

}


/* =========================================================
   NAVBAR
========================================================= */

.navbar {

    position: sticky;

    top: 0;

    z-index: 999;

    width: 100%;

    min-height: 78px;

    padding: 0 6%;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 30px;

    background:
        rgba(5,5,5,.96);

    border-bottom:
        1px solid #252525;

    backdrop-filter:
        blur(12px);

}


.logo {

    color: white;

    text-decoration: none;

    font-size: 19px;

    font-weight: 800;

    letter-spacing: 2px;

    white-space: nowrap;

}


.navbar nav {

    display: flex;

    align-items: center;

    justify-content: flex-end;

    gap: 18px;

    flex-wrap: wrap;

}


.navbar nav a {

    color: #888;

    text-decoration: none;

    font-size: 11px;

    letter-spacing: 1px;

    transition: .3s;

}


.navbar nav a:hover {

    color: white;

}


/* =========================================================
   HERO
========================================================= */

.hero {

    position: relative;

    padding:
        110px 7%
        90px;

    text-align: center;

    overflow: hidden;

    background:

        radial-gradient(
            circle at 50% 20%,
            rgba(255,255,255,.12),
            transparent 35%
        ),

        radial-gradient(
            circle at 20% 80%,
            rgba(255,255,255,.05),
            transparent 30%
        ),

        #070707;

}


.hero::before {

    content: "";

    position: absolute;

    width: 400px;

    height: 400px;

    border-radius: 50%;

    border:
        1px solid #242424;

    top: -200px;

    left: 50%;

    transform:
        translateX(-50%);

}


.hero-content {

    position: relative;

    z-index: 2;

}


.hero-label {

    color: #666;

    font-size: 11px;

    letter-spacing: 5px;

    margin-bottom: 20px;

}


.hero h1 {

    font-size:
        clamp(42px, 7vw, 85px);

    line-height: .95;

    font-weight: 800;

    text-transform: uppercase;

}


.hero h1 span {

    display: block;

    color: #555;

}


.hero-description {

    max-width: 650px;

    margin:
        25px auto 0;

    color: #777;

    line-height: 1.8;

    font-size: 14px;

}


/* =========================================================
   PRODUCTS SECTION
========================================================= */

.products-section {

    padding:
        80px 7%
        110px;

    max-width: 1500px;

    margin: auto;

}


.section-top {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 35px;

    gap: 20px;

}


.section-title {

    color: #666;

    font-size: 11px;

    letter-spacing: 4px;

}


.product-count {

    color: #555;

    font-size: 12px;

}


/* =========================================================
   PRODUCT GRID
========================================================= */

.product-grid {

    display: grid;

    grid-template-columns:
        repeat(3, minmax(0, 1fr));

    gap: 25px;

}


/* =========================================================
   PRODUCT CARD
========================================================= */

.product-card {

    position: relative;

    display: block;

    overflow: hidden;

    color: white;

    text-decoration: none;

    background:
        linear-gradient(
            145deg,
            #1a1a1a,
            #080808
        );

    border:
        1px solid #292929;

    transition:
        transform .4s ease,
        border-color .4s ease,
        box-shadow .4s ease;

}


.product-card:hover {

    transform:
        translateY(-10px);

    border-color:
        #666;

    box-shadow:
        0 25px 70px
        rgba(0,0,0,.75);

}


/* =========================================================
   IMAGE BOX
========================================================= */

.product-image {

    width: 100%;

    height: 280px;

    display: flex;

    align-items: center;

    justify-content: center;

    overflow: hidden;

    background:
        radial-gradient(
            circle at center,
            #1b1b1b,
            #080808
        );

    border-bottom:
        1px solid #252525;

}


.product-image img {

    width: 100%;

    height: 100%;

    object-fit: contain;

    padding: 20px;

    display: block;

    transition:
        transform .5s ease;

}


.product-card:hover
.product-image img {

    transform:
        scale(1.06);

}


/* =========================================================
   NO IMAGE
========================================================= */

.no-image {

    width: 100%;

    height: 100%;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    color: #444;

    font-size: 12px;

    letter-spacing: 3px;

    text-align: center;

}


.no-image span {

    margin-top: 8px;

    color: #333;

    font-size: 9px;

    letter-spacing: 1px;

}


/* =========================================================
   PRODUCT INFO
========================================================= */

.product-info {

    padding: 25px;

}


.product-code {

    display: block;

    color: #666;

    font-size: 10px;

    letter-spacing: 3px;

    margin-bottom: 10px;

}


.product-info h2 {

    font-size: 23px;

    margin-bottom: 12px;

    line-height: 1.2;

}


.product-info p {

    color: #777;

    font-size: 13px;

    line-height: 1.7;

    min-height: 44px;

}


/* =========================================================
   BUTTON
========================================================= */

.view-btn {

    display: inline-block;

    margin-top: 22px;

    padding:
        12px 18px;

    background: white;

    color: black;

    font-size: 11px;

    font-weight: 800;

    letter-spacing: 1px;

    transition: .3s;

}


.product-card:hover
.view-btn {

    padding-left: 25px;

}


/* =========================================================
   EMPTY
========================================================= */

.empty {

    grid-column:
        1 / -1;

    padding:
        100px 20px;

    text-align: center;

    border:
        1px solid #222;

    background:
        #0b0b0b;

}


.empty h2 {

    font-size: 28px;

    margin-bottom: 15px;

}


.empty p {

    color: #666;

    font-size: 14px;

}


/* =========================================================
   BACK BUTTON
========================================================= */

.back-btn {

    display: inline-block;

    margin-top: 35px;

    color: #777;

    text-decoration: none;

    font-size: 12px;

    letter-spacing: 1px;

    transition: .3s;

}


.back-btn:hover {

    color: white;

}


/* =========================================================
   FOOTER
========================================================= */

footer {

    padding:
        55px 20px;

    text-align: center;

    color: #555;

    border-top:
        1px solid #202020;

    font-size: 12px;

    letter-spacing: 1px;

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1100px) {

    .navbar {

        padding:
            20px 5%;

        align-items:
            flex-start;

    }


    .navbar nav {

        justify-content:
            flex-end;

    }


    .product-grid {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

    }

}


@media (max-width: 700px) {

    .navbar {

        flex-direction:
            column;

        align-items:
            center;

        text-align:
            center;

    }


    .navbar nav {

        justify-content:
            center;

        gap: 12px;

    }


    .hero {

        padding:
            80px 20px;

    }


    .products-section {

        padding:
            60px 20px 80px;

    }


    .product-grid {

        grid-template-columns:
            1fr;

    }


    .product-image {

        height: 250px;

    }


    .section-top {

        flex-direction:
            column;

        align-items:
            flex-start;

    }

}


@media (max-width: 450px) {

    .logo {

        font-size: 16px;

    }


    .navbar nav a {

        font-size: 10px;

    }


    .hero h1 {

        font-size: 40px;

    }


    .product-info h2 {

        font-size: 21px;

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
        class="logo"
    >
        SHREE TRANSMISSION
    </a>


    <nav>

        <a href="index.php">
            HOME
        </a>

        <a href="category.php?category=Belts">
            BELTS
        </a>

        <a href="category.php?category=Pulleys">
            PULLEYS
        </a>

        <a href="category.php?category=<?= urlencode('Gear Boxes') ?>">
            GEAR BOXES
        </a>

        <a href="category.php?category=Motors">
            MOTORS
        </a>

        <a href="category.php?category=Chains">
            CHAINS
        </a>

        <a href="category.php?category=Sprockets">
            SPROCKETS
        </a>

        <a href="category.php?category=Couplings">
            COUPLINGS
        </a>

    </nav>

</header>


<!-- =====================================================
     HERO
===================================================== -->

<section class="hero">

    <div class="hero-content">


        <div class="hero-label">
            SHREE TRANSMISSION
        </div>


        <h1>

            <?= htmlspecialchars($category) ?>

            <span>
                PRODUCTS
            </span>

        </h1>


        <p class="hero-description">

            Explore our range of industrial
            transmission products designed for
            reliable performance, efficiency
            and long-term operation.

        </p>


    </div>

</section>


<!-- =====================================================
     PRODUCTS
===================================================== -->

<section class="products-section">


    <div class="section-top">


        <div class="section-title">

            PRODUCTS /
            <?= strtoupper(htmlspecialchars($category)) ?>

        </div>


        <div class="product-count">

            <?= (int)$result->num_rows ?>

            Product<?= $result->num_rows == 1 ? '' : 's' ?>

        </div>


    </div>


    <div class="product-grid">


        <?php if ($result->num_rows > 0): ?>


            <?php while ($product = $result->fetch_assoc()): ?>


                <?php

                /*
                |--------------------------------------------------------------------------
                | GET IMAGE PATH
                |--------------------------------------------------------------------------
                */

                $product_image =
                    getProductImage(
                        $product['image'] ?? ''
                    );


                /*
                |--------------------------------------------------------------------------
                | DESCRIPTION
                |--------------------------------------------------------------------------
                */

                $description =
                    trim(
                        $product['description'] ?? ''
                    );


                ?>


                <!-- =================================================
                     PRODUCT CARD
                ================================================= -->

                <a
                    href="product.php?id=<?= (int)$product['id'] ?>"
                    class="product-card"
                >


                    <!-- =================================================
                         PRODUCT IMAGE
                    ================================================= -->

                    <div class="product-image">


                        <?php if ($product_image !== ""): ?>


                            <img
                                src="<?= htmlspecialchars($product_image) ?>"
                                alt="<?= htmlspecialchars($product['product_name']) ?>"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >


                            <div
                                class="no-image"
                                style="display:none;"
                            >

                                IMAGE NOT FOUND

                                <span>
                                    <?= htmlspecialchars($product['image']) ?>
                                </span>

                            </div>


                        <?php else: ?>


                            <div class="no-image">

                                NO IMAGE

                                <span>
                                    Image not available
                                </span>

                            </div>


                        <?php endif; ?>


                    </div>


                    <!-- =================================================
                         PRODUCT INFORMATION
                    ================================================= -->

                    <div class="product-info">


                        <?php if (!empty($product['product_code'])): ?>


                            <span class="product-code">

                                <?= htmlspecialchars(
                                    $product['product_code']
                                ) ?>

                            </span>


                        <?php endif; ?>


                        <h2>

                            <?= htmlspecialchars(
                                $product['product_name']
                            ) ?>

                        </h2>


                        <p>


                            <?php if ($description !== ''): ?>


                                <?= htmlspecialchars(
                                    mb_substr(
                                        $description,
                                        0,
                                        120
                                    )
                                ) ?>


                                <?php if (
                                    mb_strlen($description) > 120
                                ): ?>

                                    ...

                                <?php endif; ?>


                            <?php else: ?>


                                Industrial transmission
                                product from Shree Transmission.


                            <?php endif; ?>


                        </p>


                        <span class="view-btn">

                            VIEW PRODUCT →

                        </span>


                    </div>


                </a>


            <?php endwhile; ?>


        <?php else: ?>


            <!-- =================================================
                 EMPTY
            ================================================= -->

            <div class="empty">


                <h2>
                    No Products Available
                </h2>


                <p>

                    Products in this category
                    will be available soon.

                </p>


                <a
                    href="index.php"
                    class="back-btn"
                >

                    ← BACK TO HOME

                </a>


            </div>


        <?php endif; ?>


    </div>


</section>


<!-- =====================================================
     FOOTER
===================================================== -->

<footer>

    <strong>
        SHREE TRANSMISSION
    </strong>

    <br>
    <br>

    Industrial Transmission Products & Solutions

</footer>


</body>

</html>

<?php

$stmt->close();

?>