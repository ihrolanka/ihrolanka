<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';
$redirect = $_GET['redirect'] ?? 'dashboard.php';

// Default Admin credentials (support admin / admin or admin / ihrol@2026)
$validUsers = [
    'admin' => ['ihrol@2026', 'admin', 'admin123'],
    'ihrol' => ['ihrol@2026', 'admin123']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (isset($validUsers[$username]) && in_array($password, $validUsers[$username])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        $_SESSION['login_time'] = time();
        
        // Sanitize redirect URL
        $target = (strpos($redirect, 'login.php') === false && !empty($redirect)) ? $redirect : 'dashboard.php';
        header("Location: " . $target);
        exit;
    } else {
        $error = "Invalid username or password. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>IHROL Lanka - Admin Portal Access</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- BoxIcons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --primary: #f97316;
            --primary-hover: #ea580c;
            --secondary: #0284c7;
            --dark-bg: #090e17;
            --card-bg: rgba(18, 25, 41, 0.95);
            --border: rgba(255, 255, 255, 0.1);
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }
        body {
            background: #06090e;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        /* Mobile background glow */
        body::before {
            content: '';
            position: absolute;
            top: -100px;
            left: 50%;
            transform: translateX(-50%);
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            z-index: 0;
            pointer-events: none;
        }
        .login-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 35px 28px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.7);
            position: relative;
            z-index: 1;
            backdrop-filter: blur(20px);
        }
        .brand-header {
            text-align: center;
            margin-bottom: 28px;
        }
        .brand-logo {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: 2px solid var(--primary);
            box-shadow: 0 0 25px rgba(249, 115, 22, 0.35);
            margin-bottom: 12px;
            object-fit: cover;
        }
        .brand-header h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #fff;
        }
        .brand-header p {
            font-size: 0.82rem;
            color: #94a3b8;
            margin-top: 4px;
        }
        .badge-admin {
            display: inline-block;
            background: rgba(249, 115, 22, 0.15);
            color: var(--primary);
            border: 1px solid rgba(249, 115, 22, 0.3);
            border-radius: 20px;
            padding: 4px 14px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 8px;
        }
        .error-banner {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #fca5a5;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 8px;
        }
        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-wrap i {
            position: absolute;
            left: 14px;
            font-size: 1.25rem;
            color: #64748b;
            transition: color 0.2s;
        }
        .input-wrap input {
            width: 100%;
            background: rgba(9, 14, 23, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            padding: 14px 14px 14px 44px;
            font-size: 0.95rem;
            color: #fff;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .input-wrap input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.2);
        }
        .input-wrap input:focus + i {
            color: var(--primary);
        }
        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            border: none;
            border-radius: 14px;
            padding: 14px;
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(249, 115, 22, 0.35);
            transition: transform 0.15s, opacity 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 10px;
        }
        .btn-submit:active {
            transform: scale(0.98);
        }
        .back-link {
            text-align: center;
            margin-top: 24px;
        }
        .back-link a {
            color: #94a3b8;
            font-size: 0.85rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s;
        }
        .back-link a:hover {
            color: #fff;
        }
        .default-credentials-hint {
            margin-top: 20px;
            padding: 10px 14px;
            background: rgba(2, 132, 199, 0.1);
            border: 1px dashed rgba(2, 132, 199, 0.3);
            border-radius: 10px;
            font-size: 0.78rem;
            color: #7dd3fc;
            text-align: center;
            line-height: 1.4;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="brand-header">
            <img src="assets/images/logo.jpg" class="brand-logo" alt="IHROL Logo">
            <h2>IHROL LANKA</h2>
            <p>Authorized Administrative Control</p>
            <div class="badge-admin"><i class='bx bxs-lock-alt'></i> Admin Access</div>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error-banner">
                <i class='bx bx-error-circle' style="font-size: 1.3rem;"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php<?php echo !empty($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''; ?>">
            <div class="form-group">
                <label for="username">Admin Username</label>
                <div class="input-wrap">
                    <i class='bx bx-user'></i>
                    <input type="text" id="username" name="username" placeholder="Enter username (e.g. admin)" required autocomplete="username" autofocus value="<?php echo htmlspecialchars($_POST['username'] ?? 'admin'); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Admin Password</label>
                <div class="input-wrap">
                    <i class='bx bx-key'></i>
                    <input type="password" id="password" name="password" placeholder="Enter secure password" required autocomplete="current-password">
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class='bx bx-log-in-circle'></i> Secure Sign In
            </button>
        </form>

        <div class="default-credentials-hint">
            <i class='bx bx-info-circle'></i> Default Admin Login: <strong>admin</strong> | Password: <strong>ihrol@2026</strong> (or <strong>admin</strong>)
        </div>

        <div class="back-link">
            <a href="index.php"><i class='bx bx-arrow-back'></i> Return to Public Homepage</a>
        </div>
    </div>

</body>
</html>
