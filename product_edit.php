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
   PRODUCT ID
========================================================= */

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {

    header("Location: products.php");
    exit;
}


/* =========================================================
   GET PRODUCT
========================================================= */

$stmt = $conn->prepare(
    "SELECT * FROM products WHERE id = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

$product = $result->fetch_assoc();

$stmt->close();


if (!$product) {

    header("Location: products.php");
    exit;
}


/* =========================================================
   VARIABLES
========================================================= */

$error = "";
$success = "";

$product_name =
    $product["product_name"] ?? "";

$category =
    $product["category"] ?? "";

$product_code =
    $product["product_code"] ?? "";

$description =
    $product["description"] ?? "";

$specifications =
    $product["specifications"] ?? "";

$current_image =
    $product["image"] ?? "";


/* =========================================================
   FORM SUBMIT
========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    $product_name =
        trim($_POST["product_name"] ?? "");

    $category =
        trim($_POST["category"] ?? "");

    $product_code =
        trim($_POST["product_code"] ?? "");

    $description =
        trim($_POST["description"] ?? "");

    $specifications =
        trim($_POST["specifications"] ?? "");


    /* -----------------------------------------------------
       REQUIRED VALIDATION
    ----------------------------------------------------- */

    if (
        $product_name === "" ||
        $category === ""
    ) {

        $error =
            "Product name and category are required.";

    } else {


        $new_image =
            $current_image;

        $uploaded_new_image = false;


        /* -------------------------------------------------
           IMAGE UPLOAD
        ------------------------------------------------- */

        if (
            isset($_FILES["image"]) &&
            $_FILES["image"]["error"]
            !== UPLOAD_ERR_NO_FILE
        ) {


            if (
                $_FILES["image"]["error"]
                !== UPLOAD_ERR_OK
            ) {

                $error =
                    "There was a problem uploading the image.";

            } else {


                $allowed_extensions = [
                    "jpg",
                    "jpeg",
                    "png",
                    "webp"
                ];


                $extension =
                    strtolower(
                        pathinfo(
                            $_FILES["image"]["name"],
                            PATHINFO_EXTENSION
                        )
                    );


                /* -----------------------------------------
                   EXTENSION
                ----------------------------------------- */

                if (
                    !in_array(
                        $extension,
                        $allowed_extensions,
                        true
                    )
                ) {

                    $error =
                        "Only JPG, JPEG, PNG and WEBP images are allowed.";

                }


                /* -----------------------------------------
                   SIZE
                ----------------------------------------- */

                elseif (
                    $_FILES["image"]["size"]
                    > 5 * 1024 * 1024
                ) {

                    $error =
                        "Image must be smaller than 5 MB.";

                }


                else {


                    $upload_dir =
                        "../uploads/";


                    if (
                        !is_dir($upload_dir)
                    ) {

                        mkdir(
                            $upload_dir,
                            0755,
                            true
                        );

                    }


                    /* -------------------------------------
                       NEW FILE NAME
                    ------------------------------------- */

                    $new_image =
                        "product_" .
                        uniqid() .
                        "." .
                        $extension;


                    $upload_path =
                        $upload_dir .
                        $new_image;


                    /* -------------------------------------
                       MOVE IMAGE
                    ------------------------------------- */

                    if (
                        move_uploaded_file(
                            $_FILES["image"]["tmp_name"],
                            $upload_path
                        )
                    ) {

                        $uploaded_new_image = true;

                    } else {

                        $error =
                            "Image upload failed.";

                    }

                }

            }

        }


        /* -------------------------------------------------
           UPDATE DATABASE
        ------------------------------------------------- */

        if ($error === "") {


            $update = $conn->prepare(
                "UPDATE products
                 SET
                    product_name = ?,
                    category = ?,
                    product_code = ?,
                    description = ?,
                    specifications = ?,
                    image = ?
                 WHERE id = ?"
            );


            if (!$update) {

                $error =
                    "Database error. Please try again.";

            } else {


                $update->bind_param(
                    "ssssssi",
                    $product_name,
                    $category,
                    $product_code,
                    $description,
                    $specifications,
                    $new_image,
                    $id
                );


                if ($update->execute()) {


                    /* -------------------------------------
                       DELETE OLD IMAGE
                       ONLY AFTER DATABASE UPDATE
                    ------------------------------------- */

                    if (
                        $uploaded_new_image &&
                        !empty($current_image) &&
                        $current_image !== $new_image
                    ) {


                        $old_file =
                            "../uploads/" .
                            $current_image;


                        if (
                            is_file($old_file)
                        ) {

                            unlink($old_file);

                        }

                    }


                    $current_image =
                        $new_image;


                    $success =
                        "Product updated successfully.";


                } else {


                    /* -------------------------------------
                       REMOVE NEW IMAGE IF DB UPDATE FAILS
                    ------------------------------------- */

                    if (
                        $uploaded_new_image &&
                        !empty($new_image)
                    ) {


                        $new_file =
                            "../uploads/" .
                            $new_image;


                        if (
                            is_file($new_file)
                        ) {

                            unlink($new_file);

                        }

                    }


                    $error =
                        "Unable to update product.";

                }


                $update->close();

            }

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
Edit Product | Shree Transmission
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

    min-height: 100vh;

    background:
        radial-gradient(
            circle at 80% 10%,
            rgba(255,255,255,.06),
            transparent 30%
        ),
        #050505;

    color: white;

    font-family:
        "Segoe UI",
        Arial,
        sans-serif;

    padding: 35px;

}


/* =========================================================
   CONTAINER
========================================================= */

.container {

    max-width: 1100px;

    margin: auto;

}


/* =========================================================
   HEADER
========================================================= */

.header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 20px;

    margin-bottom: 35px;

}


.header small {

    display: block;

    color: #555;

    font-size: 9px;

    letter-spacing: 4px;

    margin-bottom: 8px;

}


.header h1 {

    font-size: 34px;

    letter-spacing: -1px;

}


.back {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    padding: 12px 18px;

    color: #888;

    text-decoration: none;

    border: 1px solid #292929;

    font-size: 12px;

    transition: .3s;

}


.back:hover {

    color: white;

    border-color: #555;

}


/* =========================================================
   ALERT
========================================================= */

.alert {

    padding: 15px 18px;

    margin-bottom: 25px;

    font-size: 12px;

}


.success {

    background: #102417;

    color: #9be0aa;

    border: 1px solid #275c35;

}


.error {

    background: #291313;

    color: #ff9b9b;

    border: 1px solid #5c2929;

}


/* =========================================================
   FORM GRID
========================================================= */

.form-wrapper {

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 20px;

}


.form-card {

    background:
        linear-gradient(
            145deg,
            #171717,
            #090909
        );

    border: 1px solid #292929;

    padding: 30px;

    box-shadow:
        0 25px 70px
        rgba(0,0,0,.30);

}


.full {

    grid-column: 1 / -1;

}


/* =========================================================
   CARD TITLE
========================================================= */

.card-title {

    margin-bottom: 25px;

}


.card-title h2 {

    font-size: 18px;

    font-weight: 600;

}


.card-title p {

    margin-top: 6px;

    color: #555;

    font-size: 11px;

}


/* =========================================================
   FORM GROUP
========================================================= */

.group {

    margin-bottom: 20px;

}


.group:last-child {

    margin-bottom: 0;

}


label {

    display: block;

    margin-bottom: 8px;

    color: #777;

    font-size: 10px;

    letter-spacing: 2px;

}


input,
select,
textarea {

    width: 100%;

    padding: 15px;

    background: #080808;

    color: white;

    border: 1px solid #303030;

    outline: none;

    font-family: inherit;

    font-size: 13px;

    transition:
        border-color .3s,
        box-shadow .3s;

}


input:focus,
select:focus,
textarea:focus {

    border-color: #777;

    box-shadow:
        0 0 0 3px
        rgba(255,255,255,.025);

}


select {

    cursor: pointer;

}


select option {

    background: #111;

    color: white;

}


textarea {

    min-height: 150px;

    resize: vertical;

}


/* =========================================================
   CURRENT IMAGE
========================================================= */

.image-box {

    padding: 20px;

    border: 1px dashed #333;

    background: #090909;

    text-align: center;

}


.current-image {

    display: block;

    width: 220px;

    height: 180px;

    margin: auto;

    object-fit: contain;

    background: #050505;

    border: 1px solid #333;

}


.no-image {

    width: 220px;

    height: 180px;

    margin: auto;

    display: flex;

    align-items: center;

    justify-content: center;

    border: 1px solid #292929;

    color: #555;

    font-size: 11px;

}


/* =========================================================
   IMAGE PREVIEW
========================================================= */

.preview {

    display: none;

    margin-top: 20px;

}


.preview img {

    width: 180px;

    height: 150px;

    object-fit: contain;

    background: #050505;

    border: 1px solid #333;

}


/* =========================================================
   IMAGE HELP
========================================================= */

.help {

    margin-top: 8px;

    color: #555;

    font-size: 10px;

}


/* =========================================================
   ACTIONS
========================================================= */

.actions {

    display: flex;

    justify-content: flex-end;

    gap: 12px;

    margin-top: 25px;

}


.cancel {

    padding:
        14px 22px;

    color: #888;

    text-decoration: none;

    border: 1px solid #292929;

    font-size: 12px;

}


.update {

    padding:
        14px 28px;

    border: none;

    background: white;

    color: black;

    font-size: 12px;

    font-weight: 700;

    cursor: pointer;

    transition:
        transform .3s,
        box-shadow .3s;

}


.update:hover {

    transform:
        translateY(-3px);

    box-shadow:
        0 15px 30px
        rgba(255,255,255,.08);

}


/* =========================================================
   MOBILE
========================================================= */

@media(max-width: 800px) {

    body {

        padding: 20px;

    }


    .header {

        flex-direction:
            column;

        align-items:
            flex-start;

    }


    .form-wrapper {

        grid-template-columns:
            1fr;

    }


    .full {

        grid-column: auto;

    }

}


@media(max-width: 500px) {

    .form-card {

        padding: 22px;

    }


    .actions {

        flex-direction:
            column;

    }


    .cancel,
    .update {

        width: 100%;

        text-align: center;

    }

}

</style>

</head>


<body>


<div class="container">


<!-- =====================================================
     HEADER
====================================================== -->

<div class="header">

<div>

<small>
PRODUCT MANAGEMENT
</small>

<h1>
Edit Product
</h1>

</div>


<a
href="products.php"
class="back"
>
← Back to Products
</a>

</div>


<!-- =====================================================
     ALERTS
====================================================== -->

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
enctype="multipart/form-data"
>


<div class="form-wrapper">


<!-- =====================================================
     BASIC INFORMATION
====================================================== -->

<div class="form-card">


<div class="card-title">

<h2>
Basic Information
</h2>

<p>
Update the main product information.
</p>

</div>


<!-- PRODUCT NAME -->

<div class="group">

<label>
PRODUCT NAME *
</label>

<input
type="text"
name="product_name"
value="<?= htmlspecialchars($product_name) ?>"
required
>

</div>


<!-- CATEGORY -->

<div class="group">

<label>
CATEGORY *
</label>


<?php

$categories = [

    "Belts",
    "Pulleys",
    "Gear Boxes",
    "Motors",
    "Chains",
    "Sprockets",
    "Couplings"

];

?>


<select
name="category"
required
>

<option value="">
Select Category
</option>


<?php foreach (
    $categories
    as $cat
): ?>

<option
value="<?= htmlspecialchars($cat) ?>"
<?= $category === $cat
    ? "selected"
    : "" ?>
>

<?= htmlspecialchars($cat) ?>

</option>

<?php endforeach; ?>


</select>

</div>


<!-- PRODUCT CODE -->

<div class="group">

<label>
PRODUCT CODE
</label>

<input
type="text"
name="product_code"
value="<?= htmlspecialchars($product_code) ?>"
placeholder="Example: ST-VB-001"
>

</div>


</div>


<!-- =====================================================
     CURRENT IMAGE
====================================================== -->

<div class="form-card">


<div class="card-title">

<h2>
Product Image
</h2>

<p>
Current image and replacement image.
</p>

</div>


<div class="image-box">


<?php if (!empty($current_image)): ?>

<img
src="../uploads/<?= htmlspecialchars($current_image) ?>"
class="current-image"
id="currentImage"
alt="Current product image"
>

<?php else: ?>

<div
class="no-image"
id="currentImage"
>
NO IMAGE
</div>

<?php endif; ?>


<div
class="preview"
id="previewBox"
>

<img
id="previewImage"
alt="New image preview"
>

</div>


</div>


<div class="group" style="margin-top:20px;">


<label>
CHANGE IMAGE
</label>


<input
type="file"
name="image"
id="imageInput"
accept=".jpg,.jpeg,.png,.webp"
>


<div class="help">

JPG, JPEG, PNG or WEBP • Maximum 5 MB

</div>


</div>


</div>


<!-- =====================================================
     DESCRIPTION
====================================================== -->

<div class="form-card">


<div class="card-title">

<h2>
Description
</h2>

<p>
Update the product description.
</p>

</div>


<div class="group">

<label>
PRODUCT DESCRIPTION
</label>

<textarea
name="description"
placeholder="Enter product description..."
><?= htmlspecialchars($description) ?></textarea>

</div>


</div>


<!-- =====================================================
     SPECIFICATIONS
====================================================== -->

<div class="form-card">


<div class="card-title">

<h2>
Specifications
</h2>

<p>
Update technical specifications.
</p>

</div>


<div class="group">

<label>
TECHNICAL SPECIFICATIONS
</label>

<textarea
name="specifications"
placeholder="Example:
Material:
Size:
Application:
Brand:
Model:
Speed:
Capacity:"
><?= htmlspecialchars($specifications) ?></textarea>

</div>


</div>


</div>


<!-- =====================================================
     ACTIONS
====================================================== -->

<div class="actions">


<a
href="products.php"
class="cancel"
>
CANCEL
</a>


<button
type="submit"
class="update"
>
UPDATE PRODUCT →
</button>


</div>


</form>


</div>


<!-- =====================================================
     JAVASCRIPT
====================================================== -->

<script>

const imageInput =
    document.getElementById(
        "imageInput"
    );

const previewBox =
    document.getElementById(
        "previewBox"
    );

const previewImage =
    document.getElementById(
        "previewImage"
    );


imageInput.addEventListener(
    "change",
    function () {


        const file =
            this.files[0];


        if (!file) {

            previewBox.style.display =
                "none";

            return;

        }


        /* Maximum 5 MB */

        if (
            file.size >
            5 * 1024 * 1024
        ) {

            alert(
                "Image size must be less than 5 MB."
            );

            this.value = "";

            previewBox.style.display =
                "none";

            return;

        }


        const allowed = [
            "image/jpeg",
            "image/png",
            "image/webp"
        ];


        if (
            !allowed.includes(
                file.type
            )
        ) {

            alert(
                "Please select a JPG, PNG or WEBP image."
            );

            this.value = "";

            previewBox.style.display =
                "none";

            return;

        }


        const reader =
            new FileReader();


        reader.onload =
            function (event) {

                previewImage.src =
                    event.target.result;

                previewBox.style.display =
                    "block";

            };


        reader.readAsDataURL(file);

    }

);

</script>


</body>

</html>