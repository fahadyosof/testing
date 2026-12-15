<?php
session_start();

$conn = new mysqli("localhost", "root", "", "login_system");

if ($conn->connect_error) {
    die("Database connection failed!");
}

$conn->set_charset("utf8mb4");
$message = "";
$success = false;

// LOGOUT
if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header("Location: index.php");
    exit;
}

// REGISTER
if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email address!";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters!";
    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
        );

        $stmt->bind_param("sss", $name, $email, $hashedPassword);

        if ($stmt->execute()) {
            $message = "Account created successfully! Please login.";
            $success = true;
        } else {
            $message = "Email already exists!";
        }

        $stmt->close();
    }
}

// LOGIN
if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: index.php");
            exit;

        } else {
            $message = "Incorrect password!";
        }

    } else {
        $message = "Account not found!";
    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>

    <title>Login System</title>
</head>

<body class="bg-slate-950 min-h-screen flex items-center justify-center p-4">

<?php if (isset($_SESSION['user_id'])): ?>

    <!-- DASHBOARD -->

    <div class="bg-red-900 p-10 rounded-2xl w-full max-w-md text-center shadow-2xl">

        <div class="bg-indigo-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-5">
            <span class="text-white text-2xl font-bold"></span>
        </div>

        <h1 class="text-3xl font-bold text-white mb-3">
            Welcome!
        </h1>

        <p class="text-slate-400 mb-2">
            Hello, <?= htmlspecialchars($_SESSION['user_name']) ?>
        </p>

        <p class="text-green-400 mb-8">
            Login Successful!
        </p>

        <a href="?logout=1"
           class="block bg-red-600 hover:bg-red-700 text-white p-3 rounded-lg font-semibold">
            Logout
        </a>

    </div>

<?php else: ?>

    <!-- LOGIN / REGISTER -->

    <div class="bg-slate-900 p-8 rounded-2xl w-full max-w-md shadow-2xl">

        <div class="text-center mb-8">

            <div class="bg-indigo-600 w-14 h-14 rounded-xl flex items-center justify-center mx-auto mb-4">
                <span class="text-white text-2xl font-bold">L</span>
            </div>

            <h1 class="text-3xl font-bold text-white">
                <?= isset($_GET['register']) ? 'Create Account' : 'Welcome Back' ?>
            </h1>

            <p class="text-slate-400 mt-2">
                <?= isset($_GET['register']) ? 'Create your new account' : 'Login to your account' ?>
            </p>

        </div>

        <?php if ($message): ?>
            <div class="<?= $success ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400' ?> p-3 rounded-lg mb-5">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['register'])): ?>

            <form method="POST" class="space-y-5">

                <div>
                    <label class="text-slate-300 block mb-2">Full Name</label>

                    <input type="text" name="name" required
                        placeholder="Enter your name"
                        class="w-full p-3 rounded-lg bg-slate-800 text-white border border-slate-700 outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="text-slate-300 block mb-2">Email</label>

                    <input type="email" name="email" required
                        placeholder="example@gmail.com"
                        class="w-full p-3 rounded-lg bg-slate-800 text-white border border-slate-700 outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="text-slate-300 block mb-2">Password</label>

                    <input type="password" name="password" required minlength="8"
                        placeholder="Minimum 8 characters"
                        class="w-full p-3 rounded-lg bg-slate-800 text-white border border-slate-700 outline-none focus:border-indigo-500">
                </div>

                <button type="submit" name="register"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white p-3 rounded-lg font-semibold">
                    Create Account
                </button>

            </form>

            <p class="text-slate-400 text-center mt-6">
                Already have an account?
                <a href="index.php" class="text-indigo-400 hover:underline">Login</a>
            </p>

        <?php else: ?>

            <form method="POST" class="space-y-5">

                <div>
                    <label class="text-slate-300 block mb-2">Email Address</label>

                    <input type="email" name="email" required
                        placeholder="example@gmail.com"
                        class="w-full p-3 rounded-lg bg-slate-800 text-white border border-slate-700 outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="text-slate-300 block mb-2">Password</label>

                    <input type="password" name="password" required
                        placeholder="Enter password"
                        class="w-full p-3 rounded-lg bg-slate-800 text-white border border-slate-700 outline-none focus:border-indigo-500">
                </div>

                <button type="submit" name="login"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white p-3 rounded-lg font-semibold">
                    Login
                </button>

            </form>

            <p class="text-slate-400 text-center mt-6">
                Don't have an account?
                <a href="?register=1" class="text-indigo-400 hover:underline">Register</a>
            </p>

        <?php endif; ?>

    </div>

<?php endif; ?>

</body>
</html>