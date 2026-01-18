<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        error_log("LOGIN_FAILED: Empty credentials");
        echo "<script>
                alert('Username and password are required.');
                window.location.href='login-form.php';
              </script>";
        exit;
    }

    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        if (!$stmt) throw new Exception($conn->error);

        $stmt->bind_param("s", $username);

        if (!$stmt->execute()) throw new Exception($stmt->error);

        $result = $stmt->get_result();
        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['passwd'])) {
                $_SESSION['is_logged_in'] = true;
                $_SESSION['username']    = $user['username'];
                $_SESSION['email']       = $user['email'];
                $_SESSION['fullname']    = $user['fullname'];
                $_SESSION['login_time']  = date("Y-m-d H:i:s");

                error_log("LOGIN_SUCCESS: Username={$username}");

                echo "<script>
                        alert('Login successful!');
                        window.location.href='welcome.php';
                      </script>";
                exit;
            }
        }

        error_log("LOGIN_FAILED: Invalid credentials for {$username}");
        echo "<script>
                alert('Invalid username or password.');
                window.location.href='login-form.php';
              </script>";
        exit;

    } catch (Exception $e) {
        error_log("LOGIN_ERROR: " . $e->getMessage());
        echo "<script>
                alert('Login failed due to a system error. Please try again later.');
                window.location.href='login-form.php';
              </script>";
        exit;
    }

} else {
    header("Location: login-form.php");
    exit;
}
?>
