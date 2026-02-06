<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name  = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $role  = trim($_POST["role"]);

    if ($name && $email && $role) {

        $url = "https://project2-72658-default-rtdb.firebaseio.com/user.json";

        $data = [
            "name"  => $name,
            "email" => $email,
            "role"  => $role
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json"
            ]
        ]);

        $response = curl_exec($ch);

        if ($response === false) {
            $error = "cURL Error: " . curl_error($ch);
        } else {
            $success = "🎉 Student registered successfully!";
        }
    } else {
        $error = "❌ All fields are required";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Registration</title>

<style>
* {
    box-sizing: border-box;
    font-family: "Segoe UI", sans-serif;
}

body {
    margin: 0;
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    align-items: center;
    justify-content: center;
}

.form-card {
    background: #fff;
    width: 380px;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    animation: slideUp 0.6s ease;
}

@keyframes slideUp {
    from { transform: translateY(40px); opacity: 0; }
    to   { transform: translateY(0); opacity: 1; }
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
}

input, select, button {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 15px;
}

input:focus, select:focus {
    outline: none;
    border-color: #667eea;
}

button {
    background: #667eea;
    color: white;
    border: none;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

button:hover {
    background: #5a67d8;
}

.success {
    background: #e6fffa;
    color: #065f46;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
}

.footer {
    text-align: center;
    font-size: 13px;
    color: #666;
    margin-top: 10px;
}
</style>
</head>

<body>

<div class="form-card">
    <h2>Student Registration</h2>

    <?php if ($success): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>

        <select name="role" required>
            <option value="">Select Role</option>
            <option>Student</option>
            <option>Admin</option>
            <option>Faculty</option>
        </select>

        <button type="submit">Register</button>
    </form>

    <div class="footer">
        Firebase Realtime Database ✨
    </div>
</div>

</body>
</html>