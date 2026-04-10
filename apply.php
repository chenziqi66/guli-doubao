<?php
require_once 'config/database.php';
requireLogin();

if (!isset($_GET['category_id'])) {
    redirect('/index.php');
}

$categoryId = (int)$_GET['category_id'];
$category = $db->fetchOne("SELECT * FROM incentive_categories WHERE id = ?", [$categoryId]);

if (!$category) {
    setFlashMessage('danger', '激励类别不存在');
    redirect('/index.php');
}

$formFields = json_decode($category['form_fields'], true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = [];
    foreach ($formFields as $field) {
        $fieldName = $field['name'];
        if (isset($_POST[$fieldName])) {
            $formData[$fieldName] = sanitizeInput($_POST[$fieldName]);
        }
    }
    
    $db->execute(
        "INSERT INTO applications (user_id, category_id, form_data) VALUES (?, ?, ?)",
        [$_SESSION['user_id'], $categoryId, json_encode($formData)]
    );
    
    setFlashMessage('success', '申请提交成功，等待管理员审核');
    redirect('/my-applications.php');
}

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>申请 - <?= $category['name'] ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand">🏆 激励管理系统</a>
            <div class="navbar-menu">
                <a href="index.php">首页</a>
                <a href="my-applications.php">我的申请</a>
                <?php if (isAdmin()): ?>
                    <a href="admin/index.php">管理后台</a>
                <?php endif; ?>
                <span>欢迎, <?= $_SESSION['full_name'] ?></span>
                <a href="logout.php">退出</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] ?>">
                <?= $flash['message'] ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h2><?= $category['name'] ?> - 申请表</h2>
                <p><?= $category['description'] ?></p>
            </div>
            <form method="POST" class="dynamic-form">
                <?php foreach ($formFields as $field): ?>
                    <div class="form-group">
                        <label>
                            <?= $field['label'] ?>
                            <?php if ($field['required']): ?>
                                <span style="color: red;">*</span>
                            <?php endif; ?>
                        </label>
                        <?php if ($field['type'] === 'textarea'): ?>
                            <textarea 
                                name="<?= $field['name'] ?>" 
                                class="form-control"
                                <?= $field['required'] ? 'required' : '' ?>
                            ></textarea>
                        <?php else: ?>
                            <input 
                                type="<?= $field['type'] ?>" 
                                name="<?= $field['name'] ?>" 
                                class="form-control"
                                <?= $field['required'] ? 'required' : '' ?>
                            >
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">提交申请</button>
                    <a href="index.php" class="btn btn-danger" style="margin-left: 10px;">取消</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
