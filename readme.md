### 注意事项
- 配置https证书
- 上线前执行db.sql
- 把文章的路径设置为%postname%.html
- 创建分类：配置清单-build,装备零件-parts(一级)，然后在parts下面创建子分类配件信息-info
- 腾讯云服务器那边开启1080，1087端口
- 上传v2ray程序，启动 nohup v2ray > v2ray.log 2>&1 &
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
wget https://pecl.php.net/get/imagick-3.4.4.tgz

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

