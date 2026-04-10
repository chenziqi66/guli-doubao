<?php
require_once 'config/database.php';

if (isLoggedIn()) {
    redirect('/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];

    $user = $db->fetchOne("SELECT * FROM users WHERE username = ?", [$username]);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['email'] = $user['email'];
        
        setFlashMessage('success', '欢迎回来, ' . $user['full_name'] . '!');
        redirect('/index.php');
    } else {
        setFlashMessage('danger', '用户名或密码错误');
    }
}

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录 - 激励管理系统</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="auth-container">
            <div class="card">
                <div class="card-header">
                    <h2 class="text-center">用户登录</h2>
                </div>
                <?php if ($flash): ?>
                    <div class="alert alert-<?= $flash['type'] ?>">
                        <?= $flash['message'] ?>
                    </div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>用户名</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>密码</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%">登录</button>
                </form>
                <div class="text-center mt-20">
                    还没有账号? <a href="register.php">立即注册</a>
                </div>
                <div class="text-center mt-20" style="font-size: 0.875rem; color: #666;">
                    <p>测试账号: admin / password</p>
                    <p>测试用户: user1 / password</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
