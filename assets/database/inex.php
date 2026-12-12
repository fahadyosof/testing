<!-- 
<?php
include 'connaction.php';

// Read employees
$query = "SELECT * FROM impolyee";
$result = $connaction->query($query);
$htmltable = '';
?>

<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body>
    

<div class="container mt-5">

    <h2 class="text-center mb-4">Employee Management</h2>

    <div class="row">

        <!-- Registration Form -->
        <div class="col-md-5">

            <div class="card p-4">

                <h4 class="mb-3">Employee Registration</h4>

                <form action="delv.php" method="post">

                    <div class="mb-3">
                        <label class="form-label">Employee ID</label>
                        <input type="number" name="employee_id"
                        class="form-control" placeholder="Enter employee ID">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="employee_name"
                        class="form-control" placeholder="Enter employee name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" name="employee_department"
                        class="form-control" placeholder="Enter department">
                    </div>

                    <button type="submit" name="insert"
                    class="btn btn-primary">Save Info</button>

                    <button type="submit" name="update"
                    class="btn btn-success">Update Info</button>

                </form>

            </div>

        </div>


        <!-- Employee Table -->
        <div class="col-md-7">

            <div class="card p-4">

                <h4 class="mb-3">Employee Records</h4>

                <table class="table table-bordered table-striped">
    
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Actions</th>

                        </tr>
                    </thead>
 
            <tbody>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['department']; ?></td>

    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>"
        class="btn btn-success btn-sm">Edit</a>

        <form action="delete.php" method="post" class="d-inline">

            <input type="hidden" name="id"
            value="<?php echo $row['id']; ?>">

            <button type="submit" name="delete"
            class="btn btn-danger btn-sm"
            onclick="return confirm('Are you sure you want to delete?')">
                Delete
            </button>

        </form>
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
</html> -->
