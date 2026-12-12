
<?php
// get method
if (isset($_GET['name'])) {
    echo "Welcome " . $_GET['name'];
}

?>

<form method="GET" action="">
    <label>Your Name:</label>
    <input type="text" name="name">
    <button type="submit">Submit</button>
</form>

<?php
// post method
if (isset($_POST['name'])) {
    echo "Welcome " . $_POST['name'];
}

?>

<form method="POST" action="">
    <label>Your Name:</label>
    <input type="text" name="name">

    <button type="submit">Submit</button>
</form>

  <?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);

    if (empty($name)) {
        echo "Name is required!";
    } else {
        echo "Welcome " . htmlspecialchars($name);
    }

}

?>

<form method="POST">
    <input type="text" name="name">
    <button type="submit">Submit</button>
</form>