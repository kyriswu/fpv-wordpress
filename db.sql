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

CREATE TABLE IF NOT EXISTS `parts` (
    `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `parts_type_id` int(11) NOT NULL COMMENT '零件类型',
    `name` varchar(100) NOT NULL COMMENT '零件名',
    `origin_name` varchar(100) NOT NULL COMMENT '（原始）零件名',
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
    PRIMARY KEY (`id`)
)ENGINE=InnoDB DEFAULT CHARSET=UTF8 COMMENT='FPV清单';

CREATE TABLE IF NOT EXISTS `spider_fpv` (
    `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `url` varchar(256) NOT NULL COMMENT '原文链接',
    `spider_id` int(11) NOT NULL COMMENT '源站的内容ID',
    `content` text NOT NULL DEFAULT '' COMMENT '内容',
    `photos` text NOT NULL DEFAULT '' COMMENT '图片',
    `parts` text NOT NULL DEFAULT  '' COMMENT '零件',
    `wp_posts_id` int(11) NOT NULL DEFAULT 0 COMMENT '关联文章ID',
    `update_time` datetime NOT NULL,
    `create_time` datetime NOT NULL,
    unique key `unique_spider_id`(`spider_id`),
    PRIMARY KEY (`id`)
)ENGINE=InnoDB DEFAULT CHARSET=UTF8 COMMENT='爬虫记录表';



