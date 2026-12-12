<?php

setcookie("username", "Fahad", time() + 3600, "/");

echo "$_COOKIE[username]";

?>