<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];
$conn->query("DELETE FROM items WHERE id=$id");
header("Location: index.php");
exit;
?>
