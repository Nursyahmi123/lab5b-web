<?php
session_start();
// Sekatan Session (Sistem keselamatan dinding log masuk)
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

require_once 'Database.php';
$database = new Database();
$db = $database->getConnection();

$query = "SELECT matric, name, role FROM users";
$stmt = $db->query($query);
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Senarai Pengguna</title>
    <style>
        :root { --bg: #f8fafc; --card: #ffffff; --text: #1e293b; --border: #e2e8f0; }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: var(--bg); color: var(--text); padding: 40px 20px; display: flex; justify-content: center; }
        .container { background: var(--card); padding: 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); width: 100%; max-width: 800px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 2px solid var(--bg); padding-bottom: 15px; }
        h2 { font-weight: 600; color: #0f172a; }
        .btn-logout { background: #ef4444; color: white; padding: 8px 16px; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 14px; transition: 0.2s; }
        .btn-logout:hover { background: #dc2626; }
        
        table { width: 100%; border-collapse: collapse; text-align: left; margin-top: 10px; }
        th { background: #f1f5f9; color: #475569; font-weight: 600; padding: 14px; font-size: 14px; border-bottom: 2px solid var(--border); }
        td { padding: 14px; border-bottom: 1px solid var(--border); font-size: 15px; color: #334155; }
        tr:hover { background: #f8fafc; }
        
        .btn-action { padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 13px; font-weight: 600; display: inline-block; }
        .btn-update { background: #e0f2fe; color: #0369a1; margin-right: 5px; }
        .btn-update:hover { background: #bae6fd; }
        .btn-delete { background: #fee2e2; color: #b91c1c; }
        .btn-delete:hover { background: #fecaca; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>User Information List</h2>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Access Level</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['matric']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['role']); ?></td>
                <td>
                    <a href="update.php?matric=<?php echo $row['matric']; ?>" class="btn-action btn-update">Update</a>
                    <a href="delete.php?matric=<?php echo $row['matric']; ?>" class="btn-action btn-delete" onclick="return confirm('Adakah anda pasti mahu memadam pengguna ini?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>