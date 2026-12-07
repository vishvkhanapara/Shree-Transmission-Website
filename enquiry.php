<?php

require_once "database.php";

$product_id = intval($_GET['product'] ?? $_POST['product_id'] ?? 0);

$product = null;

if ($product_id > 0) {

    $stmt = $conn->prepare(
        "SELECT * FROM products
         WHERE id = ?
         LIMIT 1"
    );

    $stmt->bind_param("i", $product_id);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    }
}


$success = "";
$error = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_name =
        trim($_POST['customer_name']);

    $mobile =
        trim($_POST['mobile']);

    $email =
        trim($_POST['email']);

    $quantity =
        trim($_POST['quantity']);

    $message =
        trim($_POST['message']);


    if ($customer_name == "" || $mobile == "") {

        $error =
            "Please enter your name and mobile number.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO enquiries
            (
                product_id,
                customer_name,
                mobile,
                email,
                quantity,
                message
            )
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "isssss",
            $product_id,
            $customer_name,
            $mobile,
            $email,
            $quantity,
            $message
        );

        if ($stmt->execute()) {

            $success =
                "Your enquiry has been submitted successfully.";

        } else {

            $error =
                "Something went wrong. Please try again.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Get Quote | Shree Transmission
</title>

<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {

    background: #070707;

    color: white;

    font-family: Arial, sans-serif;

    min-height: 100vh;
}

.container {

    max-width: 900px;

    margin: auto;

    padding: 70px 25px;
}

.header {

    text-align: center;

    margin-bottom: 50px;
}

.header p {

    color: #777;

    font-size: 12px;

    letter-spacing: 4px;
}

.header h1 {

    font-size:
        clamp(35px,5vw,60px);

    margin-top: 15px;
}

.form-box {

    background:
        linear-gradient(
        145deg,
        #1b1b1b,
        #0b0b0b);

    border: 1px solid #292929;

    padding: 45px;
}

.product-selected {

    padding: 20px;

    background: #111;

    border: 1px solid #292929;

    margin-bottom: 30px;

    color: #aaa;
}

.product-selected strong {

    color: white;
}

.form-row {

    display: grid;

    grid-template-columns:
        repeat(2,1fr);

    gap: 20px;
}

.form-group {

    margin-bottom: 22px;
}

.form-group label {

    display: block;

    color: #aaa;

    margin-bottom: 8px;

    font-size: 13px;
}

input,
textarea {

    width: 100%;

    padding: 15px;

    background: #080808;

    color: white;

    border: 1px solid #333;

    outline: none;
}

input:focus,
textarea:focus {

    border-color: #888;
}

textarea {

    min-height: 140px;

    resize: vertical;
}

button {

    width: 100%;

    padding: 17px;

    background: white;

    color: black;

    border: none;

    cursor: pointer;

    font-weight: bold;

    letter-spacing: 1px;
}

.success {

    background: #12301c;

    border: 1px solid #285f38;

    color: #9de4ae;

    padding: 15px;

    margin-bottom: 25px;
}

.error {

    background: #321414;

    border: 1px solid #622929;

    color: #ff9a9a;

    padding: 15px;

    margin-bottom: 25px;
}

.back {

    display: block;

    margin-top: 25px;

    text-align: center;

    color: #777;

    text-decoration: none;
}

@media(max-width:600px) {

    .form-box {

        padding: 25px;
    }

    .form-row {

        grid-template-columns: 1fr;
    }

}

</style>

</head>

<body>


<div class="container">


<div class="header">

<p>
SHREE TRANSMISSION
</p>

<h1>
Get a Quote
</h1>

</div>


<div class="form-box">


<?php if ($success): ?>

<div class="success">

<?= htmlspecialchars($success) ?>

</div>

<?php endif; ?>


<?php if ($error): ?>

<div class="error">

<?= htmlspecialchars($error) ?>

</div>

<?php endif; ?>


<?php if ($product): ?>

<div class="product-selected">

Selected Product:

<strong>
<?= htmlspecialchars(
    $product['product_name']
) ?>
</strong>

<br>

Category:
<?= htmlspecialchars(
    $product['category']
) ?>

</div>

<?php endif; ?>


<form method="POST">

<input
    type="hidden"
    name="product_id"
    value="<?= $product_id ?>"
>


<div class="form-row">


<div class="form-group">

<label>
Your Name *
</label>

<input
    type="text"
    name="customer_name"
    required
>

</div>


<div class="form-group">

<label>
Mobile Number *
</label>

<input
    type="tel"
    name="mobile"
    required
    maxlength="15"
>

</div>


</div>


<div class="form-row">


<div class="form-group">

<label>
Email
</label>

<input
    type="email"
    name="email"
>

</div>


<div class="form-group">

<label>
Quantity
</label>

<input
    type="text"
    name="quantity"
    placeholder="e.g. 10 pcs"
>

</div>


</div>


<div class="form-group">

<label>
Requirement / Message
</label>

<textarea
    name="message"
    placeholder="Tell us about your requirement..."
></textarea>

</div>


<button type="submit">
SUBMIT ENQUIRY
</button>

</form>


<a
    href="index.php"
    class="back"
>
← Back to Website
</a>


</div>

</div>

</body>

</html>