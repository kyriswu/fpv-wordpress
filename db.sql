CREATE TABLE IF NOT EXISTS `parts_type` (
    `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `type` varchar(50) NOT NULL COMMENT '类型（gear：装备；part：零件）',
    `name` varchar(100) NOT NULL COMMENT '类型名',
    `origin_name` varchar(100) NOT NULL COMMENT '（原始）类型名',
    `sort` tinyint NOT NULL DEFAULT 0 COMMENT '排序',
    `updated_at` datetime NOT NULL,
    `created_at` datetime NOT NULL,
    PRIMARY KEY (`id`)
)ENGINE=InnoDB DEFAULT CHARSET=UTF8 COMMENT='零件类型表';

CREATE TABLE IF NOT EXISTS `parts` (
    `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `parts_type_id` int(11) NOT NULL COMMENT '零件类型',
    `name` varchar(100) NOT NULL COMMENT '零件名',
    `origin_name` varchar(100) NOT NULL COMMENT '（原始）零件名',
    `img` varchar(256) NOT NULL DEFAULT '' COMMENT '零件图片',
    `url` varchar(256) NOT NULL DEFAULT '' COMMENT '购买链接',
    `price` float(5,2) NOT NULL DEFAULT 0 COMMENT '价格',
    `updated_at` datetime NOT NULL,
    `created_at` datetime NOT NULL,
    PRIMARY KEY (`id`)
)ENGINE=InnoDB DEFAULT CHARSET=UTF8 COMMENT='零件表';

CREATE TABLE IF NOT EXISTS `fpv_parts` (
    `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID',
    `fpv_id` int(11) NOT NULL COMMENT 'FPV ID',
    `parts_id` int(11) NOT NULL COMMENT 'Parts ID',
    PRIMARY KEY (`id`)
)ENGINE=InnoDB DEFAULT CHARSET=UTF8 COMMENT='FPV清单';
