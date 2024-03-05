### 注意事项
- 配置https证书
- 上线前执行db.sql
- 把文章的路径设置为%postname%.html
- 创建分类：配置清单-build,装备零件-parts(一级)，然后在parts下面创建子分类配件信息-info
- 腾讯云服务器那边开启1080，1087端口
- 上传v2ray程序，启动 nohup v2rafy > v2ray.log 2>&1 &
- 在wp-config里面添加配置
```bash
define('WP_POST_REVISIONS', false );// 禁用文章修订功能，false为关闭、修改为true为开启  
define('AUTOSAVE_INTERVAL', false ); // 设置自动保存间隔，单位是秒，默认60  
```
### python
> 设置非root用户爬虫
> https://docs.python.org/zh-cn/3/tutorial/venv.html

- pip3 install scrapy
- pip3 install pyopenssl ndg-httpsclient pyasn1 urllib3
- pip3 install pymysql
- pip3 install opencv-python-headless
- pip3 install selenium requests
- 设置代码中的用户UID GID,UPLOAD_PATH

- 下载最新版本chrome浏览器
  yum install https://dl.google.com/linux/direct/google-chrome-stable_current_x86_64.rpm
  google-chrome -version查看版本
- 下载对应版本的chromedriver https://chromedriver.chromium.org/downloads
  解压后移动到系统环境变量

### docker容器
docker network create mynetwork

/data/目录下的内容要从老机器复制过来，修改mysql目录权限chown -R 999:999 /data/mysql（999是mysql的用户id,可以命令确认：docker run --rm mysql:5.7 id mysql）
- docker run -d --name some-mysql --restart=always -v /data/mysql:/var/lib/mysql -v /data/mysql.cnf:/etc/mysql/conf.d/mysql.cnf --user 999:999 -p 3306:3306 -e MYSQL_ROOT_PASSWORD=root mysql:5.7
- docker run --network mynetwork --name some-redis --restart=always -v /data/redis:/data -d redis:7.0 redis-server --save 60 1 --loglevel warning

### mysql
- show global variables like '%timeout%';
- 查看interactive_timeout
- 设置set global interactive_timeout=86400;
- 设置set global wait_timeout=86400;

```shell
# 执行sql文件
# source 4.sql;

# 配置shadowsock + provixy
# https://app.yinxiang.com/shard/s10/nl/1/4231b9be-11c9-4d93-bda3-76fbc2a2f018?title=Linux/Mac%E5%91%BD%E4%BB%A4%E8%A1%8C%E7%BF%BB%E5%A2%99

# 修改相关动态配置 cos配置，php artisan上传oneindex配置
```
### php
- 安装imagick
```shell
yum install ImageMagick-devel
wget https://pecl.php.net/get/imagick-3.4.4.tgz --no-check-certificate

php开启proc_open,exec,shell_exec,proc_get_status函数

设置php上传文件最大为10G
nginx client_max_upload为10G

fpv-wordpress项目搜索artisan修改路径
olaindex搜索1.15.修改ip地址

安装node pm2
进入olaidnex项目目录
pm2 start nodeserver.js --name node-upload-server

云服务器开启 9090 8080端口,给node服务用


```

安装配置opcached扩展
[https://app.yinxiang.com/shard/s10/nl/16917935/52faf9a2-cb40-43e6-b421-33e01318fbb6](https://app.yinxiang.com/shard/s10/nl/16917935/52faf9a2-cb40-43e6-b421-33e01318fbb6)
![](http://storage.17fpv.com/tmp_share/2021/04/20/b0DaWA3u/_install_opcache.png "在这里输入图片标题")

onedrive缓存更新方式：
续费onedrive后直接登陆后台，获取新的token，然后去更新sqlite accounts表的accountSecret字段就好了


### 服务器迁移流程
```bash
centos7.6 php7.3
更新yum源：https://segmentfault.com/a/1190000022323818
服务器准备：yum install git wget
配置ssh客户端
安装NVM：https://github.com/nvm-sh/nvm#installing-and-updating
安装composer：https://getcomposer.org/download/
安装Docker：https://www.runoob.com/docker/centos-docker-install.html
安装Python3.6：(系统自带)

    2. 克隆项目到目录  
    3. 用scp命令把缺失的文件，文件夹复制到新主机（wp-config.php，wp-content/uploads目录）
        例如 scp ~/uploads.tar.gz root@1.15.114.179:/home/wwwroot/fpv-wordpress/wp-content/uploads
    4. 修改DNS，重启NGINX服务
    5. 更新pip:
    
      python3 -m pip install --upgrade pip
      python3 -m pip install --upgrade Pillow
      pip3 install urllib
```
### 数据库迁移流程
1.把数据库密码改成和之前一样
创建数据库 CREATE DATABASE `wordpress` CHARACTER SET utf8 COLLATE utf8_general_ci;
2.把数据库全部导入

### 论坛迁移流程
- 安装docker，启动docker
- 把/home/wwwroot/discuz目录打包发到新机器上，解压
- 迁移fpvbbs数据库
- 修改discuz目录的config.php中的数据库配置把数据库改成新的地址和端口
- 迁移nginx配置文件scp /usr/local/nginx/conf/vhost/bbs.17fpv.com.conf root@1.15.114.179:/usr/local/nginx/conf/vhost/bbs.17fpv.com.conf
- 修改dns
- 启动镜像docker run -d --restart=always   -p 10443:443   -v /home/wwwroot/discuz/data:/var/lib/discuz   -v /home/wwwroot/discuz/certs:/etc/nginx/certs   --privileged=true   ccr.ccs.tencentyun.com/discuzq/dzq:latest
- 查看官方文档，是否有需要更新的地方https://discuz.com/docs/Docker%20%E9%83%A8%E7%BD%B2%E6%96%B9%E5%BC%8F%E5%8D%87%E7%BA%A7.html
- （有空记得回来定期更新）

### APP更新流程
- nvm下载，下载nodejs

### admin.17fpv.com迁移步骤
1. 克隆fpvone-vue项目
2. 设置nginx配置文件
3. node -v 14.16.0
4. npm install
5. npm run build
### storage.17fpv.com
- 下载olaindex项目
- chmod -Rf 777 storage/
- 安装composer（https://getcomposer.org/download/）
- rm composer.lock
- composer upadte / composer install(提前修改composer.json里面的版本限制)
- 拷贝原来的storage/install/data/database.sqlite数据到新机器的storage/install/data/database.sqlite（覆盖）
- 命令行输入sqlite3，看是否安装了sqlite3
- 进入数据库：sqlite3 storage/install/data/database.sqlite
- Important：！去掉nginx的fastcgi.conf里面的php_admin_value配置（https://storage.17fpv.com/tmp_share/2022/03/25/sMEvOC9y/_%E6%B3%A8%E9%87%8A.sh?download=0）
- php_admin_value说明：https://www.iamle.com/archives/1609.html

### Onedrive/世纪互联更新流程
1.更新教程：https://storage.17fpv.com/video/onedrive%E6%9B%B4%E6%96%B0.mp4?download=0