# My买卖 — 校园二手交易平台

一个 PHP + MySQL 的校园二手交易课程作业项目：注册登录、发布/上下架商品、搜索、分类浏览、首页排序、卖家主页、收藏、浏览记录、扫码购买（模拟）、订单状态、买家评价。

内置演示数据：8 个用户、30 件商品（覆盖全部 9 大分类，含已售/已下架状态）、4 笔订单、3 条评价、5 条收藏、6 条浏览记录。

## 环境要求

- PHP 8.1+（需 `pdo_mysql`、`mbstring` 扩展）
- MySQL 8.0+（或 MariaDB 10.4+，需支持 InnoDB）

## 部署步骤

### 1. 创建数据库账号

```sql
CREATE DATABASE IF NOT EXISTS ershou CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'ershou'@'localhost' IDENTIFIED BY 'ershou123';
GRANT ALL PRIVILEGES ON ershou.* TO 'ershou'@'localhost';
FLUSH PRIVILEGES;
```

数据库连接参数在 `config.php` 中修改（`DB_HOST` / `DB_USER` / `DB_PASS` / `DB_NAME`）。

### 2. 建表 + 导入种子数据

```bash
mysql -u ershou -p ershou < database/schema.sql   # 也可用 root 执行，脚本内含 CREATE DATABASE
php database/seed.php                             # 可重复运行，会先清空旧数据
```

### 3. 运行

> ⚠️ **每次开机后必须先启动 MySQL，再启动网站**，否则注册/登录会失败
>（页面会提示"数据库连接失败"）。WSL 默认没有 systemd 时 MySQL 不会自动启动。

**第 1 步：启动 MySQL**（WSL 内执行）

```bash
sudo mkdir -p /var/run/mysqld
sudo chown mysql:mysql /var/run/mysqld
sudo sh -c 'nohup mysqld_safe > /dev/null 2>&1 &'
# 等几秒后验证：
mysqladmin ping    # 应显示 mysqld is alive
```

**第 2 步：启动网站**

网站根目录（DocumentRoot）必须是 **`public/`**（应用代码不对外暴露）。

**方式一：PHP 内置服务器（快速体验）**

```bash
php -S 127.0.0.1:8000 -t public public/index.php
```

浏览器访问 http://127.0.0.1:8000 。注意：`php -S` 随终端关闭而停止，想后台常驻可加 `nohup`：
`nohup php -S 127.0.0.1:8000 -t public public/index.php > /tmp/site.log 2>&1 &`

**方式二：Apache**（`public/.htaccess` 已配好重写规则，把 `public` 设为站点根目录即可）

**可选：让 WSL 开机自动启动 MySQL**（需要重启 WSL 一次）

编辑 `/etc/wsl.conf` 把 `[boot]` 下的 `systemd=false` 改为 `systemd=true`，
然后在 Windows 执行 `wsl --shutdown` 并重新打开 WSL，再执行一次：
`sudo systemctl enable --now mysql`。此后 MySQL 随 WSL 自启，无需第 1 步。

## 种子测试账号

| 学号         | 密码         | 用户名 |
|--------------|--------------|--------|
| 2100093000   | 0000000000   | 小智   |
| 2100093011   | 12345678     | 小曹   |
| 2000199      | 000000       | 小李   |
| 2006         | 123456       | 小明   |
| 2003         | 0000         | 信管   |
| 2100093001   | wang123456   | 王同学 |
| 2100093002   | li123456     | 李同学 |
| 2100093003   | zhang123456  | 张同学 |

> 密码在数据库中均以 `password_hash` 加密存储。
> 小智的收藏/浏览记录里已预置内容；张同学有一笔"待评价"订单（登录后进"我购买的"体验评价流程）；王同学已购商品均"已评价"。

## 目录结构

```
config.php               全局配置（数据库、上传目录、h() 转义函数）
public/                  网站根目录（唯一对外暴露的目录）
 ├── index.php           前端控制器 + 路由表
 ├── .htaccess           Apache 重写规则
 ├── assets/             css、图片
 └── upload/             用户上传的商品图片/收款码（新增上传都存这里）
src/
 ├── Core/               Autoloader / Router / Auth（会话、CSRF、密码）/ Database(PDO)
 ├── Model/              User / Goods / Order（含购买事务）
 └── Controller/         Goods / User / Order 控制器
templates/               PHP 模板（layout.php 为公共布局）
database/
 ├── schema.sql          建库建表脚本
 ├── seed.php            种子数据导入脚本
 └── seeds/               种子数据（users.json / goods.json）
```

## 主要机制说明

- **路由**：`public/index.php` 中的路由表 → `src/Core/Router.php` 正则匹配 `{id}`/`{tag}` 参数。
- **安全**：全部 SQL 用 PDO 预处理；输出经 `h()`（htmlspecialchars）转义；所有 POST 表单带 CSRF 令牌；登录成功后 `session_regenerate_id` 防会话固定；上传文件经 `getimagesize` 白名单校验并随机重命名；排序参数经白名单校验后才拼入 SQL。
- **分类浏览**：`/goods/category/{分类}` 用 `FIND_IN_SET` 匹配商品的逗号分隔 `type_tags`，顶部分类栏全部指向真实分类页。
- **排序**：首页与分类页支持 最新 / 价格升序 / 价格降序（`?sort=` 参数，白名单校验）。
- **卖家主页**：`/seller/{id}` 展示该用户全部在售商品；详情/支付/订单/评价页的卖家名字可点击进入。
- **购买**：`Order::purchase()` 在事务中"锁定商品 → 校验状态/卖家 → 插入订单 → 标记已售"，配合 `(buyer_id, goods_id)` 唯一键防止重复购买/并发超卖；已购买过的买家再次提交会得到明确的"您已购买过此商品"提示。
- **上传**：图片存到 `public/upload/`，数据库只存相对路径 `upload/xxx.png`，模板统一以 `/` 前缀输出。
- **种子数据**：`database/seeds/` 下 `users.json`（用户）、`goods.json`（商品，sold 商品可带 `buyer_student_id` 生成订单、`review` 生成评价）、`interactions.json`（收藏/浏览记录）；重跑 `seed.php` 会先清空再导入。
