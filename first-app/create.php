<?php
include 'header.php';
require_once "db.php";

$name = "";
$email = "";
$course = "";

$errorMsg = "";
$successMsg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    do {
        
        $name = $_POST['name'];
        $email = $_POST['email'];
        $course = $_POST['course'];

        if (!$name || !$email || !$course) {
            $errorMsg = "All fields are required!";
            break;
        }

        // Add student to database
        try {
            $sql = "INSERT INTO students 
                (name, email, course) 
                VALUES ('$name', '$email', '$course');";
            $result = $conn->query($sql);
        } catch(mysqli_sql_exception $e) {
            error_log($e);
            $errorMsg = $conn->error;
            break;
            // if (!$result) {
            //     $errorMsg = $conn->error;
            //     break;
            // }
        }
            

        $name = "";
        $email = "";
        $course = "";

        $successMsg = "Student added to database!";

        header("location: /first-app/index.php");
        exit;
    } while(false);
}


?>
<div class="container">
    <div class="header d-flex justify-content-between">
        <div class="h2">New Student</div>
        <div class="h2">
            <a
            class="btn btn-primary btn-sm"
            href="/first-app/index.php"
            role="button">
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
        <div class="row my-3 d-flex align-items-center">
            <label for="std-name" class="col-sm-3">Name</label>
            <div class="col-sm-6">
                <input
                    id="std-name"
                    type="text"
                    class="form-control"
                    name="name"
                    value="<?php echo $name ?>"/>
            </div>
        </div>
        <div class="row my-3 d-flex align-items-center">
            <label for="std-email" class="col-sm-3">Email</label>
            <div class="col-sm-6">
                <input
                    id="std-email"
                    type="text"
                    class="form-control"
                    name="email"
                    value="<?php echo $email ?>"/>
            </div>
        </div>
        <div class="row my-3 d-flex align-items-center">
            <label for="std-course" class="col-sm-3">Course</label>
            <div class="col-sm-6">
                <input
                    id="std-course"
                    type="text"
                    class="form-control"
                    name="course"
                    value="<?php echo $course ?>"/>
            </div>
        </div>
        <div class="row my-3 d-flex justify-content-end">
            <div
                class="col-sm-2 d-flex justify-content-end"
            >
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Submit
                </button>
            </div>
            <div class="col-sm-2 d-flex justify-content-end">
                <a class="btn btn-danger" href="/first-app/index.php">
                    Cancel
                </a>
            </div>
        </div>
    </form>
</div>
<?php include "footer.php" ?>