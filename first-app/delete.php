<?php
require_once "db.php";

$id = $_GET['id'];
if (isset($id)) {
    $sql = "DELETE FROM students WHERE id={$id}";
    try {
        $result = $conn->query($sql);
    } catch (mysqli_sql_exception $er) {

    }
    if (!$result) {
        echo "Something went wrong!";
        echo $conn->error;
    }
}

header("location: /first-app/index.php");
exit;

?>