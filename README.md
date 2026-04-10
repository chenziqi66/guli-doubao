# 激励管理系统

一个功能完整的激励管理系统，支持多种激励类别、在线申请、管理员审批、PDF证书生成和邮件发送。

## 功能特性

- ✅ **多种激励类别** - 支持年度优秀员工奖、创新贡献奖、客户服务之星、学习成长奖等
- ✅ **动态申请表单** - 每种激励类别对应不同的申请表单
- ✅ **用户认证系统** - 用户注册、登录、权限管理
- ✅ **管理员面板** - 申请审核、批准/拒绝、数据统计
- ✅ **PDF证书生成** - 申请批准后自动生成正式PDF证书
- ✅ **邮件通知** - 通过邮件发送审批结果和PDF证书
- ✅ **申请追踪** - 用户可查看申请状态和历史记录

## 系统要求

- PHP 7.0+
- MySQL 5.7+
- Apache/Nginx
- PDO PHP Extension
- mbstring PHP Extension

## 安装步骤

### 1. 数据库配置

1. 创建MySQL数据库
2. 导入 `database/schema.sql` 初始化数据库
3. 修改 `config/config.php` 中的数据库连接信息

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'incentive_management');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
```

### 2. 系统配置

修改 `config/config.php` 中的系统配置：

```php
define('SITE_URL', 'http://your-domain.com');
```

### 3. 邮件配置

修改 `config/config.php` 中的SMTP配置：

```php
define('SMTP_HOST', 'smtp.example.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@example.com');
define('SMTP_PASS', 'your-password');
define('SMTP_FROM', 'noreply@example.com');
define('SMTP_FROM_NAME', '激励管理系统');
```

### 4. 安装TCPDF（可选但推荐）

1. 下载 TCPDF 库: https://tcpdf.org/
2. 解压到 `lib/tcpdf/` 目录
3. 系统会自动检测并使用TCPDF生成PDF证书

### 5. 安装PHPMailer（推荐）

1. 下载 PHPMailer: https://github.com/PHPMailer/PHPMailer
2. 解压到 `lib/phpmailer/` 目录
3. 系统会优先使用SMTP发送邮件

### 6. 目录权限

确保以下目录可写：
- `uploads/pdfs/` - 存储生成的PDF证书

## 默认账号

### 管理员
- 用户名: `admin`
- 密码: `password`

### 测试用户
- 用户名: `user1`
- 密码: `password`

## 目录结构

```
doubao/
├── config/
│   ├── config.php          # 系统配置
│   └── database.php        # 数据库连接
├── database/
│   └── schema.sql          # 数据库结构
├── assets/
│   └── css/
│       └── style.css       # 样式文件
├── lib/
│   ├── PDFGenerator.php    # PDF生成器
│   ├── EmailSender.php     # 邮件发送器
│   ├── tcpdf/              # TCPDF库 (需自行安装)
│   └── phpmailer/          # PHPMailer库 (需自行安装)
├── uploads/
│   └── pdfs/               # 生成的PDF证书
├── admin/
│   ├── index.php           # 管理后台首页
│   └── review.php          # 申请审核页面
├── index.php               # 用户首页
├── login.php               # 用户登录
├── register.php            # 用户注册
├── logout.php              # 退出登录
├── apply.php               # 提交申请
├── my-applications.php     # 我的申请
├── application-detail.php  # 申请详情
└── README.md               # 本文档
```

## 使用流程

### 用户端流程
1. 用户注册/登录系统
2. 在首页选择激励类别
3. 填写对应申请表单并提交
4. 在"我的申请"中查看申请状态
5. 申请获批后可下载PDF证书

### 管理员流程
1. 使用管理员账号登录
2. 进入"管理后台"查看所有申请
3. 点击"审核"查看申请详情
4. 填写审批意见，选择"批准"或"拒绝"
5. 系统自动生成PDF证书并发送邮件

## 数据库说明

### users 用户表
- 存储用户账号、密码、角色等信息

### incentive_categories 激励类别表
- 存储激励类别名称、描述、表单字段定义（JSON）
- 表单字段定义示例：
```json
[{"name":"field_name","label":"字段标签","type":"text","required":true}]
```

### applications 申请表
- 存储用户提交的申请，包括表单数据、审批状态、PDF路径等

### email_logs 邮件日志表
- 记录邮件发送状态，便于排查问题

## 扩展开发

### 添加新的激励类别
直接在数据库 `incentive_categories` 表中插入记录，定义表单字段即可。

### 自定义PDF模板
编辑 `lib/PDFGenerator.php` 中的 `generateCertificatePDF` 函数。

### 自定义邮件模板
编辑 `lib/EmailSender.php` 中的邮件HTML内容。

## 安全说明

1. 所有用户输入都经过过滤和转义
2. 使用PDO预处理语句防止SQL注入
3. 密码使用bcrypt加密存储
4. 页面访问有权限控制

## 故障排查

### PDF无法生成
- 检查 `uploads/pdfs/` 目录权限
- 确认TCPDF正确安装
- PHP是否有足够内存

### 邮件无法发送
- 检查SMTP配置是否正确
- 确认服务器是否开放邮件端口
- 查看服务器邮件日志

## 技术栈

- 前端: HTML5, CSS3, Vanilla JavaScript
- 后端: PHP 7+ (PDO)
- 数据库: MySQL
- PDF: TCPDF
- 邮件: PHPMailer / mail()
