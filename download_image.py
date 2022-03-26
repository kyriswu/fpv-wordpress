import urllib.request
import os
import sys
from PIL import Image

# img,图片地址
i = sys.argv[1]
# path,保存路径
p = sys.argv[2]

img_request = urllib.request.Request(i)
img_response = urllib.request.urlopen(img_request)
img = img_response.read()

with open(p, 'wb') as f:
    f.write(img)

try:
    _img = Image.open(p)    # 如果图片不存在，报错FileNotFoundError
    _img.load()    # 如果图片不完整，报错OSError: image file is truncated
    return True
except (FileNotFoundError, OSError) as ex:
    print(ex)
    return False

