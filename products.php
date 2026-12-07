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
   SEARCH
========================================================= */

$search = trim($_GET['search'] ?? "");


/* =========================================================
   GET PRODUCTS
========================================================= */

if ($search !== "") {

    $stmt = $conn->prepare(
        "SELECT *
         FROM products
         WHERE product_name LIKE ?
         OR category LIKE ?
         OR product_code LIKE ?
         ORDER BY id DESC"
    );

    $searchTerm = "%" . $search . "%";

    $stmt->bind_param(
        "sss",
        $searchTerm,
        $searchTerm,
        $searchTerm
    );

    $stmt->execute();

    $result = $stmt->get_result();

} else {

    $result = $conn->query(
        "SELECT *
         FROM products
         ORDER BY id DESC"
    );

}


/* =========================================================
   TOTAL PRODUCT COUNT
========================================================= */

$count_result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM products"
);

$total_products = 0;

if ($count_result) {

    $count_row = $count_result->fetch_assoc();

    $total_products =
        (int)$count_row['total'];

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
Products | Shree Transmission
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
            rgba(255,255,255,.05),
            transparent 30%
        ),
        #050505;

    color: white;

    font-family:
        "Segoe UI",
        Arial,
        sans-serif;

    min-height: 100vh;

    padding: 35px;

}


/* =========================================================
   MAIN CONTAINER
========================================================= */

.container {

    max-width: 1400px;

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

    margin-bottom: 30px;

}


.header-left h1 {

    font-size: 34px;

    letter-spacing: -1px;

}


.header-left p {

    color: #666;

    margin-top: 7px;

    font-size: 13px;

}


/* =========================================================
   HEADER BUTTONS
========================================================= */

.header-actions {

    display: flex;

    align-items: center;

    gap: 12px;

}


.dashboard-btn {

    color: #888;

    text-decoration: none;

    border:
        1px solid #252525;

    padding:
        12px 18px;

    font-size: 12px;

    transition: .3s;

}


.dashboard-btn:hover {

    color: white;

    border-color: #555;

}


.add-btn {

    display: inline-block;

    background: white;

    color: black;

    text-decoration: none;

    padding:
        13px 22px;

    font-size: 12px;

    font-weight: 700;

    transition:
        transform .3s,
        box-shadow .3s;

}


.add-btn:hover {

    transform:
        translateY(-3px);

    box-shadow:
        0 15px 30px
        rgba(255,255,255,.08);

}


/* =========================================================
   STAT CARD
========================================================= */

.stats {

    margin-bottom: 25px;

}


.stat-card {

    display: inline-block;

    min-width: 190px;

    padding: 22px;

    background:
        linear-gradient(
            145deg,
            #181818,
            #090909
        );

    border:
        1px solid #292929;

    box-shadow:
        0 15px 40px
        rgba(0,0,0,.25);

}


.stat-card span {

    display: block;

    color: #666;

    font-size: 10px;

    letter-spacing: 2px;

}


.stat-card strong {

    display: block;

    margin-top: 8px;

    font-size: 32px;

}


/* =========================================================
   SEARCH AREA
========================================================= */

.search-box {

    display: flex;

    gap: 10px;

    margin-bottom: 25px;

}


.search-box input {

    flex: 1;

    max-width: 450px;

    padding:
        14px 16px;

    background: #0c0c0c;

    border:
        1px solid #292929;

    color: white;

    outline: none;

}


.search-box input:focus {

    border-color: #666;

}


.search-btn {

    padding:
        14px 22px;

    border: none;

    background: #fff;

    color: #000;

    font-weight: 700;

    cursor: pointer;

}


.clear-btn {

    display: flex;

    align-items: center;

    padding:
        0 16px;

    color: #777;

    text-decoration: none;

    border:
        1px solid #292929;

    font-size: 12px;

}


.clear-btn:hover {

    color: white;

}


/* =========================================================
   TABLE
========================================================= */

.table-box {

    overflow-x: auto;

    border:
        1px solid #252525;

    background:
        linear-gradient(
            145deg,
            #111,
            #080808
        );

    box-shadow:
        0 25px 70px
        rgba(0,0,0,.35);

}


table {

    width: 100%;

    min-width: 1000px;

    border-collapse:
        collapse;

}


thead {

    background: #101010;

}


