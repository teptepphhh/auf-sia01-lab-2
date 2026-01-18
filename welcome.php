<?php
session_start();
require 'db.php';

// Check if user is logged in
if (!isset($_SESSION['is_logged_in'])) {
    header("Location: login-form.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome</title>

  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet"/>
  <style>
    body {
      background: linear-gradient(to right, rgba(132, 250, 176, 0.3), rgba(143, 211, 244, 0.3));
      min-height: 100vh;
    }

    .card-custom {
      border-radius: 1rem;
      background-color: rgba(255,255,255,0.95);
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .gradient-btn {
      background: linear-gradient(to right, rgba(132, 250, 176, 1), rgba(143, 211, 244, 1));
      color: #fff;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background-color: #fff;
      border-radius: 0.5rem;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    table th, table td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    table th {
      background-color: #84fac0; 
      color: #333;
      font-weight: 600;
    }

    table tr:nth-child(even) {
      background-color: #f3f9f7; 
    }

    table tr:hover {
      background-color: #d9f2e6; 
    }
  </style>
</head>
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
        <button type="button" class="btn-close" data-mdb-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        Are you sure you want to log out?
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-mdb-dismiss="modal">
          Cancel
        </button>
        <a href="logout.php" class="btn btn-danger" style="background: #dc3545;">
          Yes
        </a>
      </div>

    </div>
  </div>
</div>

<body>

<div class="container py-5">
  <div class="row d-flex justify-content-center">
    <div class="col-12 col-md-10 col-lg-8">
      <div class="card card-custom p-4">

        <br><br><h3 class="text-center mb-4">Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h3>

        <!-- Account Details -->
        <div class="mb-4">
          <h5>Account Details:</h5>
          <p><strong>Username:</strong> <?= htmlspecialchars($_SESSION['username']) ?></p>
          <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['email']) ?></p>
          <p><strong>Full Name:</strong> <?= htmlspecialchars($_SESSION['fullname']) ?></p>
          <p><strong>Login Time:</strong> <?= $_SESSION['login_time'] ?></p>
        </div>
        
        <button 
          type="button" 
          class="btn gradient-btn btn-lg w-100 mb-4"
          data-mdb-toggle="modal"
          data-mdb-target="#logoutModal">
          Logout
        </button>

        <!-- All Registered Users -->
      <h5>All Registered Users:</h5>
        <div class="table-responsive">
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Username</th>
                <th>Created At</th>
              </tr>
            </thead>
            <tbody>
            <?php
            try {
                $result = $conn->query("SELECT * FROM users ORDER BY id ASC");
                $count = 1; 
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$count}</td>
                            <td>".htmlspecialchars($row['fullname'])."</td>
                            <td>".htmlspecialchars($row['email'])."</td>
                            <td>".htmlspecialchars($row['username'])."</td>
                            <td>".htmlspecialchars($row['created_at'])."</td>
                          </tr>";
                    $count++; 
                }
            } catch (Exception $e) {
                error_log("FETCH_USERS_ERROR: " . $e->getMessage());
                echo "<tr><td colspan='5'>Error fetching users</td></tr>";
            }
            ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
</body>
</html>
