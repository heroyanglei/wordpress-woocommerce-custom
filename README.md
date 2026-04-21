# WordPress 电商测试项目

基于 WordPress + WooCommerce 的电商测试环境

## 目录结构

```
wordpress/
├── docker-compose.yml      # Docker 配置文件
├── plugins/                # WordPress 插件目录
│   └── README.md
├── themes/                 # WordPress 主题目录
│   └── README.md
├── uploads/                # 上传文件目录
│   └── README.md
├── wp-config.php          # WordPress 配置文件（自动生成）
└── README.md
```

## 快速启动

### 1. 创建必要目录

```bash
mkdir -p wordpress/plugins wordpress/themes wordpress/uploads
```

### 2. 启动 WordPress

```bash
cd wordpress
docker-compose up -d
```

### 3. 访问 WordPress

打开浏览器访问: http://localhost:8888

## WooCommerce 安装步骤

### 方法一：WordPress 后台安装

1. 访问 http://localhost:8888
2. 完成 WordPress 初始化设置（设置站点标题、用户名、密码）
3. 登录后台后，访问 **插件 > 安装插件**
4. 搜索 "WooCommerce"
5. 点击"立即安装"然后"启用"

### 方法二：使用 WP-CLI 安装

```bash
# 进入 WordPress CLI 容器
docker exec -it wordpress_cli bash

# 安装 WooCommerce
wp plugin install woocommerce --activate --allow-root

# 创建电商测试数据
wp wc seed --yes
```

## 数据库配置

WordPress 使用独立的 MySQL 8.0 数据库：
- 数据库名: `wordpress`
- 用户名: `wordpress`
- 密码: `wordpress`
- 主机: `db`
- 端口: `3306`

## 端口

- WordPress: http://localhost:8888
- phpMyAdmin: http://localhost:8889
- 数据库: localhost:3306 (仅内部)

## 常用命令

### 查看日志
```bash
docker logs wordpress_app -f
```

### 进入 WordPress 容器
```bash
docker exec -it wordpress_app bash
```

### 进入 WordPress CLI
```bash
docker exec -it wordpress_cli bash
```

### 重启服务
```bash
docker-compose restart
```

### 停止服务
```bash
docker-compose down
```

### 完全删除（包括数据）
```bash
docker-compose down -v
```

## 数据持久化

所有数据存储在 Docker volumes 中：
- `db_data` - MySQL 数据库数据
- `wordpress_data` - WordPress 文件和数据

## 自定义配置

### 修改 WordPress 管理员邮箱
```bash
docker exec wordpress_app wp option update admin_email admin@example.com --allow-root
```

### 安装其他电商插件
```bash
docker exec wordpress_cli wp plugin install stripe --activate --allow-root
docker exec wordpress_cli wp plugin install paypal-checkout --activate --allow-root
```
