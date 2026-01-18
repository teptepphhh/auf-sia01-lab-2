<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "sia_lab2";

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    $conn->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    error_log("DB_CONNECTION_ERROR: " . $e->getMessage());

    echo "<script>
            alert('System temporarily unavailable. Please try again later.');
            window.location.href='login-form.php';
          </script>";
    exit;
}
?>
