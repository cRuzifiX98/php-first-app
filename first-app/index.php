<?php include "header.php";
require_once "db.php";

$sql = "SELECT * FROM students;";
$result = $conn->query($sql);
?>
<div class="header d-flex justify-content-between">
    <div class="h2">Students List</div>
    <div class="h2">
        <a
        class="btn btn-primary"
        href="/first-app/create.php"
        role="button">
            New Student
        </a>
    </div>
</div>
<table class="table table-hover table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Created At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            // echo '<pre>' . print_r($result, true) . '</pre>';
            if ($result->num_rows > 0):
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['course']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td>
                            <a
                            class="btn btn-primary btn-sm"
                            href="/first-app/edit.php?id=<?= (int)$row['id'] ?>"
                            role="button">Edit</a>
                            <a
                            class="btn btn-danger btn-sm"
                            href="/first-app/delete.php?id=<?= (int)$row['id'] ?>"
                            role="button">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
    </tbody>
</table>
<?php include "footer.php" ?>
    