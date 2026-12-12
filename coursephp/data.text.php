<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $message = trim($_POST["message"]);

    if (empty($message)) {

        echo "Please enter a message.";

    } else {

        file_put_contents(
            "messages.txt",
            $message . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );

        echo "Message saved successfully!";
    }
}

?>

<form method="POST">

    <input type="text" name="message" placeholder="Enter your message">

    <button type="submit">Save Message</button>

</form>