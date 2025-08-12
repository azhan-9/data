<?php include 'db.php'; ?>

<?php
// Add data
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $conn->query("INSERT INTO items (name, description) VALUES ('$name', '$desc')");
    header("Location: index.php");
    exit;
}

// Fetch data
$result = $conn->query("SELECT * FROM items");
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">CRUD Application</h2>

    <!-- Add Form -->
    <form method="POST" class="mb-4">
        <div class="mb-3">
            <input type="text" name="name" class="form-control" placeholder="Item Name" required>
        </div>
        <div class="mb-3">
            <textarea name="description" class="form-control" placeholder="Item Description" required></textarea>
        </div>
        <button class="btn btn-primary" name="add">Add Item</button>
    </form>

    <!-- Data Table -->
    <table class="table table-bordered bg-white">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th width="150">Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['description']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
