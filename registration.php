<?php
// Simple PHP user registration using JSON

$name = "";
$email = "";
$errors = [
    "name" => "",
    "email" => "",
    "password" => "",
    "confirm_password" => "",
    "file" => ""
];
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get form values
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    // 1. Basic validation
    if ($name === "") {
        $errors["name"] = "Name is required.";
    }

    if ($email === "") {
        $errors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format.";
    }

    if ($password === "") {
        $errors["password"] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Password must be at least 6 characters.";
    }

    if ($confirmPassword === "") {
        $errors["confirm_password"] = "Please confirm your password.";
    } elseif ($password !== $confirmPassword) {
        $errors["confirm_password"] = "Passwords do not match.";
    }

    // Check if there are no field errors
    $hasFieldErrors = false;
    foreach ($errors as $key => $value) {
        if ($key === "file") {
            continue;
        }
        if (!empty($value)) {
            $hasFieldErrors = true;
            break;
        }
    }

    if (!$hasFieldErrors) {
        $filePath = "users.json";

        // 2. Read existing users
        if (!file_exists($filePath)) {
            // Try to create file with empty array
            if (file_put_contents($filePath, "[]") === false) {
                $errors["file"] = "Could not create users file.";
            }
        }

        if (empty($errors["file"])) {
            $jsonData = file_get_contents($filePath);
            if ($jsonData === false) {
                $errors["file"] = "Could not read users file.";
            } else {
                $users = json_decode($jsonData, true);
                if (!is_array($users)) {
                    $users = [];
                }

                // 3. Hash password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // 4. Create new user array
                $newUser = [
                    "name" => $name,
                    "email" => $email,
                    "password" => $hashedPassword
                ];

                // 5. Add user to array and save
                $users[] = $newUser;
                $newJsonData = json_encode($users, JSON_PRETTY_PRINT);

                if (file_put_contents($filePath, $newJsonData) === false) {
                    $errors["file"] = "Could not save user data.";
                } else {
                    $successMessage = "Registration successful!";
                    // Clear form values
                    $name = "";
                    $email = "";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
    <h2>Register</h2>

    <?php if (!empty($successMessage)): ?>
        <div class="success"><?php echo htmlspecialchars($successMessage); ?></div>
    <?php endif; ?>

    <?php if (!empty($errors["file"])): ?>
        <div class="global-error"><?php echo htmlspecialchars($errors["file"]); ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="name">Name:</label>
            <input
                type="text"
                id="name"
                name="name"
                value="<?php echo htmlspecialchars($name); ?>"
            >
            <?php if (!empty($errors["name"])): ?>
                <div class="error"><?php echo htmlspecialchars($errors["name"]); ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input
                type="text"
                id="email"
                name="email"
                value="<?php echo htmlspecialchars($email); ?>"
            >
            <?php if (!empty($errors["email"])): ?>
                <div class="error"><?php echo htmlspecialchars($errors["email"]); ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input
                type="password"
                id="password"
                name="password"
            >
            <?php if (!empty($errors["password"])): ?>
                <div class="error"><?php echo htmlspecialchars($errors["password"]); ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password:</label>
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
            >
            <?php if (!empty($errors["confirm_password"])): ?>
                <div class="error"><?php echo htmlspecialchars($errors["confirm_password"]); ?></div>
            <?php endif; ?>
        </div>

        <button type="submit">Register</button>
    </form>
</div>
</body>
</html>
