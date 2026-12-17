-- 校园二手交易平台 — InnoDB Schema
-- 替代旧的 MyISAM schema，增加外键约束、正确数据类型、主键

CREATE DATABASE IF NOT EXISTS ershou CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ershou;

-- 用户表（原 customer）
DROP TABLE IF EXISTS favorites;
DROP TABLE IF EXISTS browse_history;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS goods;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id  VARCHAR(20)  NOT NULL,
    password    VARCHAR(255) NOT NULL,
    phone       VARCHAR(20)  NOT NULL,
    name        VARCHAR(50)  NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_student_id (student_id),
    UNIQUE KEY uk_phone (phone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 商品表
CREATE TABLE goods (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    price       DECIMAL(10,2) NOT NULL,
    summary     TEXT,
    type_tags   VARCHAR(200) NOT NULL DEFAULT '',
    status      ENUM('unsold','sold','delisted') NOT NULL DEFAULT 'unsold',
    review_msg  TEXT,
    picture     VARCHAR(255) NOT NULL,
    qrcode      VARCHAR(255) NOT NULL DEFAULT '',
    seller_id   INT UNSIGNED NOT NULL,
    created_at  DATE NOT NULL,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_seller (seller_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 订单表（加自增主键和唯一约束防重复）
CREATE TABLE orders (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    buyer_id    INT UNSIGNED NOT NULL,
    goods_id    INT UNSIGNED NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (goods_id) REFERENCES goods(id) ON DELETE CASCADE,
    UNIQUE KEY uk_buyer_goods (buyer_id, goods_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 收藏表（原 shoucang）
CREATE TABLE favorites (
    user_id     INT UNSIGNED NOT NULL,
    goods_id    INT UNSIGNED NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, goods_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (goods_id) REFERENCES goods(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 浏览历史（原 liulan）
CREATE TABLE browse_history (
    user_id     INT UNSIGNED NOT NULL,
    goods_id    INT UNSIGNED NOT NULL,
    viewed_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, goods_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (goods_id) REFERENCES goods(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
