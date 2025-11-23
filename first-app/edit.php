<?php
include 'header.php';
require_once "db.php";

$id = "";
$name = "";
$email = "";
$course = "";

$errorMsg = "";
$successMsg = "";

$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // echo "<div>id is {$_GET['id']}</div>";

    if ($id != 0 && !$id) {
        header("location: /first-app/index.php");
        exit;
    }

    // Read data of current student
    $sql = "SELECT * FROM students WHERE id={$id};";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    if (!$row) {
        header("location: /first-app/index.php");
        exit;
    }

    $id = $row['id'];
    $name = $row['name'];
    $email = $row['email'];
    $course = $row['course'];

} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    echo "<div>id is {$id}</div>";
    do {
        if (!$id || !$name || !$email || !$course) {
            $errorMsg = "All Fields are required!";
            break;
        }

        $sql = "UPDATE students ".
                "SET name = '$name', email = '$email', course = '$course'".
                "WHERE id = $id";
        $result = $conn->query($sql);
        
        if (!$result) {
            $errorMsg = $conn->error;
            break;
        }

        header("location: /first-app/index.php");
            exit;
    } while(false);
}

?>
<div class="container">
    <div class="header d-flex justify-content-between">
        <div class="h2">New Student</div>
        <div class="h2">
            <a class="btn btn-primary btn-sm" href="/first-app/index.php" role="button">
                Back
            </a>
        </div>
    </div>

    <?php
    if ($errorMsg) {
        echo "
            <div class='alert alert-danger alert-dismissible' role='alert'>
                <strong>$errorMsg</strong>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>
        ";
    } elseif ($successMsg) {
        echo "
            <div class='alert alert-success alert-dismissible' role='alert'>
                <strong>$successMsg</strong>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>
        ";
    }
    ?>

    <form method="post">
        <input type="hidden" name="id" value="<?php echo $id ?>" >
        <div class="row my-3 d-flex align-items-center">
            <label for="std-name" class="col-sm-3">Name</label>
            <div class="col-sm-6">
                <input id="std-name" type="text" class="form-control" name="name" value="<?php echo $name ?>"/>
            </div>
        </div>
        <div class="row my-3 d-flex align-items-center">
            <label for="std-email" class="col-sm-3">Email</label>
            <div class="col-sm-6">
                <input id="std-email" type="text" class="form-control" name="email" value="<?php echo $email ?>"/>
            </div>
        </div>
        <div class="row my-3 d-flex align-items-center">
            <label for="std-course" class="col-sm-3">Course</label>
            <div class="col-sm-6">
                <input id="std-course" type="text" class="form-control" name="course" value="<?php echo $course ?>"/>
            </div>
        </div>
        <div class="row my-3 d-flex justify-content-end">
            <div class="col-sm-2 d-flex justify-content-end"><button type="submit" class="btn btn-primary">Submit</button></div>
            <div class="col-sm-2 d-flex justify-content-end"><a class="btn btn-danger" href="/first-app/index.php">Cancel</a></div>
        </div>
    </form>
</div>
<?php include "footer.php" ?>