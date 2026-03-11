<?php
include "db.php";

$employee_id = isset($_GET['id']) ? $_GET['id'] : '';
$sql = "SELECT * FROM employees WHERE employee_id = '$employee_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $employee = mysqli_fetch_assoc($result);
}
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $fullname = $_POST['fullname'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];

    $sql = "UPDATE employees SET fullname = '$fullname', address = '$address',contact = '$contact', email = '$email' WHERE employee_id = $employee_id";

    $result = mysqli_query($conn, $sql);
    if ($result) {
        $successMessage = "Employee Updated Successfully!";
    } else {
        $errorMessage = "Database error : " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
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

        .btn-submit {
            background-color: #ffc107;
            color: #212529;
        }

        .btn-submit:hover {
            background-color: #e0a800;
            color: #212529;
        }

        .btn-cancel {
            background-color: #6c757d;
            color: white;
        }

        .btn-cancel:hover {
            background-color: #5c636a;
        }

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
            0% {
                transform: scale(0);
                opacity: 0;
            }

            50% {
                transform: scale(1.2);
                opacity: 1;
            }

            100% {
                transform: scale(1);
            }
        }

        @keyframes errorAnimation {
            0% {
                transform: scale(0);
                opacity: 0;
            }

            50% {
                transform: scale(1.2) rotate(-10deg);
                opacity: 1;
            }

            70% {
                transform: rotate(10deg);
            }

            100% {
                transform: rotate(0);
            }
        }
    </style>
</head>

<body>

    <div class="form-container">
        <h2>Edit Employee</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="fullname" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="fullname" name="fullname"
                    value="<?php echo isset($employee['fullname']) ? $employee['fullname'] : ''; ?>" required>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <input type="text" class="form-control" id="address" name="address"
                    value="<?php echo isset($employee['address']) ? $employee['address'] : ''; ?>" required>
            </div>
            <div class="mb-3">
                <label for="contact" class="form-label">Contact</label>
                <input type="text" class="form-control" id="contact" name="contact"
                    value="<?php echo isset($employee['contact']) ? $employee['contact'] : ''; ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                    value="<?php echo isset($employee['email']) ? $employee['email'] : ''; ?>" required>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-submit">UPDATE</button>
                <a href="dashboard.php" class="btn btn-cancel">CANCEL</a>
            </div>
        </form>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content <?php echo isset($successMessage) ? 'modal-success' : 'modal-error'; ?>">
                <div class="modal-body text-center">
                    <div class="modal-icon">
                        <?php echo isset($successMessage) ? '✔️' : (isset($errorMessage) ? '❌' : ''); ?>
                    </div>
                    <p class="fs-5">
                        <?php
                        if (isset($successMessage))
                            echo $successMessage;
                        elseif (isset($errorMessage))
                            echo $errorMessage;
                        ?>
                    </p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <?php if (isset($successMessage)): ?>
                        <a href="dashboard.php" class="btn btn-success">Go to Dashboard</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        <?php if (isset($successMessage) || isset($errorMessage)): ?>
            var messageModal = new bootstrap.Modal(document.getElementById('messageModal'));
            messageModal.show();
        <?php endif; ?>
    </script>

</body>

</html>