<?php
$conn = mysqli_connect("localhost", "root", "", "notice");

if ($conn == false) {
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

$title = $_POST['title'];
$msg = $_POST['msg'];
$ndate = $_POST['ndate'];

$sql = "INSERT INTO notice (title, msg, ndate)
        VALUES ('$title', '$msg', '$date')";

if (mysqli_query($conn, $sql)) {
    echo "Notice posted successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
