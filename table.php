<?php
$conn = mysqli_connect("localhost", "root", "", "notice");

$sql = "CREATE TABLE notice (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    msg TEXT,
    ndate DATE
)";

if (mysqli_query($conn, $sql)) {
    echo "Table created successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
