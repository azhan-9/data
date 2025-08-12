<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM items WHERE id=$id");
$item = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $conn->query("UPDATE items SET name='$name', description='$desc' WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Item</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2>Edit Item</h2>
    <form method="POST">
        <div class="mb-3">
            <input type="text" name="name" value="<?= $item['name']; ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <textarea name="description" class="form-control" required><?= $item['description']; ?></textarea>
        </div>
        <button class="btn btn-success" name="update">Update</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>
