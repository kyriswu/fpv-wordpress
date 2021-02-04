### 注意事项
- 上线前执行db.sql
- 把文章的路径设置为%postname%.html
- 创建分类：配置清单build

### python
> 设置非root用户爬虫
> https://docs.python.org/zh-cn/3/tutorial/venv.html

- pip3 install scrapy
- pip3 install pyopenssl ndg-httpsclient pyasn1 urllib3
- pip3 install pymysql
- pip3 install opencv-python-headless
- 设置代码中的用户UID GID,UPLOAD_PATH

### mysql
- show global variables like '%timeout%';
- 查看interactive_timeout
- 设置set global interactive_timeout=86400;
- 设置set global wait_timeout=86400;

```shell
# 执行sql文件
# source 4.sql;
