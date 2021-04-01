CREATE TABLE IF NOT EXISTS `parts_type` (
    `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `type` varchar(50) NOT NULL COMMENT '类型（gear：装备；part：零件）',
    `name` varchar(100) NOT NULL COMMENT '类型名',
    `origin_name` varchar(100) NOT NULL COMMENT '（原始）类型名',
    `sort` tinyint NOT NULL DEFAULT 0 COMMENT '排序',
    `update_time` datetime NOT NULL,
    `create_time` datetime NOT NULL,
    PRIMARY KEY (`id`)
)ENGINE=InnoDB DEFAULT CHARSET=UTF8 COMMENT='零件类型表';


INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('part','机架','Frames',1,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('part','飞控','Flight Controllers',2,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('part','电调','ESCs',3,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('part','电机','Motors',4,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('part','桨叶','Propellers',5,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('part','摄像头','FPV Cameras',6,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('part','图传','FPV Transmitters',7,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('part','天线','Antennas',8,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('part','接收器','Receivers',9,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('part','电池','Batteries',10,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('part','分电板','Power Distribution',11,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('part','3D打印件','3D Print',12,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('part','五金材料','Hardware',13,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('part','其他零件','Misc Parts',14,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('gear','遥控器','Radios',1,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('gear','FPV眼镜','Goggles',2,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('gear','高清录像','HD Cameras',3,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('gear','小飞手','Video Receivers',4,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('gear','高频头','Radio Modules',5,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('gear','充电器','Battery Chargers',6,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('gear','电烙铁','Soldering Irons',7,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('gear','工具','Tools',8,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('gear','背包','Backpacks',9,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('gear','配件','Accessories',10,'2021-02-03 15:20:47','2021-02-03 15:20:47');
INSERT INTO parts_type(type,name,origin_name,sort,update_time,create_time) VALUE('gear','其他装备','Misc Supplies',11,'2021-02-03 15:20:47','2021-02-03 15:20:47');

CREATE TABLE IF NOT EXISTS `parts` (
    `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `parts_type_id` int(11) NOT NULL COMMENT '零件类型',
    `name` varchar(100) NOT NULL COMMENT '零件名',
    `img` varchar(256) NOT NULL DEFAULT '' COMMENT '零件图片',
    `origin_url` varchar(256) NOT NULL DEFAULT '' COMMENT '原始购买链接',
    `url` varchar(256) NOT NULL DEFAULT '' COMMENT '(到时候可拆分)购买链接',
    `price` float(5,2) NOT NULL DEFAULT 0 COMMENT '（到时候可拆分）价格',
    `update_time` datetime NOT NULL,
    `create_time` datetime NOT NULL,
    PRIMARY KEY (`id`)
)ENGINE=InnoDB DEFAULT CHARSET=UTF8 COMMENT='零件表';

CREATE TABLE IF NOT EXISTS `fpv_parts` (
    `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `fpv_id` int(11) NOT NULL COMMENT 'FPV ID(Posts ID)',
    `parts_id` int(11) NOT NULL COMMENT 'Parts ID',
    `update_time` datetime NOT NULL,
    `create_time` datetime NOT NULL,
    key `idx_fpv_id`(`fpv_id`),
    key `idx_parts_id`(`parts_id`),
    PRIMARY KEY (`id`)
)ENGINE=InnoDB DEFAULT CHARSET=UTF8 COMMENT='FPV清单';

CREATE TABLE IF NOT EXISTS `spider_fpv` (
    `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `url` varchar(256) NOT NULL COMMENT '原文链接',
    `spider_id` int(11) NOT NULL COMMENT '源站的内容ID',
    `content` text NOT NULL COMMENT '内容',
    `photos` text NOT NULL COMMENT '图片',
    `parts` text NOT NULL COMMENT '零件',
    `wp_posts_id` int(11) NOT NULL DEFAULT 0 COMMENT '关联文章ID',
    `update_time` datetime NOT NULL,
    `create_time` datetime NOT NULL,
    unique key `unique_spider_id`(`spider_id`),
    PRIMARY KEY (`id`)
)ENGINE=InnoDB DEFAULT CHARSET=UTF8 COMMENT='爬虫记录表';



CREATE TABLE IF NOT EXISTS `user_post` (
    `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `type` tinyint NOT NULL COMMENT '内容类型ID（1我要晒机2配置清单3闲聊灌水）',
    `content` text NOT NULL COMMENT '内容',
    `photos` text NOT NULL COMMENT '图片',
    `parts` text NOT NULL COMMENT '零件',
    `user` varchar(255) NULL COMMENT '用户',
    `title` varchar(255) NULL COMMENT '标题',
    `wp_posts_id` int(11) NOT NULL DEFAULT 0 COMMENT '关联文章ID',
    `status` tinyint NOT NULL DEFAULT 0 COMMENT '是否审核通过0否1是',
    `update_time` datetime NOT NULL,
    `create_time` datetime NOT NULL,
    PRIMARY KEY (`id`)
)ENGINE=InnoDB DEFAULT CHARSET=UTF8 COMMENT='用户发帖表';



