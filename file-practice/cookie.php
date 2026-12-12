<?php

setcookie("username", "Fahad", time() + 3600, "/");

if (isset($_COOKIE["username"])) {
    echo "Welcome " . $_COOKIE["username"];
} else {
    echo "Cookie is being created. Refresh the page!";
}

?>


