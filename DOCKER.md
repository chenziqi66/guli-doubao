# Docker 部署指南

## 修复505错误说明

505错误（HTTP Version Not Supported）通常由以下原因导致：

1. ❌ 硬编码的重定向URL缺少正确的HTTP协议头
2. ❌ Apache未配置ServerName导致警告
3. ❌ 重定向时未指定正确的HTTP状态码
4. ❌ 反向代理与PHP内置服务器通信协议不兼容

## 已修复内容

✅ 动态检测HTTP/HTTPS协议和主机名
✅ 添加Apache ServerName配置
✅ 重定向使用明确的 `HTTP/1.1 302 Found` 状态码
✅ 在headers已发送时使用JavaScript降级重定向
✅ 环境变量支持数据库配置
✅ 自动数据库初始化
✅ 自动权限设置

## 快速启动

### 1. 构建并启动容器

```bash
docker-compose up -d --build
```

### 2. 等待容器启动（约30秒），然后访问

```
http://localhost:8000
```

### 3. 默认登录账号

| 角色 | 用户名 | 密码 |
|------|--------|------|
| 管理员 | admin | password |
| 测试用户 | user1 | password |

## 常用命令

### 查看容器日志
```bash
docker-compose logs -f web
```

### 查看数据库日志
```bash
docker-compose logs -f db
```

### 进入Web容器
```bash
docker-compose exec web bash
```

### 重启服务
```bash
docker-compose restart
```

### 停止并删除容器（保留数据库）
```bash
docker-compose down
```

### 完全重置（删除数据库数据）
```bash
docker-compose down -v
```

## 容器健康检查

访问 `http://localhost:8000/health.php` 检查系统状态

## 故障排查

### 出现500错误
1. 检查logs: `docker-compose logs web`
2. 确保MySQL已完全启动（首次启动需约15秒）
3. 重新启动: `docker-compose restart web`

### 数据库连接失败
1. 等待MySQL完全启动
2. 手动执行数据库初始化:
```bash
docker-compose exec web php init-db.php
```

### 权限问题
```bash
docker-compose exec web chmod -R 777 /var/www/html/uploads
```

## 端口说明

| 服务 | 端口 | 说明 |
|------|------|------|
| Web | 8000 | Apache + PHP |
| MySQL | 3306 | 可直接用客户端连接 |

## MySQL连接信息

- Host: `db` (容器内部) / `localhost:3306` (外部)
- Database: `incentive_management`
- Username: `root`
- Password: `root`
