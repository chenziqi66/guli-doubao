<?php
require_once 'config/database.php';
requireLogin();

$categories = $db->fetchAll("SELECT * FROM incentive_categories WHERE is_active = 1");
$myApplications = $db->fetchAll(
    "SELECT a.*, c.name as category_name 
     FROM applications a 
     JOIN incentive_categories c ON a.category_id = c.id 
     WHERE a.user_id = ? 
     ORDER BY a.created_at DESC",
    [$_SESSION['user_id']]
);

$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>激励管理系统</title>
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
                <h2>选择激励类别</h2>
                <p>请选择您要申请的激励类型</p>
            </div>
            <div class="category-grid">
                <?php foreach ($categories as $category): ?>
                    <div class="category-card">
                        <h3><?= $category['name'] ?></h3>
                        <p><?= $category['description'] ?></p>
                        <a href="apply.php?category_id=<?= $category['id'] ?>" class="btn btn-primary btn-sm">
                            立即申请
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (!empty($myApplications)): ?>
            <div class="card">
                <div class="card-header">
                    <h2>我的最新申请</h2>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>申请编号</th>
                            <th>类别</th>
                            <th>状态</th>
                            <th>申请时间</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($myApplications, 0, 5) as $app): ?>
                            <tr>
                                <td>#<?= $app['id'] ?></td>
                                <td><?= $app['category_name'] ?></td>
                                <td>
                                    <span class="badge badge-<?= $app['status'] ?>">
                                        <?= ['pending' => '待审核', 'approved' => '已批准', 'rejected' => '已拒绝'][$app['status']] ?>
                                    </span>
                                </td>
                                <td><?= date('Y-m-d H:i', strtotime($app['created_at'])) ?></td>
                                <td>
                                    <a href="application-detail.php?id=<?= $app['id'] ?>">查看详情</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="mt-20">
                    <a href="my-applications.php" class="btn btn-primary">查看全部</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
