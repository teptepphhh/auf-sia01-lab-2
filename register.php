<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $firstname  = trim($_POST['firstname']);
    $middlename = trim($_POST['middlename']);
    $lastname   = trim($_POST['lastname']);
    $email      = trim($_POST['email']);
    $username   = trim($_POST['username']);
    $password   = $_POST['password'];
    $repeat     = $_POST['repeat_password'];

    if (empty($firstname) || empty($lastname) || empty($email) || empty($username) || empty($password)) {
        error_log("REGISTRATION_FAILED: Missing fields");
        echo "<script>alert('All fields are required.'); window.history.back();</script>";
        exit;
    }

    if ($password !== $repeat) {
        error_log("REGISTRATION_FAILED: Password mismatch for {$username}");
        echo "<script>alert('Passwords do not match.'); window.history.back();</script>";
        exit;
    }

    try {
        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        if (!$stmt) throw new Exception($conn->error);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            error_log("REGISTRATION_FAILED: Username already exists ({$username})");
            echo "<script>alert('Username already exists. Please choose another username.'); window.history.back();</script>";
            exit;
        }
        $stmt->close();

        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        if (!$stmt) throw new Exception($conn->error);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            error_log("REGISTRATION_FAILED: Email already exists ({$email})");
            echo "<script>alert('Email address already exists. Please use a different email.'); window.history.back();</script>";
            exit;
        }
        $stmt->close();

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $fullname = $firstname . ' ' . (!empty($middlename) ? $middlename.' ' : '') . $lastname;
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, username, passwd) VALUES (?, ?, ?, ?)");
        if (!$stmt) throw new Exception($conn->error);
        $stmt->bind_param("ssss", $fullname, $email, $username, $hashedPassword);

        if ($stmt->execute()) {
            error_log("REGISTRATION_SUCCESS: Username={$username}, Email={$email}");

            echo "<script>
                    alert('Registration successful! You can now login.');
                    window.location.href='login-form.php';
                  </script>";
            exit;
        } else {
            throw new Exception("Database insert failed");
        }

    } catch (Exception $e) {
        error_log("REGISTRATION_FAILED: {$e->getMessage()} for {$username}");
        echo "<script>alert('Registration failed due to a system error. Please try again later.'); window.history.back();</script>";
        exit;
    }

} else {
    header("Location: register-form.php");
    exit;
}
?>
