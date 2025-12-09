<?php
// Initialize variables
$errors = [];
$success = "";
$name = $email = "";

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form values
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // ------------------------------
    // VALIDATION
    // ------------------------------

    // Validate name
    if (empty($name)) {
        $errors['name'] = "Name is required";
    }

    // Validate email
    if (empty($email)) {
        $errors['email'] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format";
    }

    // Validate password
    if (empty($password)) {
        $errors['password'] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters long";
    } elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
        $errors['password'] = "Password must contain at least one special character";
    }

    // Validate password match
    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match";
    }

    // ------------------------------
    // If NO validation errors → Save user
    // ------------------------------
    if (empty($errors)) {

        $file = "users.json";

        // Check if JSON file exists
        if (!file_exists($file)) {
            $errors['file'] = "Error: users.json not found!";
        } else {

            // Read JSON file
            $json = file_get_contents($file);

            if ($json === false) {
                $errors['file'] = "Error reading users.json file.";
            } else {

                // Decode JSON
                $users = json_decode($json, true);

                if (!is_array($users)) {
                    $users = [];
                }

                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Create new user array
                $new_user = [
                    "name" => $name,
                    "email" => $email,
                    "password" => $hashed_password
                ];

                // Add new user to list
                $users[] = $new_user;

                // Write updated JSON data
                if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
                    $success = "Registration successful!";
                    $name = $email = ""; // Clear input fields
                } else {
                    $errors['file'] = "Error writing to users.json file.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        .error { color: red; font-size: 14px; }
        .success { color: green; font-size: 16px; margin-bottom: 10px; }
        form { width: 350px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
        label { display: block; margin-top: 10px; }
        input { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 15px; padding: 10px; width: 100%; }
    </style>
</head>

<body>

<h2 style="text-align:center;">User Registration Form</h2>

<?php if (!empty($success)) : ?>
    <div class="success"><?php echo $success; ?></div>
<?php endif; ?>

<form method="POST">

    <label>Name</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
    <div class="error"><?php echo $errors['name'] ?? ""; ?></div>

    <label>Email</label>
    <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
    <div class="error"><?php echo $errors['email'] ?? ""; ?></div>

    <label>Password</label>
    <input type="password" name="password">
    <div class="error"><?php echo $errors['password'] ?? ""; ?></div>

    <label>Confirm Password</label>
    <input type="password" name="confirm_password">
    <div class="error"><?php echo $errors['confirm_password'] ?? ""; ?></div>

    <button type="submit">Register</button>
</form>

</body>
</html>
