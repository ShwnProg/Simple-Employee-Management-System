<?php
include "db.php";

// Handle delete request
if(isset($_POST['delete_id'])){
    $delete_id = $_POST['delete_id'];
    $sql_delete = "DELETE FROM employees WHERE employee_id = '$delete_id'";
    $result_delete = mysqli_query($conn, $sql_delete);
    if($result_delete){
        $successMessage = "Employee deleted successfully!";
    } else {
        $errorMessage = "Database error: ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f5f6fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

.dashboard-container {
    background-color: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
}

h2 { color: #343a40; font-weight: 600; }

.btn-create { background-color: #0d6efd; color: white; font-weight: 500; }
.btn-create:hover { background-color: #0b5ed7; }

.btn-action { min-width: 70px; }

@media (max-width: 768px) { .table-responsive { font-size: 0.9rem; } }
</style>
</head>

<body>
<div class="container mt-5">
    <div class="dashboard-container">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <h2 class="mb-2 mb-md-0">Dashboard</h2>
            <a href="create.php" class="btn btn-create">CREATE</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Account Name</th>
                        <th>Address</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM employees";
                    $result = mysqli_query($conn,$sql);
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['employee_id'] . "</td>";
                        echo "<td>" . $row['fullname'] . "</td>";
                        echo "<td>" . $row['address'] . "</td>";
                        echo "<td>" . $row['contact'] . "</td>";
                        echo "<td>" . $row['email'] . "</td>";
                        echo "<td>
                                <a href='edit.php?id=" . $row['employee_id'] . "' class='btn btn-sm btn-warning btn-action mb-1'>EDIT</a>
                                <button class='btn btn-sm btn-danger btn-action mb-1 btn-delete' data-id='" . $row['employee_id'] . "'>DELETE</button>
                              </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        Are you sure you want to delete this employee?
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <form method="POST" id="deleteForm">
            <input type="hidden" name="delete_id" id="delete_id">
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Success/Error Modal -->
<?php if(isset($successMessage) || isset($errorMessage)): ?>
<div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content <?php echo isset($successMessage) ? 'modal-success' : 'modal-error'; ?>">
      <div class="modal-body text-center">
        <div class="modal-icon">
          <?php echo isset($successMessage) ? '✔️' : '❌'; ?>
        </div>
        <p class="fs-5">
          <?php echo isset($successMessage) ? $successMessage : $errorMessage; ?>
        </p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Delete button logic
var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function() {
        var id = this.getAttribute('data-id');
        document.getElementById('delete_id').value = id;
        deleteModal.show();
    });
});

// Show success/error modal
<?php if(isset($successMessage) || isset($errorMessage)): ?>
    var messageModal = new bootstrap.Modal(document.getElementById('messageModal'));
    messageModal.show();
<?php endif; ?>
</script>

</body>
</html>
