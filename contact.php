<?php

require_once "database.php";

$success = "";
$error = "";


/* =========================================================
   LOAD PRODUCTS
========================================================= */

$products = [];

$product_result = $conn->query(
    "SELECT id, product_name
     FROM products
     ORDER BY product_name ASC"
);

if ($product_result) {

    while ($product = $product_result->fetch_assoc()) {

        $products[] = $product;

    }
}


/* =========================================================
   FORM SUBMISSION
========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");

    $mobile = trim($_POST["mobile"] ?? "");

    $email = trim($_POST["email"] ?? "");

    $product_id = $_POST["product_id"] ?? "";

    $quantity = trim($_POST["quantity"] ?? "");

    $message = trim($_POST["message"] ?? "");


    /* -----------------------------------------------------
       VALIDATION
    ----------------------------------------------------- */

    if (
        $name === "" ||
        $mobile === "" ||
        $message === ""
    ) {

        $error =
            "Please fill all required fields.";

    } elseif (
        !preg_match(
            "/^[0-9+\-\s]{10,15}$/",
            $mobile
        )
    ) {

        $error =
            "Please enter a valid mobile number.";

    } elseif (
        $email !== "" &&
        !filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        $error =
            "Please enter a valid email address.";

    } else {


        /* -------------------------------------------------
           PRODUCT ID
        ------------------------------------------------- */

        $product_id_value = null;

        if (
            $product_id !== "" &&
            is_numeric($product_id)
        ) {

            $product_id_value =
                (int)$product_id;

        }


        /* -------------------------------------------------
           QUANTITY
        ------------------------------------------------- */

        $quantity_value = null;

        if (
            $quantity !== "" &&
            is_numeric($quantity)
        ) {

            $quantity_value =
                (int)$quantity;

        }


        /* -------------------------------------------------
           INSERT ENQUIRY
        ------------------------------------------------- */

        $stmt = $conn->prepare(
            "INSERT INTO enquiries
            (
                product_id,
                customer_name,
                mobile,
                email,
                quantity,
                message,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?, 'New')"
        );


        if ($stmt) {

            $stmt->bind_param(
                "isssis",
                $product_id_value,
                $name,
                $mobile,
                $email,
                $quantity_value,
                $message
            );


            if ($stmt->execute()) {

                $success =
                    "Thank you! Your enquiry has been submitted successfully.";

                /* Clear form values */

                $name = "";
                $mobile = "";
                $email = "";
                $product_id = "";
                $quantity = "";
                $message = "";

            } else {

                $error =
                    "Unable to submit enquiry. Please try again.";

            }


            $stmt->close();

        } else {

            $error =
                "Database error. Please try again.";

        }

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

<title>
Contact | Shree Transmission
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


<!-- =====================================================
     MAIN CSS
====================================================== -->

<link
rel="stylesheet"
href="style.css"
>


<style>

/* =========================================================
   CONTACT PAGE
========================================================= */

.contact-page {

    min-height: 100vh;

    padding:
        150px 7% 100px;

    background:
        radial-gradient(
            circle at 80% 20%,
            rgba(255,255,255,.07),
            transparent 35%
        ),
        #050505;

}


/* =========================================================
   WRAPPER
========================================================= */

.contact-wrapper {

    max-width: 1200px;

    margin: auto;

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 70px;

    align-items: start;

}


/* =========================================================
   LEFT CONTENT
========================================================= */

.contact-title span {

    color: #666;

    font-size: 10px;

    letter-spacing: 5px;

}


.contact-title h1 {

    font-family:
        "Space Grotesk",
        sans-serif;

    font-size:
        clamp(45px, 6vw, 80px);

    line-height: .95;

    margin: 20px 0;

}


.contact-title h1 em {

    color: #666;

    font-style: normal;

}


.contact-title p {

    color: #777;

    line-height: 1.8;

    max-width: 550px;

    font-size: 14px;

}


/* =========================================================
   CONTACT INFORMATION
========================================================= */

.contact-info {

    margin-top: 50px;

}


.info-box {

    padding: 20px 0;

    border-bottom:
        1px solid #222;

}


.info-box small {

    color: #555;

    letter-spacing: 2px;

    font-size: 9px;

}


.info-box p {

    color: #aaa;

    margin-top: 8px;

    font-size: 13px;

}


/* =========================================================
   FORM
========================================================= */

.contact-form {

    position: relative;

    padding: 40px;

    background:
        linear-gradient(
            145deg,
            #181818,
            #090909
        );

    border:
        1px solid #292929;

    box-shadow:
        0 25px 70px
        rgba(0,0,0,.35);

    transform-style:
        preserve-3d;

    transition:
        transform .4s ease,
        border-color .4s ease;

}


.contact-form:hover {

    border-color: #444;

    transform:
        translateY(-5px);

}


.contact-form::before {

    content: "";

    position: absolute;

    width: 180px;

    height: 180px;

    right: -80px;

    top: -80px;

    border:
        1px solid #333;

    border-radius: 50%;

    pointer-events: none;

}


.contact-form h2 {

    position: relative;

    z-index: 2;

    margin-bottom: 30px;

    font-family:
        "Space Grotesk";

    font-size: 26px;

}


/* =========================================================
   FORM GROUP
========================================================= */

.form-group {

    margin-bottom: 20px;

}


.form-group label {

    display: block;

    margin-bottom: 8px;

    color: #777;

    font-size: 10px;

    letter-spacing: 2px;

}


.form-group input,
.form-group textarea,
.form-group select {

    width: 100%;

    padding: 15px;

    background: #050505;

    color: white;

    border:
        1px solid #333;

    outline: none;

    font-family: inherit;

    transition:
        border-color .3s,
        box-shadow .3s;

}


.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {

    border-color: #888;

    box-shadow:
        0 0 0 3px
        rgba(255,255,255,.03);

}


.form-group select {

    cursor: pointer;

}


.form-group select option {

    background: #111;

    color: white;

}


.form-group textarea {

    min-height: 150px;

    resize: vertical;

}


/* =========================================================
   TWO COLUMN FORM
========================================================= */

.form-row {

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 15px;

}


/* =========================================================
   SUBMIT BUTTON
========================================================= */

.submit-btn {

    width: 100%;

    padding: 17px;

    border: none;

    background: white;

    color: black;

    font-weight: 700;

    letter-spacing: 1px;

    cursor: pointer;

    transition:
        transform .3s,
        box-shadow .3s;

}


.submit-btn:hover {

    transform:
        translateY(-4px);

    box-shadow:
        0 15px 30px
        rgba(255,255,255,.08);

}


/* =========================================================
   ALERTS
========================================================= */

.alert {

    position: relative;

    z-index: 5;

    padding: 15px;

    margin-bottom: 20px;

    font-size: 12px;

    line-height: 1.5;

}


.success {

    background:
        #102417;

    color:
        #9be0aa;

    border:
        1px solid #275c35;

}


.error {

    background:
        #291313;

    color:
        #ff9b9b;

    border:
        1px solid #5c2929;

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width: 800px) {

    .contact-page {

        padding:
            120px 5% 70px;

    }

    .contact-wrapper {

        grid-template-columns:
            1fr;

        gap: 45px;

    }

}


@media(max-width: 500px) {

    .contact-form {

        padding: 25px 20px;

    }

    .form-row {

        grid-template-columns:
            1fr;

        gap: 0;

    }

    .contact-title h1 {

        font-size: 48px;

    }

}

</style>

</head>


<body>


<!-- =========================================================
     NAVBAR
========================================================= -->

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


<nav id="mainNav">

<a href="index.php">
Home
</a>

<a href="index.php#products">
Products
</a>

<a href="index.php#about">
About
</a>

<a href="contact.php">
Contact
</a>

</nav>


<div class="nav-actions">

<a
href="contact.php"
class="nav-quote"
>
GET QUOTE
</a>


<button
class="menu-toggle"
id="menuToggle"
type="button"
>
☰
</button>

</div>

</header>


<!-- =========================================================
     CONTACT SECTION
========================================================= -->

<section class="contact-page">


<div class="contact-wrapper">


<!-- =====================================================
     LEFT SIDE
====================================================== -->

<div class="contact-title">

<span>
GET IN TOUCH
</span>


<h1>

LET'S TALK

<em>
TRANSMISSION.
</em>

</h1>


<p>

Have a requirement for industrial belts,
pulleys, gear boxes, motors, chains,
sprockets or couplings?

Send us your requirement and our team
will get back to you.

</p>


<div class="contact-info">


<div class="info-box">

<small>
PHONE
</small>

<p>
+91 88665 27839 <br>

+91 83061 55994
</p>

</div>


<div class="info-box">

<small>
EMAIL
</small>

<p>
info@shreetransmission.com
</p>

</div>


<div class="info-box">

<small>
LOCATION
</small>

<p>
India
</p>

</div>


</div>

</div>


<!-- =====================================================
     RIGHT SIDE FORM
====================================================== -->

<div class="contact-form">


<h2>
Send Enquiry
</h2>


<?php if ($success): ?>

<div class="alert success">

<?= htmlspecialchars($success) ?>

</div>

<?php endif; ?>


<?php if ($error): ?>

<div class="alert error">

<?= htmlspecialchars($error) ?>

</div>

<?php endif; ?>


<form
method="POST"
action=""
>


<!-- NAME -->

<div class="form-group">

<label>
NAME *
</label>

<input
type="text"
name="name"
value="<?= htmlspecialchars($name ?? '') ?>"
placeholder="Enter your full name"
required
>

</div>


<!-- MOBILE -->

<div class="form-group">

<label>
MOBILE *
</label>

<input
type="tel"
name="mobile"
value="<?= htmlspecialchars($mobile ?? '') ?>"
placeholder="Enter mobile number"
required
maxlength="15"
>

</div>


<!-- EMAIL -->

<div class="form-group">

<label>
EMAIL
</label>

<input
type="email"
name="email"
value="<?= htmlspecialchars($email ?? '') ?>"
placeholder="Enter email address"
>

</div>


<!-- PRODUCT + QUANTITY -->

<div class="form-row">


<div class="form-group">

<label>
PRODUCT
</label>

<select name="product_id">

<option value="">
Select Product
</option>


<?php foreach ($products as $product): ?>

<option
value="<?= (int)$product['id'] ?>"
<?= (
    isset($product_id) &&
    $product_id == $product['id']
)
    ? "selected"
    : ""
?>
>

<?= htmlspecialchars(
    $product['product_name']
) ?>

</option>

<?php endforeach; ?>

</select>

</div>


<div class="form-group">

<label>
QUANTITY
</label>

<input
type="number"
name="quantity"
value="<?= htmlspecialchars($quantity ?? '') ?>"
placeholder="Qty"
min="1"
>

</div>


</div>


<!-- MESSAGE -->

<div class="form-group">

<label>
YOUR REQUIREMENT *
</label>

<textarea
name="message"
required
placeholder="Enter product name, quantity and requirement..."
><?= htmlspecialchars($message ?? '') ?></textarea>

</div>


<!-- SUBMIT -->

<button
type="submit"
class="submit-btn"
>

SUBMIT ENQUIRY →

</button>


</form>

</div>


</div>

</section>


<script src="script.js"></script>


</body>

</html>