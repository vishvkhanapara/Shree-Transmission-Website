<?php
session_start();
require_once "database.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

/* -------- Update Status -------- */
if(isset($_POST['update_status'])){
    $id=(int)$_POST['id'];
    $status=$_POST['status'];

    $stmt=$conn->prepare("UPDATE enquiries SET status=? WHERE id=?");
    $stmt->bind_param("si",$status,$id);
    $stmt->execute();
}

/* -------- Delete -------- */
if(isset($_GET['delete'])){
    $id=(int)$_GET['delete'];
    $conn->query("DELETE FROM enquiries WHERE id=$id");
    header("Location: enquiries.php");
    exit;
}

/* -------- Get Enquiries -------- */
$result=$conn->query("
SELECT enquiries.*, products.product_name
FROM enquiries
LEFT JOIN products ON enquiries.product_id=products.id
ORDER BY enquiries.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Enquiries | Shree Transmission</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Space+Grotesk:wght@600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{
    background:#050505;
    color:#fff;
    font-family:Inter,sans-serif;
    padding:35px;
}
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:35px;
}
.header h1{
    font-family:"Space Grotesk";
    font-size:34px;
}
.back{
    color:#888;
    text-decoration:none;
}
.stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
    margin-bottom:30px;
}
.card{
    background:linear-gradient(145deg,#171717,#090909);
    border:1px solid #222;
    padding:22px;
}
.card h4{
    color:#666;
    font-size:11px;
    letter-spacing:2px;
}
.card strong{
    display:block;
    margin-top:10px;
    font-size:34px;
    font-family:"Space Grotesk";
}
.table-box{
    overflow:auto;
    border:1px solid #222;
}
table{
    width:100%;
    min-width:1200px;
    border-collapse:collapse;
}
th{
    background:#111;
    color:#666;
    padding:16px;
    font-size:10px;
    letter-spacing:2px;
    text-align:left;
}
td{
    padding:16px;
    border-bottom:1px solid #1d1d1d;
    vertical-align:top;
    font-size:13px;
}
tr:hover{
    background:#101010;
}
.customer{
    font-weight:600;
}
.mobile{
    color:#777;
    margin-top:5px;
    font-size:12px;
}
.email{
    color:#555;
    font-size:11px;
}
.product{
    color:#ddd;
}
.qty{
    background:#111;
    border:1px solid #222;
    padding:6px 10px;
    display:inline-block;
    font-size:11px;
}
.msg{
    color:#aaa;
    line-height:1.6;
    max-width:260px;
}
.status{
    padding:6px 12px;
    border-radius:20px;
    font-size:11px;
    font-weight:600;
}
.new{background:#222;color:#fff;}
.contacted{background:#0f2740;color:#78c8ff;}
.completed{background:#12331b;color:#7eff9b;}
select{
    background:#111;
    color:#fff;
    border:1px solid #333;
    padding:8px;
}
button{
    background:#fff;
    color:#000;
    border:none;
    padding:8px 12px;
    cursor:pointer;
    font-weight:600;
}
.delete{
    color:#ff8080;
    text-decoration:none;
    font-size:12px;
}
@media(max-width:800px){
    .stats{grid-template-columns:repeat(2,1fr);}
    body{padding:20px;}
}
</style>
</head>

<body>

<div class="header">
    <h1>Customer Enquiries</h1>
    <a class="back" href="dashboard.php">← Dashboard</a>
</div>

<!-- Stats -->
<div class="stats">
    <div class="card">
        <h4>TOTAL</h4>
        <strong><?= $result->num_rows ?></strong>
    </div>
    <div class="card">
        <h4>NEW</h4>
        <strong><?= $conn->query("SELECT * FROM enquiries WHERE status='New'")->num_rows ?></strong>
    </div>
    <div class="card">
        <h4>CONTACTED</h4>
        <strong><?= $conn->query("SELECT * FROM enquiries WHERE status='Contacted'")->num_rows ?></strong>
    </div>
    <div class="card">
        <h4>COMPLETED</h4>
        <strong><?= $conn->query("SELECT * FROM enquiries WHERE status='Completed'")->num_rows ?></strong>
    </div>
</div>

<div class="table-box">
<table>
<thead>
<tr>
<th>Customer</th>
<th>Product</th>
<th>Qty</th>
<th>Message</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php if($result->num_rows>0): ?>
<?php while($row=$result->fetch_assoc()): ?>

<tr>

<td>
<div class="customer"><?= htmlspecialchars($row['customer_name']) ?></div>
<div class="mobile"><?= htmlspecialchars($row['mobile']) ?></div>
<div class="email"><?= htmlspecialchars($row['email']) ?></div>
<br>
<small style="color:#555;">
<?= date("d M Y",strtotime($row['created_at'])) ?>
</small>
</td>

<td class="product">
<?= htmlspecialchars($row['product_name'] ?? "General Enquiry") ?>
</td>

<td>
<span class="qty"><?= htmlspecialchars($row['quantity']) ?></span>
</td>

<td class="msg">
<?= nl2br(htmlspecialchars($row['message'])) ?>
</td>

<td>

<form method="POST">

<input type="hidden" name="id" value="<?= $row['id'] ?>">

<select name="status">
<option <?= $row['status']=="New"?"selected":"" ?>>New</option>
<option <?= $row['status']=="Contacted"?"selected":"" ?>>Contacted</option>
<option <?= $row['status']=="Completed"?"selected":"" ?>>Completed</option>
</select>

<br><br>

<button name="update_status">
Save
</button>

</form>

</td>

<td>

<a class="delete"
href="?delete=<?= $row['id'] ?>"
onclick="return confirm('Delete enquiry?')">
Delete
</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="6" style="text-align:center;padding:50px;color:#666;">
No enquiries found.
</td>
</tr>

<?php endif; ?>

</tbody>

</table>
</div>

</body>
</html>