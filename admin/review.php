<?php
require_once '../config/database.php';
requireAdmin();

if (!isset($_GET['id'])) {
    redirect('/admin/index.php');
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

if (!$application) {
    setFlashMessage('danger', '申请不存在');
    redirect('/admin/index.php');
}

$formData = json_decode($application['form_data'], true);
$categoryFields = json_decode($application['category_fields'], true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $adminNote = sanitizeInput($_POST['admin_note']);
    
    if ($status === 'approved') {
        require_once '../lib/PDFGenerator.php';
        $pdfPath = generateCertificatePDF($application, $formData);
        
        require_once '../lib/EmailSender.php';
        $emailSent = sendApprovalEmail($application['email'], $application['full_name'], $application['category_name'], $pdfPath);
        
        $db->execute(
            "UPDATE applications SET status = ?, admin_note = ?, pdf_path = ?, approved_at = NOW() WHERE id = ?",
            [$status, $adminNote, str_replace('../', '', $pdfPath), $applicationId]
        );
        
        setFlashMessage('success', '申请已批准，证书已生成并发送邮件');
    } else {
        $db->execute(
            "UPDATE applications SET status = ?, admin_note = ? WHERE id = ?",
            [$status, $adminNote, $applicationId]
        );
        
        setFlashMessage('success', '申请已拒绝');
    }
    
    redirect('/admin/index.php');
}

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>审核申请 #<?= $application['id'] ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="../index.php" class="navbar-brand">🏆 激励管理系统</a>
            <div class="navbar-menu">
                <a href="index.php">管理后台</a>
                <a href="../index.php">返回前台</a>
                <span>欢迎, <?= $_SESSION['full_name'] ?></span>
                <a href="../logout.php">退出</a>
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
                <h2>审核申请 #<?= $application['id'] ?></h2>
            </div>
            <div class="detail-row">
                <span class="detail-label">申请类别:</span>
                <span><?= $application['category_name'] ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">申请人:</span>
                <span><?= $application['full_name'] ?> (<?= $application['email'] ?>)</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">当前状态:</span>
                <span class="badge badge-<?= $application['status'] ?>">
                    <?= ['pending' => '待审核', 'approved' => '已批准', 'rejected' => '已拒绝'][$application['status']] ?>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">申请时间:</span>
                <span><?= date('Y-m-d H:i:s', strtotime($application['created_at'])) ?></span>
            </div>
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

        <?php if ($application['status'] === 'pending'): ?>
            <div class="card">
                <div class="card-header">
                    <h3>审批操作</h3>
                </div>
                <form method="POST">
                    <div class="form-group">
                        <label>审批意见</label>
                        <textarea name="admin_note" class="form-control" placeholder="请输入审批意见..."></textarea>
                    </div>
                    <div class="form-group">
                        <button type="submit" name="status" value="approved" class="btn btn-success" onclick="return confirm('确定批准此申请？将生成PDF证书并发送邮件。')">
                            ✓ 批准申请
                        </button>
                        <button type="submit" name="status" value="rejected" class="btn btn-danger" style="margin-left: 10px;" onclick="return confirm('确定拒绝此申请？')">
                            ✗ 拒绝申请
                        </button>
                        <a href="index.php" class="btn btn-primary" style="margin-left: 10px;">返回</a>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-header">
                    <h3>审批结果</h3>
                </div>
                <div class="detail-row">
                    <span class="detail-label">最终状态:</span>
                    <span class="badge badge-<?= $application['status'] ?>">
                        <?= ['pending' => '待审核', 'approved' => '已批准', 'rejected' => '已拒绝'][$application['status']] ?>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">审批意见:</span>
                    <span><?= $application['admin_note'] ?: '无' ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">审批时间:</span>
                    <span><?= $application['approved_at'] ? date('Y-m-d H:i:s', strtotime($application['approved_at'])) : '-' ?></span>
                </div>
                <?php if ($application['pdf_path']): ?>
                    <div class="detail-row">
                        <span class="detail-label">PDF证书:</span>
                        <a href="../<?= $application['pdf_path'] ?>" target="_blank" class="btn btn-primary btn-sm">下载查看</a>
                    </div>
                <?php endif; ?>
                <div class="mt-20">
                    <a href="index.php" class="btn btn-primary">返回列表</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
