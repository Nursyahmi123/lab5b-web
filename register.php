<?php
require_once 'Database.php';

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();

    $matric = trim($_POST['matric']);
    $name = trim($_POST['name']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    try {
        $query = "INSERT INTO users (matric, name, password, role) VALUES (:matric, :name, :password, :role)";
        $stmt = $db->prepare($query);

        $stmt->bindParam(':matric', $matric);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':role', $role);

        if ($stmt->execute()) {
            $message = "Pendaftaran berjaya! Sila log masuk.";
            $message_type = "success";
        }
    } catch (PDOException $e) {
        $message = ($e->getCode() == 23000) ? "Ralat: No. Matrik telah wujud." : "Ralat: " . $e->getMessage();
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <style>
        :root { --primary: #2563eb; --bg: #f8fafc; --card: #ffffff; --text: #1e293b; --border: #cbd5e1; }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: var(--bg); color: var(--text); display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .card { background: var(--card); padding: 35px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); width: 100%; max-width: 420px; }
        h2 { text-align: center; margin-bottom: 20px; font-weight: 600; color: #0f172a; }
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; text-align: center; }
        .alert-success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        .alert-error { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 6px; }
        input, select { width: 100%; padding: 10px 14px; border: 1px solid var(--border); border-radius: 6px; font-size: 15px; outline: none; transition: 0.2s; }
        input:focus, select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,0.15); }
        input[type="submit"] { background: var(--primary); color: white; border: none; font-weight: 600; cursor: pointer; margin-top: 10px; }
        input[type="submit"]:hover { background: #1d4ed8; }
        .link { text-align: center; margin-top: 15px; font-size: 14px; }
        .link a { color: var(--primary); text-decoration: none; }
        .link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="card">
    <h2>Registration Form</h2>
    <?php if(!empty($message)): ?>
        <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    <form action="register.php" method="POST">
        <div class="form-group"><label>Matric</label><input type="text" name="matric" required></div>
        <div class="form-group"><label>Name</label><input type="text" name="name" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
        <div class="form-group">
            <label>Role</label>
            <select name="role" required>
                <option value="" disabled selected>Please select</option>
                <option value="student">student</option>
                <option value="lecturer">lecturer</option>
            </select>
        </div>
        <input type="submit" value="Submit">
    </form>
    <div class="link">Dah ada akaun? <a href="login.php">Log Masuk</a></div>
</div>
</body>
</html>