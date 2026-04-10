<?php
require_once 'config/database.php';

if (isLoggedIn()) {
    redirect('/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username']);
    $email = sanitizeInput($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = sanitizeInput($_POST['full_name']);
    $department = sanitizeInput($_POST['department']);

    $existing = $db->fetchOne("SELECT id FROM users WHERE username = ? OR email = ?", [$username, $email]);
    
    if ($existing) {
        setFlashMessage('danger', '用户名或邮箱已存在');
    } else {
        $db->execute(
            "INSERT INTO users (username, email, password, full_name, department) VALUES (?, ?, ?, ?, ?)",
            [$username, $email, $password, $full_name, $department]
        );
        
        setFlashMessage('success', '注册成功，请登录');
        redirect('/login.php');
    }
}

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>注册 - 激励管理系统</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="auth-container">
            <div class="card">
                <div class="card-header">
                    <h2 class="text-center">用户注册</h2>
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
                        <label>邮箱</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>姓名</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>部门</label>
                        <input type="text" name="department" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>密码</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%">注册</button>
                </form>
                <div class="text-center mt-20">
                    已有账号? <a href="login.php">立即登录</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
