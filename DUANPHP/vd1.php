
<?php 

$mysqli = new mysqli("localhost", "root", "");

// Kiểm tra kết nối
if ($mysqli->connect_error) {
    die("ERROR; Could not connect. " . $mysqli->connect_error);
}

// Tạo database
$sql = "CREATE DATABASE IF NOT EXISTS THOITRANG";

if ($mysqli->query($sql) === true) {
    echo "Database creates successfully";
}
else {
    echo "ERROR; Could not able to execute $sql. " . $mysqli->error;
}

// Đóng kết nối
$mysqli->close();

?>
