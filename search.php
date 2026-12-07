<?php

require_once "../config/database.php";

$search = trim($_GET["q"] ?? "");

$products = [];

if ($search !== "") {

    $like = "%" . $search . "%";

    $stmt = $conn->prepare(
        "SELECT *
         FROM products
         WHERE product_name LIKE ?
         OR category LIKE ?
         OR product_code LIKE ?
         OR description LIKE ?
         ORDER BY id DESC"
    );

    $stmt->bind_param(
        "ssss",
        $like,
        $like,
        $like,
        $like
    );

    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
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
Search Products | Shree Transmission
</title>

<link rel="stylesheet"
href="../assets/css/style.css">

<style>

.search-page {
    min-height: 100vh;
    padding: 140px 7% 100px;
}

.search-box {
    max-width: 800px;
    margin: 0 auto 70px;

    display: flex;
}

.search-box input {

    flex: 1;

    padding: 18px;

    background: #111;

    color: white;

    border: 1px solid #333;

    outline: none;
}

.search-box button {

    padding: 18px 30px;

    border: none;

    background: white;

    color: black;

    font-weight: bold;

    cursor: pointer;
}

.search-title {
    text-align: center;
    margin-bottom: 50px;
}

.search-title h1 {
    font-size: 50px;
}

.search-title p {
    color: #666;
    margin-top: 10px;
}

.results {

    display: grid;

    grid-template-columns:
        repeat(4,1fr);

    gap: 20px;
}

.result-card {

    background: #101010;

    border: 1px solid #282828;

    text-decoration: none;

    transition: .35s;
}

.result-card:hover {
    transform: translateY(-8px);
    border-color: #666;
}

.result-image {

    height: 220px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: #080808;
}

.result-image img {

    width: 100%;
    height: 100%;

    object-fit: contain;
}

.result-image span {
    color: #444;
}

.result-info {
    padding: 20px;
}

.result-info small {
    color: #555;
}

.result-info h3 {
    margin: 8px 0;
}

.result-info p {
    color: #666;
    font-size: 12px;
}

@media(max-width:1000px) {

    .results {
        grid-template-columns:
            repeat(2,1fr);
    }

}

@media(max-width:600px) {

    .results {
        grid-template-columns: 1fr;
    }

    .search-box {
        flex-direction: column;
    }

}

</style>

</head>

<body>


<header class="navbar">

<a href="../index.php" class="brand">

<span>SHREE</span>

<strong>TRANSMISSION</strong>

</a>

<nav>

<a href="../index.php">
Home
</a>

<a href="../index.php#products">
Products
</a>

<a href="../contact.php">
Contact
</a>

</nav>

</header>


<section class="search-page">


<div class="search-title">

<h1>
Product Search
</h1>

<p>
Find the right transmission product.
</p>

</div>


<form
method="GET"
class="search-box"
>

<input
type="search"
name="q"
value="<?= htmlspecialchars($search) ?>"
placeholder="Search belts, pulleys, motors..."
>

<button type="submit">
SEARCH
</button>

</form>


<?php if ($search !== ""): ?>

<div class="search-title">

<p>

<?= count($products) ?>

result(s) found for

<strong>
<?= htmlspecialchars($search) ?>
</strong>

</p>

</div>


<div class="results">

<?php foreach ($products as $product): ?>

<a
href="product.php?id=<?= $product["id"] ?>"
class="result-card"
>


<div class="result-image">

<?php if (!empty($product["image"])): ?>

<img
src="../uploads/<?= htmlspecialchars($product["image"]) ?>"
alt="<?= htmlspecialchars($product["product_name"]) ?>"
>

<?php else: ?>

<span>
PRODUCT
</span>

<?php endif; ?>

</div>


<div class="result-info">

<small>
<?= htmlspecialchars($product["category"]) ?>
</small>

<h3>
<?= htmlspecialchars($product["product_name"]) ?>
</h3>

<p>
<?= htmlspecialchars(
substr($product["description"],0,100)
) ?>
</p>

</div>

</a>

<?php endforeach; ?>


<?php if (empty($products)): ?>

<p style="
grid-column:1/-1;
text-align:center;
color:#666;
padding:60px;
">

No products found.

</p>

<?php endif; ?>


</div>

<?php endif; ?>

</section>

</body>

</html>