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
   MESSAGE
========================================================= */

$message = "";


/* =========================================================
   FORM SUBMIT
========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /* =====================================================
       GET FORM DATA
    ===================================================== */

    $category = trim($_POST['category'] ?? '');
    $product_name = trim($_POST['product_name'] ?? '');
    $product_code = trim($_POST['product_code'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $specifications = trim($_POST['specifications'] ?? '');

    /* =====================================================
       VALIDATION
    ===================================================== */

    if ($category === "" || $product_name === "") {

        $message = "Product category and product name are required.";

    } else {

        /* =================================================
           IMAGE NAME
        ================================================= */

        $image_name = "";


        /* =================================================
           UPLOAD DIRECTORY
           IMPORTANT:
           This creates:

           shree transmission/
               uploads/
        ================================================= */

        $upload_dir = __DIR__ . DIRECTORY_SEPARATOR . "uploads";


        /* =================================================
           CREATE UPLOAD FOLDER
        ================================================= */

        if (!is_dir($upload_dir)) {

            if (!mkdir($upload_dir, 0755, true)) {

                $message = "Unable to create uploads folder.";

            }

        }


        /* =================================================
           IMAGE UPLOAD
        ================================================= */

        if (
            $message === "" &&
            isset($_FILES['image']) &&
            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            /* =============================================
               UPLOAD ERROR
            ============================================= */

            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {

                $message = "There was an error uploading the image.";

            } else {

                /* =========================================
                   ALLOWED EXTENSIONS
                ========================================= */

                $allowed = [
                    'jpg',
                    'jpeg',
                    'png',
                    'webp'
                ];


                $original_name = $_FILES['image']['name'];

                $extension = strtolower(
                    pathinfo(
                        $original_name,
                        PATHINFO_EXTENSION
                    )
                );


                /* =========================================
                   CHECK EXTENSION
                ========================================= */

                if (!in_array($extension, $allowed, true)) {

                    $message =
                        "Only JPG, JPEG, PNG and WEBP images are allowed.";

                }

                /* =========================================
                   CHECK SIZE
                ========================================= */

                elseif (
                    $_FILES['image']['size'] > 5 * 1024 * 1024
                ) {

                    $message =
                        "Image must be smaller than 5MB.";

                }

                /* =========================================
                   UPLOAD
                ========================================= */

                else {

                    /*
                     * Generate unique filename
                     */

                    $image_name =
                        uniqid("product_", true)
                        . "."
                        . $extension;


                    /*
                     * Full server path
                     */

                    $destination =
                        $upload_dir
                        . DIRECTORY_SEPARATOR
                        . $image_name;


                    /*
                     * Move uploaded file
                     */

                    if (
                        !move_uploaded_file(
                            $_FILES['image']['tmp_name'],
                            $destination
                        )
                    ) {

                        $message =
                            "Image upload failed. Please check the uploads folder.";

                        $image_name = "";

                    }

                }

            }

        }


        /* =================================================
           INSERT PRODUCT
        ================================================= */

        if ($message === "") {

            $stmt = $conn->prepare(
                "INSERT INTO products
                (
                    category,
                    product_name,
                    product_code,
                    description,
                    specifications,
                    image
                )
                VALUES
                (?, ?, ?, ?, ?, ?)"
            );


            if (!$stmt) {

                $message =
                    "Database error: "
                    . $conn->error;

            } else {

                $stmt->bind_param(
                    "ssssss",
                    $category,
                    $product_name,
                    $product_code,
                    $description,
                    $specifications,
                    $image_name
                );


                if ($stmt->execute()) {

                    /*
                     * Product successfully added
                     */

                    header(
                        "Location: products.php"
                    );

                    exit;

                } else {

                    $message =
                        "Product could not be added: "
                        . $stmt->error;


                    /*
                     * If database insert fails,
                     * delete uploaded image
                     */

                    if ($image_name !== "") {

                        $uploaded_file =
                            $upload_dir
                            . DIRECTORY_SEPARATOR
                            . $image_name;


                        if (is_file($uploaded_file)) {

                            unlink($uploaded_file);

                        }

                    }

                }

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
Add Product | Shree Transmission
</title>


<style>

* {

    box-sizing: border-box;

    margin: 0;

    padding: 0;

}


body {

    background: #080808;

    color: white;

    font-family: Arial, sans-serif;

    padding: 40px;

}


.container {

    width: 100%;

    max-width: 850px;

    margin: auto;

}


.back {

    display: inline-block;

    margin-bottom: 30px;

    color: #888;

    text-decoration: none;

    font-size: 13px;

}


.back:hover {

    color: white;

}


h1 {

    font-size: 32px;

    margin-bottom: 30px;

}


.error {

    margin-bottom: 25px;

    padding: 15px;

    background: #291313;

    border: 1px solid #5c2929;

    color: #ff9b9b;

    font-size: 13px;

}


.form-box {

    padding: 35px;

    background: #111;

    border: 1px solid #292929;

}


.form-group {

    margin-bottom: 22px;

}


label {

    display: block;

    margin-bottom: 8px;

    color: #999;

    font-size: 12px;

    letter-spacing: 1px;

}


input,
select,
textarea {

    width: 100%;

    padding: 14px;

    background: #080808;

    color: white;

    border: 1px solid #333;

    outline: none;

    font-family: Arial, sans-serif;

}


input:focus,
select:focus,
textarea:focus {

    border-color: #777;

}


select {

    cursor: pointer;

}


textarea {

    min-height: 140px;

    resize: vertical;

}


input[type="file"] {

    padding: 12px;

    cursor: pointer;

}


button {

    padding: 15px 30px;

    border: none;

    background: white;

    color: black;

    font-size: 12px;

    font-weight: bold;

    letter-spacing: 1px;

    cursor: pointer;

}


button:hover {

    background: #ddd;

}


@media(max-width:600px) {

    body {

        padding: 20px;

    }


    .form-box {

        padding: 20px;

    }


    h1 {

        font-size: 26px;

    }

}

</style>

</head>


<body>


<div class="container">


<a
href="products.php"
class="back"
>
← Back to Products
</a>


<h1>
Add New Product
</h1>


<?php if ($message !== ""): ?>

<div class="error">

<?= htmlspecialchars($message) ?>

</div>

<?php endif; ?>


<form
method="POST"
enctype="multipart/form-data"
class="form-box"
>


<!-- CATEGORY -->

<div class="form-group">

<label>
PRODUCT CATEGORY *
</label>

<select
name="category"
required
>

<option value="">
Select Category
</option>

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

foreach ($categories as $cat):

?>

<option
value="<?= htmlspecialchars($cat) ?>"
<?= (
    ($_POST['category'] ?? '') === $cat
) ? 'selected' : '' ?>
>

<?= htmlspecialchars($cat) ?>

</option>

<?php endforeach; ?>

</select>

</div>


<!-- PRODUCT NAME -->

<div class="form-group">

<label>
PRODUCT NAME *
</label>

<input
type="text"
name="product_name"
placeholder="Enter product name"
value="<?= htmlspecialchars(
    $_POST['product_name'] ?? ''
) ?>"
required
>

</div>


<!-- PRODUCT CODE -->

<div class="form-group">

<label>
PRODUCT CODE
</label>

<input
type="text"
name="product_code"
placeholder="Enter product code"
value="<?= htmlspecialchars(
    $_POST['product_code'] ?? ''
) ?>"
>

</div>


<!-- DESCRIPTION -->

<div class="form-group">

<label>
DESCRIPTION
</label>

<textarea
name="description"
placeholder="Enter product description"
><?= htmlspecialchars(
    $_POST['description'] ?? ''
) ?></textarea>

</div>


<!-- SPECIFICATIONS -->

<div class="form-group">

<label>
SPECIFICATIONS
</label>

<textarea
name="specifications"
placeholder="Size, Material, Application, etc."
><?= htmlspecialchars(
    $_POST['specifications'] ?? ''
) ?></textarea>

</div>


<!-- IMAGE -->

<div class="form-group">

<label>
PRODUCT IMAGE
</label>

<input
type="file"
name="image"
accept=".jpg,.jpeg,.png,.webp"
>

</div>


<!-- SAVE -->

<button
type="submit"
>
SAVE PRODUCT
</button>


</form>


</div>


</body>

</html>