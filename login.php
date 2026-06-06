<?php
session_start();
require_once 'Database.php';

$error = "";
$login_success = false; // Status untuk semak sama ada login berjaya

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();

    $matric = trim($_POST['matric']);
    $password = $_POST['password'];

    $query = "SELECT matric, name, password, role FROM users WHERE matric = :matric";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':matric', $matric);
    $stmt->execute();

    if ($stmt->rowCount() == 1) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (password_verify($password, $row['password'])) {
            // Set session jika pengesahan berjaya
            $_SESSION['loggedin'] = true;
            $_SESSION['matric'] = $row['matric'];
            $_SESSION['name'] = $row['name'];
            
            // Tukar status kepada true supaya HTML tahu untuk papar mesej sukses
            $login_success = true; 
        }
    }
    
    // Jika tidak berjaya (dan login_success masih false)
    if (!$login_success) {
        $error = "Invalid username or password, try <a href='login.php'>login</a> again.";
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Masuk</title>
    <style>
        :root { 
            --primary: #2563eb; 
            --primary-hover: #1d4ed8;
            --success: #16a34a;
            --success-hover: #15803d;
            --bg: #f8fafc; 
            --card: #ffffff; 
            --text: #1e293b; 
            --border: #cbd5e1; 
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: var(--bg); color: var(--text); display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .card { background: var(--card); padding: 35px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); width: 100%; max-width: 420px; }
        h2 { text-align: center; margin-bottom: 20px; font-weight: 600; color: #0f172a; }
        
        /* Kotak Notifikasi */
        .error-box { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 12px; border-radius: 6px; font-size: 14px; text-align: center; line-height: 1.5; margin-bottom: 20px; }
        .error-box a { color: #dc2626; font-weight: bold; text-decoration: underline; }
        
        .success-box { background: #f0fdf4; color: var(--success); border: 1px solid #bbf7d0; padding: 20px; border-radius: 6px; font-size: 16px; text-align: center; margin-bottom: 20px; font-weight: 500; }
        
        /* Struktur Borang */
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 6px; }
        input { width: 100%; padding: 10px 14px; border: 1px solid var(--border); border-radius: 6px; font-size: 15px; outline: none; transition: 0.2s; }
        input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,0.15); }
        
        /* Butang Aksi */
        input[type="submit"], .btn-continue { width: 100%; padding: 12px; font-size: 16px; font-weight: 600; color: white; border: none; border-radius: 6px; cursor: pointer; transition: 0.2s; text-align: center; display: block; text-decoration: none; }
        input[type="submit"] { background: var(--primary); margin-top: 10px; }
        input[type="submit"]:hover { background: var(--primary-hover); }
        
        .btn-continue { background: var(--success); }
        .btn-continue:hover { background: var(--success-hover); }
        
        .link { text-align: center; margin-top: 15px; font-size: 14px; }
        .link a { color: var(--primary); text-decoration: none; }
        .link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="card">

    <?php if ($login_success): ?>
        <h2>Login successful</h2>
        <div class="success-box">
            🎉 Login successful! Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?>.
        </div>
        <a href="read.php" class="btn-continue">Continue</a>

    <?php else: ?>
        <h2>Login Form</h2>

        <?php if(!empty($error)): ?>
            <div class="error-box"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="matric">Matric</label>
                <input type="text" name="matric" id="matric" value="<?php echo isset($_POST['matric']) ? htmlspecialchars($_POST['matric']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>
            <input type="submit" value="Login">
        </form>
        
        <div class="link"><a href="register.php">Register</a> here if you have not.</div>
    <?php endif; ?>

</div>
</body>
</html>