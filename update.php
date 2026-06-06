<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

require_once 'Database.php';
$database = new Database();
$db = $database->getConnection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $name = trim($_POST['name']);
    $role = $_POST['role'];

    $query = "UPDATE users SET name = :name, role = :role WHERE matric = :matric";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':role', $role);
    $stmt->bindParam(':matric', $matric);

    if ($stmt->execute()) {
        header("location: read.php");
        exit;
    }
} else {
    $matric = $_GET['matric'];
    $query = "SELECT matric, name, role FROM users WHERE matric = :matric";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':matric', $matric);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
    <style>
        :root { --primary: #2563eb; --bg: #f8fafc; --card: #ffffff; --text: #1e293b; --border: #cbd5e1; }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: var(--bg); color: var(--text); display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .card { background: var(--card); padding: 35px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); width: 100%; max-width: 420px; }
        h2 { margin-bottom: 20px; font-weight: 600; text-align: center; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 6px; }
        input, select { width: 100%; padding: 10px 14px; border: 1px solid var(--border); border-radius: 6px; font-size: 15px; outline: none; }
        input[readonly] { background: #f1f5f9; color: #64748b; cursor: not-allowed; }
        .btn-group { display: flex; gap: 10px; margin-top: 20px; }
        input[type="submit"] { background: var(--primary); color: white; border: none; font-weight: 600; cursor: pointer; flex: 2; padding: 12px; }
        input[type="submit"]:hover { background: #1d4ed8; }
        .btn-cancel { background: #e2e8f0; color: #475569; display: flex; justify-content: center; align-items: center; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 15px; flex: 1; }
        .btn-cancel:hover { background: #cbd5e1; }
    </style>
</head>
<body>
<div class="card">
    <h2>Update User</h2>
    <form action="update.php" method="POST">
        <div class="form-group">
            <label>Matric</label>
            <input type="text" name="matric" value="<?php echo htmlspecialchars($user['matric']); ?>" readonly>
        </div>
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
        </div>
        <div class="form-group">
            <label>Access Level</label>
            <select name="role" required>
                <option value="student" <?php echo ($user['role'] == 'student') ? 'selected' : ''; ?>>student</option>
                <option value="lecturer" <?php echo ($user['role'] == 'lecturer') ? 'selected' : ''; ?>>lecturer</option>
            </select>
        </div>
        <div class="btn-group">
            <input type="submit" value="Update">
            <a href="read.php" class="btn-cancel">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>