<?php
require_once '../config/database.php';
requireAdmin();

$pendingCount = $db->fetchOne("SELECT COUNT(*) as count FROM applications WHERE status = 'pending'")['count'];
$approvedCount = $db->fetchOne("SELECT COUNT(*) as count FROM applications WHERE status = 'approved'")['count'];
$rejectedCount = $db->fetchOne("SELECT COUNT(*) as count FROM applications WHERE status = 'rejected'")['count'];
$userCount = $db->fetchOne("SELECT COUNT(*) as count FROM users")['count'];

$applications = $db->fetchAll(
    "SELECT a.*, c.name as category_name, u.full_name, u.email
     FROM applications a 
     JOIN incentive_categories c ON a.category_id = c.id
     JOIN users u ON a.user_id = u.id
     ORDER BY 
        CASE a.status WHEN 'pending' THEN 1 WHEN 'approved' THEN 2 ELSE 3 END,
        a.created_at DESC
     LIMIT 50"
);

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理后台 - 激励管理系统</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            text-align: center;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #667eea;
        }
        .stat-label {
            color: #666;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="../index.php" class="navbar-brand">🏆 激励管理系统</a>
            <div class="navbar-menu">
                <a href="index.php" class="active">管理后台</a>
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

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number" style="color: #ffc107;"><?= $pendingCount ?></div>
                <div class="stat-label">待审核申请</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="color: #28a745;"><?= $approvedCount ?></div>
                <div class="stat-label">已批准申请</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="color: #dc3545;"><?= $rejectedCount ?></div>
                <div class="stat-label">已拒绝申请</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="color: #667eea;"><?= $userCount ?></div>
                <div class="stat-label">注册用户</div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>申请管理</h2>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>编号</th>
                        <th>申请人</th>
                        <th>类别</th>
                        <th>状态</th>
                        <th>申请时间</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td>#<?= $app['id'] ?></td>
                            <td><?= $app['full_name'] ?></td>
                            <td><?= $app['category_name'] ?></td>
                            <td>
                                <span class="badge badge-<?= $app['status'] ?>">
                                    <?= ['pending' => '待审核', 'approved' => '已批准', 'rejected' => '已拒绝'][$app['status']] ?>
                                </span>
                            </td>
                            <td><?= date('Y-m-d H:i', strtotime($app['created_at'])) ?></td>
                            <td>
                                <div class="admin-actions">
                                    <a href="review.php?id=<?= $app['id'] ?>" class="btn btn-primary btn-sm">审核</a>
                                    <?php if ($app['pdf_path']): ?>
                                        <a href="../<?= $app['pdf_path'] ?>" target="_blank" class="btn btn-success btn-sm">PDF</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