th {

    padding: 17px;

    color: #666;

    font-size: 10px;

    letter-spacing: 2px;

    text-align: left;

    border-bottom:
        1px solid #292929;

}


td {

    padding: 17px;

    color: #bbb;

    border-bottom:
        1px solid #1d1d1d;

    vertical-align: middle;

}


tbody tr {

    transition:
        background .3s,
        transform .3s;

}


tbody tr:hover {

    background:
        rgba(255,255,255,.025);

}


/* =========================================================
   PRODUCT IMAGE
========================================================= */

.product-img {

    width: 70px;

    height: 70px;

    object-fit: contain;

    display: block;

    padding: 5px;

    border:
        1px solid #333;

    background: #111;

    transition:
        transform .3s,
        border-color .3s;

}


.product-img:hover {

    transform:
        scale(1.08);

    border-color: #666;

}


/* =========================================================
   NO IMAGE
========================================================= */

.no-image {

    width: 70px;

    height: 70px;

    display: flex;

    align-items: center;

    justify-content: center;

    border:
        1px solid #292929;

    background: #111;

    color: #555;

    font-size: 9px;

    text-align: center;

}


/* =========================================================
   PRODUCT NAME
========================================================= */

.product-name {

    color: white;

    font-weight: 600;

}


/* =========================================================
   CATEGORY
========================================================= */

.category {

    display: inline-block;

    padding:
        6px 10px;

    background: #151515;

    border:
        1px solid #282828;

    color: #999;

    font-size: 11px;

}


/* =========================================================
   PRODUCT CODE
========================================================= */

.product-code {

    color: #777;

    font-family: monospace;

    font-size: 12px;

}


/* =========================================================
   DATE
========================================================= */

.date {

    color: #666;

    font-size: 12px;

}


/* =========================================================
   ACTION BUTTONS
========================================================= */

.actions {

    display: flex;

    gap: 8px;

}


.action {

    display: inline-block;

    padding:
        8px 12px;

    text-decoration: none;

    font-size: 11px;

    border:
        1px solid #292929;

    transition: .3s;

}


.edit {

    color: #ddd;

}


.edit:hover {

    background: white;

    color: black;

}


.delete {

    color: #ff7777;

}


.delete:hover {

    background: #ff7777;

    color: black;

}


/* =========================================================
   EMPTY
========================================================= */

.empty {

    text-align: center;

    padding: 70px 20px;

    color: #555;

}


.empty strong {

    display: block;

    color: #888;

    font-size: 18px;

    margin-bottom: 8px;

}


/* =========================================================
   IMAGE ERROR
========================================================= */

.image-error {

    width: 70px;

    height: 70px;

    display: flex;

    align-items: center;

    justify-content: center;

    text-align: center;

    border:
        1px solid #5c2929;

    background: #1a0d0d;

    color: #ff7777;

    font-size: 8px;

    line-height: 1.3;

}


/* =========================================================
   MOBILE
========================================================= */

