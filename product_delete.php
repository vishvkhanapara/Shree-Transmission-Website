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
   GET PRODUCT IMAGE
========================================================= */

$stmt = $conn->prepare(
    "SELECT image
     FROM products
     WHERE id = ?"
);

$stmt->bind_param(
    "i",
    $id
);

$stmt->execute();

$result =
    $stmt->get_result();

$product =
    $result->fetch_assoc();

$stmt->close();


/* =========================================================
   PRODUCT NOT FOUND
========================================================= */

if (!$product) {

    header("Location: products.php");

    exit;
}


/* =========================================================
   DELETE PRODUCT
========================================================= */

$delete = $conn->prepare(
    "DELETE FROM products
     WHERE id = ?"
);

$delete->bind_param(
    "i",
    $id
);


if ($delete->execute()) {


    /* =====================================================
       DELETE PRODUCT IMAGE
    ===================================================== */

    if (!empty($product['image'])) {


        $image_path =
            "../uploads/" .
            basename($product['image']);


        if (is_file($image_path)) {

            unlink($image_path);

        }

    }

}


$delete->close();


/* =========================================================
   BACK TO PRODUCTS
========================================================= */

header("Location: products.php");

exit;

?>