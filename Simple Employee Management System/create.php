<?php
include "db.php";
$errorMessage = "";
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $fullname = $_POST["fullname"];
    $address = $_POST["address"];
    $contact = $_POST["contact"];
    $email = $_POST["email"];

    if (!empty($fullname) && !empty($address) && !empty($contact) && !empty($email)) {
        $sql = "INSERT INTO employees (fullname, address, contact, email) VALUES ('$fullname', '$address', '$contact', '$email')";
        if (mysqli_query($conn, $sql)) {
            $successMessage = "Employee created successfully!";
        } else {
            $errorMessage = "Database Error: " . mysqli_error($conn);
        }
    } else {
        $errorMessage = "Please fill all fields!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Employee</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: #f5f6fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-container {
        background-color: #fff;
        max-width: 600px;
        margin: 50px auto;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #343a40;
    }

    .btn-primary {
        background-color: #0d6efd;
    }

    /* Modal Animations */
    .modal-icon {
        font-size: 50px;
        display: flex;
        justify-content: center;
        margin-bottom: 15px;
        animation-duration: 0.6s;
    }

    .modal-success .modal-icon {
        color: #28a745;
        animation-name: successAnimation;
    }

    .modal-error .modal-icon {
        color: #dc3545;
        animation-name: errorAnimation;
    }

    @keyframes successAnimation {
        0% { transform: scale(0); opacity: 0; }
        50% { transform: scale(1.2); opacity: 1; }
        100% { transform: scale(1); }
    }

    @keyframes errorAnimation {
        0% { transform: scale(0); opacity: 0; }
        50% { transform: scale(1.2) rotate(-10deg); opacity: 1; }
        70% { transform: rotate(10deg); }
        100% { transform: rotate(0); }
    }
</style>
</head>

<body>

<div class="form-container">
    <h2>Add Employee</h2>
    <form method="POST">
        <div class="mb-3">
            <label for="fullname" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="fullname" name="fullname" required>
        </div>
        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input type="text" class="form-control" id="address" name="address" required>
        </div>
        <div class="mb-3">
            <label for="contact" class="form-label">Contact</label>
            <input type="text" class="form-control" id="contact" name="contact" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">ADD</button>
            <a href="dashboard.php" class="btn btn-secondary">CANCEL</a>
        </div>
    </form>
</div>

<!-- Modal -->
<div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content <?php echo $successMessage ? 'modal-success' : 'modal-error'; ?>">
      <div class="modal-body text-center">
        <div class="modal-icon">
            <?php if($successMessage): ?>
                ✔️
            <?php else: ?>
                ❌
            <?php endif; ?>
        </div>
        <p class="fs-5"><?php echo $successMessage ? $successMessage : $errorMessage; ?></p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <?php if($successMessage): ?>
            <a href="dashboard.php" class="btn btn-success">Go to Dashboard</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    <?php if(!empty($successMessage) || !empty($errorMessage)): ?>
        var messageModal = new bootstrap.Modal(document.getElementById('messageModal'));
        messageModal.show();
    <?php endif; ?>
</script>

</body>
</html>
