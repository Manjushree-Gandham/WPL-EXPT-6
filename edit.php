<?php
include 'config.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card mx-auto shadow" style="width: 400px;">
        <div class="card-header bg-warning text-dark">
            Edit Student
        </div>

        <div class="card-body">
            <form method="POST" action="update.php">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <input type="text" name="name" class="form-control mb-3" value="<?php echo $row['name']; ?>">
                <input type="email" name="email" class="form-control mb-3" value="<?php echo $row['email']; ?>">
                <input type="number" name="age" class="form-control mb-3" value="<?php echo $row['age']; ?>">

                <button class="btn btn-success w-100">Update</button>
            </form>
        </div>
    </div>

</div>

</body>
</html>