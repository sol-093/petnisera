<?php
session_start();

// ==========================================
// 1. DATABASE CONNECTION
// ==========================================
$host = 'localhost';
$user = 'root'; // Change if needed
$pass = '';     // Change if needed
$dbname = 'pet_system';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ==========================================
// 2. BACKEND LOGIC (ADD & SOFT DELETE)
// ==========================================

// ADD A PET
if (isset($_POST['add_pet'])) {
    $name = $_POST['name'];
    $species = $_POST['species'];
    $age = $_POST['age'];
    $owner = $_POST['owner_name'];

    $stmt = $conn->prepare("INSERT INTO pets (name, species, age, owner_name) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $name, $species, $age, $owner);

    if ($stmt->execute()) {
        $_SESSION['status'] = "Pet Added Successfully!";
        $_SESSION['status_code'] = "success";
    } else {
        $_SESSION['status'] = "Error adding pet!";
        $_SESSION['status_code'] = "error";
    }
    
    $stmt->close();
    // Redirect to the same page to prevent form resubmission
    header("Location: index.php");
    exit();
}

// SOFT DELETE A PET
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // UPDATE the record instead of deleting it from the database
    $stmt = $conn->prepare("UPDATE pets SET is_deleted = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['status'] = "Pet Removed from List!";
        $_SESSION['status_code'] = "success";
    } else {
        $_SESSION['status'] = "Error removing pet!";
        $_SESSION['status_code'] = "error";
    }

    $stmt->close();
    // Redirect to the same page to clear the URL parameters
    header("Location: index.php");
    exit();
}
?>

<!-- ========================================== -->
<!-- 3. FRONTEND INTERFACE (HTML)               -->
<!-- ========================================== -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet CRUD System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">🐾 Pet Management System</h2>

    <!-- Centered Row for Add Pet Form -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-10 col-lg-10">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">Add New Pet</div>
                <div class="card-body">
                    <form action="index.php" method="POST">
                        <div class="mb-3">
                            <label>Pet Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Species (e.g., Dog, Cat)</label>
                            <input type="text" name="species" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Age</label>
                            <input type="number" name="age" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Owner Name</label>
                            <input type="text" name="owner_name" class="form-control" required>
                        </div>
                        <button type="submit" name="add_pet" class="btn btn-primary w-100">Save Pet</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Centered Row for Pet List Table -->
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-center align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Species</th>
                                    <th>Age</th>
                                    <th>Owner</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // ONLY FETCH PETS WHERE is_deleted is 0
                                $result = $conn->query("SELECT * FROM pets WHERE is_deleted = 0 ORDER BY id DESC");
                                while ($row = $result->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td><?= $row['id']; ?></td>
                                    <td><?= htmlspecialchars($row['name']); ?></td>
                                    <td><?= htmlspecialchars($row['species']); ?></td>
                                    <td><?= $row['age']; ?></td>
                                    <td><?= htmlspecialchars($row['owner_name']); ?></td>
                                    <td>
                                        <!-- Delete Button triggers JS function -->
                                        <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?= $row['id']; ?>)">Delete</button>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- 4. SWEETALERT SCRIPTS                      -->
<!-- ========================================== -->

<!-- SweetAlert Logic for PHP Sessions (Success/Error Messages) -->
<?php if(isset($_SESSION['status']) && $_SESSION['status'] != '') { ?>
    <script>
        Swal.fire({
            title: "Success!",
            text: "<?= $_SESSION['status']; ?>",
            icon: "<?= $_SESSION['status_code']; ?>",
            confirmButtonColor: '#3085d6'
        });
    </script>
<?php 
    // Clear the session variable so the alert doesn't show again on reload
    unset($_SESSION['status']); 
    unset($_SESSION['status_code']);
} 
?>

<!-- SweetAlert Confirmation for Delete -->
<script>
function confirmDelete(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "This will remove the pet from the list.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirect to the same page with the delete ID parameter
            window.location.href = "index.php?delete=" + id;
        }
    });
}
</script>

</body>
</html>