@media(max-width:700px) {

    body {

        padding: 20px;

    }


    .header {

        align-items:
            flex-start;

        flex-direction:
            column;

    }


    .header-actions {

        width: 100%;

    }


    .dashboard-btn,
    .add-btn {

        flex: 1;

        text-align: center;

    }


    .search-box {

        flex-wrap: wrap;

    }


    .search-box input {

        max-width: none;

        width: 100%;

    }


    .search-btn {

        flex: 1;

    }


    .clear-btn {

        padding: 14px;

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


<div class="header-left">

<h1>
Products
</h1>

<p>
Manage Shree Transmission industrial products
</p>

</div>


<div class="header-actions">


<a
    href="dashboard.php"
    class="dashboard-btn"
>
← Dashboard
</a>


<a
    href="product_add.php"
    class="add-btn"
>
+ ADD PRODUCT
</a>


</div>

</div>


<!-- =====================================================
     STAT
====================================================== -->

<div class="stats">

<div class="stat-card">

<span>
TOTAL PRODUCTS
</span>

<strong>
<?= (int)$total_products ?>
</strong>

</div>

</div>


<!-- =====================================================
     SEARCH
====================================================== -->

<form
    method="GET"
    class="search-box"
>

<input
    type="text"
    name="search"
    value="<?= htmlspecialchars($search) ?>"
    placeholder="Search product, category or product code..."
>

<button
    type="submit"
    class="search-btn"
>
SEARCH
</button>


<?php if ($search !== ""): ?>

<a
    href="products.php"
    class="clear-btn"
>
CLEAR
</a>

<?php endif; ?>

</form>


<!-- =====================================================
     PRODUCT TABLE
====================================================== -->

<div class="table-box">


<table>


<thead>

<tr>

<th>
IMAGE
</th>

<th>
PRODUCT NAME
</th>

<th>
CATEGORY
</th>

<th>
PRODUCT CODE
</th>

<th>
DATE
</th>

<th>
ACTION
</th>

</tr>

</thead>


<tbody>


<?php if ($result && $result->num_rows > 0): ?>


<?php while ($row = $result->fetch_assoc()): ?>


<tr>


<!-- =====================================================
     IMAGE
====================================================== -->

<td>

<?php

/*
|--------------------------------------------------------------------------
| IMAGE PATH FIX
|--------------------------------------------------------------------------
| Your folder structure:
|
| shree transmission/
| ├── products.php
| ├── product_add.php
| ├── index.php
| ├── database.php
| └── uploads/
|       └── product_xxxxx.jpg
|
|--------------------------------------------------------------------------
*/


$imageFile = trim(
    $row['image'] ?? ''
);


/* Remove possible uploads/ from database value */

if ($imageFile !== "") {

    $imageFile =
        str_replace(
            '\\',
            '/',
            $imageFile
        );

    $imageFile =
        basename(
            $imageFile
        );

}


/* Physical image path */

$imagePath =
    __DIR__
    . DIRECTORY_SEPARATOR
    . "uploads"
    . DIRECTORY_SEPARATOR
    . $imageFile;


/* Browser image URL */

$imageUrl =
    "uploads/"
    . rawurlencode(
        $imageFile
    );


if (
    $imageFile !== ""
    &&
    is_file($imagePath)
):

?>

<img
    src="<?= htmlspecialchars($imageUrl) ?>"
    alt="<?= htmlspecialchars($row['product_name']) ?>"
    class="product-img"
    loading="lazy"
    onerror="
        this.style.display='none';
        this.nextElementSibling.style.display='flex';
    "
>

<div
    class="image-error"
    style="display:none;"
>
IMAGE LOAD ERROR
</div>


<?php elseif ($imageFile !== ""): ?>


<div class="image-error">

IMAGE NOT FOUND

</div>


<?php else: ?>


<div class="no-image">

NO IMAGE

</div>


<?php endif; ?>


</td>


<!-- =====================================================
     PRODUCT NAME
====================================================== -->

<td>

<div class="product-name">

<?= htmlspecialchars(
    $row['product_name'] ?? ''
) ?>

</div>

</td>


<!-- =====================================================
     CATEGORY
====================================================== -->

<td>

<span class="category">

<?= htmlspecialchars(
    $row['category'] ?? ''
) ?>

</span>

</td>


<!-- =====================================================
     PRODUCT CODE
====================================================== -->

<td>

<span class="product-code">

<?= htmlspecialchars(
    $row['product_code'] ?? ''
) ?>

</span>

</td>


<!-- =====================================================
     DATE
====================================================== -->

<td>

<span class="date">

<?php

if (
    !empty(
        $row['created_at']
    )
) {

    $timestamp =
        strtotime(
            $row['created_at']
        );


    if ($timestamp !== false) {

        echo date(
            "d M Y",
            $timestamp
        );

    } else {

        echo "—";

    }

} else {

    echo "—";

}

?>

</span>

</td>


<!-- =====================================================
     ACTION
====================================================== -->

<td>

<div class="actions">


<a
    href="product_edit.php?id=<?= (int)$row['id'] ?>"
    class="action edit"
>
EDIT
</a>


<a
    href="product_delete.php?id=<?= (int)$row['id'] ?>"
    class="action delete"
    onclick="
        return confirm(
            'Are you sure you want to delete this product?'
        );
    "
>
DELETE
</a>


</div>

</td>


</tr>


<?php endwhile; ?>


<?php else: ?>


<tr>

<td
    colspan="6"
    class="empty"
>

<strong>
No Products Found
</strong>


<?php if ($search !== ""): ?>

No product matched
"<b><?= htmlspecialchars($search) ?></b>".


<?php else: ?>

Start by adding your first product.


<?php endif; ?>


</td>

</tr>


<?php endif; ?>


</tbody>

</table>

</div>


</div>


</body>

</html>