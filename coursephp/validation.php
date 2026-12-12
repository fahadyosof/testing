
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST["name"])) {
        echo "Name is required!";
    } else {
        $name = $_POST["name"];
        echo "Welcome " . htmlspecialchars($name);
    }
}

?>

<form method="POST" action="">
    <label>Name:</label>
    <input type="text" name="name">
    <button type="submit">Submit</button>
</form>
