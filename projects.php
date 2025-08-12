<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Projects - My Portfolio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="container mt-5">
    <h1 class="mb-4">My Projects</h1>
    <div class="row">
        <?php
        $sql = "SELECT * FROM projects";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "
                <div class='col-md-4 mb-4'>
                    <div class='card h-100'>
                        <img src='images/{$row['image']}' class='card-img-top' alt='{$row['title']}'>
                        <div class='card-body'>
                            <h5 class='card-title'>{$row['title']}</h5>
                            <p class='card-text'>{$row['description']}</p>
                            <a href='{$row['link']}' target='_blank' class='btn btn-primary'>View Project</a>
                        </div>
                    </div>
                </div>
                ";
            }
        } else {
            echo "<p>No projects found.</p>";
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
