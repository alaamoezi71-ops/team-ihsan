
<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "mysql";

// الاتصال بقاعدة البيانات
$conn = new mysqli($host, $user, $password, $database);

// فحص الاتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "PHP connected to MySQL successfully!";

// إغلاق الاتصال
$conn->close();

?>
