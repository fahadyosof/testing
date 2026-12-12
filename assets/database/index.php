
<?php
include 'connaction.php';

// DELETE EMPLOYEE
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $query = "DELETE FROM impolyee WHERE id = ?";
    $stmt = $connaction->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}


// INSERT EMPLOYEE
if (isset($_POST['insert'])) {

    $id = $_POST['employee_id'];
    $name = $_POST['employee_name'];
    $department = $_POST['employee_department'];

    $query = "INSERT INTO impolyee (id, name, department)
              VALUES (?, ?, ?)";

    $stmt = $connaction->prepare($query);
    $stmt->bind_param("iss", $id, $name, $department);
    $stmt->execute();

    header("Location: index.php");
    exit();
}


// UPDATE EMPLOYEE
if (isset($_POST['update'])) {

    $id = $_POST['employee_id'];
    $name = $_POST['employee_name'];
    $department = $_POST['employee_department'];

    $query = "UPDATE impolyee
              SET name = ?, department = ?
              WHERE id = ?";

    $stmt = $connaction->prepare($query);
    $stmt->bind_param("ssi", $name, $department, $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}


// EDIT - GET EMPLOYEE DATA
$editData = null;

if (isset($_GET['edit'])) {

    $id = $_GET['edit'];

    $query = "SELECT * FROM impolyee WHERE id = ?";
    $stmt = $connaction->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $resultEdit = $stmt->get_result();
    $editData = $resultEdit->fetch_assoc();
}


// READ EMPLOYEES
$query = "SELECT * FROM impolyee";
$result = $connaction->query($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employee Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2 class="text-center mb-4">Employee Management</h2>

    <div class="row">

        <!-- EMPLOYEE FORM -->
        <div class="col-md-5">

            <div class="card p-4">

                <h4 class="mb-3">
                    <?php echo $editData ? "Edit Employee" : "Employee Registration"; ?>
                </h4>

                <form method="post">

                    <div class="mb-3">

                        <label class="form-label">Employee ID</label>

                        <input type="number"
                        name="employee_id"
                        class="form-control"
                        value="<?php echo $editData ? htmlspecialchars($editData['id']) : ''; ?>"
                        <?php echo $editData ? 'readonly' : ''; ?>
                        required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Name</label>

                        <input type="text"
                        name="employee_name"
                        class="form-control"
                        value="<?php echo $editData ? htmlspecialchars($editData['name']) : ''; ?>"
                        required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Department</label>

                        <input type="text"
                        name="employee_department"
                        class="form-control"
                        value="<?php echo $editData ? htmlspecialchars($editData['department']) : ''; ?>"
                        required>

                    </div>

                    <?php if($editData) { ?>

                        <button type="submit" name="update"
                        class="btn btn-success">
                            Update Info
                        </button>

                        <a href="index.php" class="btn btn-secondary">
                            Cancel
                        </a>

                    <?php } else { ?>

                        <button type="submit" name="insert"
                        class="btn btn-primary">
                            Save Info
                        </button>

                    <?php } ?>

                </form>

            </div>

        </div>


        <!-- EMPLOYEE RECORDS -->
        <div class="col-md-7">

            <div class="card p-4">

                <h4 class="mb-3">Employee Records</h4>

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php while($row = $result->fetch_assoc()) { ?>

                        <tr>

                            <td><?php echo $row['id']; ?></td>

                            <td><?php echo htmlspecialchars($row['name']); ?></td>

                            <td><?php echo htmlspecialchars($row['department']); ?></td>

                            <td>

                                <a href="index.php?edit=<?php echo $row['id']; ?>"
                                class="btn btn-success btn-sm">
                                    Edit
                                </a>

                                <a href="index.php?delete=<?php echo $row['id']; ?>"
                                class="btn btn-danger btn-sm"
                                  onclick="return confirm('Are you sure you want to delete?')">
                                    Delete
                                </a>

                            </td>

                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>
