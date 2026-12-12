
<?php
include 'connaction.php';

// INSERT PRODUCT
if (isset($_POST['insert'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $query = "INSERT INTO product (name, price, stock) VALUES (?, ?, ?)";

    $stmt = $connaction->prepare($query);
    $stmt->bind_param("sdi", $name, $price, $stock);
    $stmt->execute();

    header("Location: index.php");
    exit();
}

// UPDATE PRODUCT
if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $query = "UPDATE product SET name = ?, price = ?, stock = ? WHERE id = ?";

    $stmt = $connaction->prepare($query);
    $stmt->bind_param("sdii", $name, $price, $stock, $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}

// DELETE PRODUCT
if (isset($_POST['delete'])) {

    $id = $_POST['id'];

    $query = "DELETE FROM product WHERE id = ?";

    $stmt = $connaction->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}

// EDIT PRODUCT
$editData = null;

if (isset($_GET['edit'])) {

    $id = $_GET['edit'];

    $query = "SELECT * FROM product WHERE id = ?";

    $stmt = $connaction->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $resultEdit = $stmt->get_result();
    $editData = $resultEdit->fetch_assoc();
}

// READ PRODUCTS
$query = "SELECT * FROM product";

$result = $connaction->query($query);

// LOAD FORM AND TABLE
include 'form.php';

?>
