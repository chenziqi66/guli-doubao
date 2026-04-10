<?php
require_once 'config/database.php';
requireLogin();

if (!isset($_GET['id'])) {
    redirect('/my-applications.php');
}

$applicationId = (int)$_GET['id'];
$application = $db->fetchOne(
    "SELECT a.*, c.name as category_name, c.form_fields as category_fields, u.full_name, u.email
     FROM applications a 
     JOIN incentive_categories c ON a.category_id = c.id
     JOIN users u ON a.user_id = u.id
     WHERE a.id = ?",
    [$applicationId]
);

if (!$application || ($application['user_id'] != $_SESSION['user_id'] && !isAdmin())) {
    setFlashMessage('danger', '无权查看此申请');
    redirect('/index.php');
}

$formData = json_decode($application['form_data'], true);
$categoryFields = json_decode($application['category_fields'], true);

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>申请详情 #<?= $application['id'] ?></title>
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
                <h2>申请详情 #<?= $application['id'] ?></h2>
            </div>
            <div class="detail-row">
                <span class="detail-label">申请类别:</span>
                <span><?= $application['category_name'] ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">申请人:</span>
                <span><?= $application['full_name'] ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">申请状态:</span>
                <span class="badge badge-<?= $application['status'] ?>">
                    <?= ['pending' => '待审核', 'approved' => '已批准', 'rejected' => '已拒绝'][$application['status']] ?>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">申请时间:</span>
                <span><?= date('Y-m-d H:i:s', strtotime($application['created_at'])) ?></span>
            </div>
            <?php if ($application['admin_note']): ?>
                <div class="detail-row">
                    <span class="detail-label">审批意见:</span>
                    <span><?= $application['admin_note'] ?></span>
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>申请内容</h3>
            </div>
            <?php foreach ($categoryFields as $field): ?>
                <div class="detail-row">
                    <span class="detail-label"><?= $field['label'] ?>:</span>
                    <span><?= isset($formData[$field['name']]) ? nl2br($formData[$field['name']]) : '-' ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($application['pdf_path']): ?>
            <div class="card">
                <div class="card-header">
                    <h3>批准证书</h3>
                </div>
                <a href="<?= $application['pdf_path'] ?>" target="_blank" class="btn btn-primary">
                    📄 下载PDF证书
                </a>
            </div>
        <?php endif; ?>

        <div class="mt-20">
            <a href="javascript:history.back()" class="btn btn-primary">返回</a>
        </div>
    </div>
</body>
</html>
