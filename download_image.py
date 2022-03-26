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

isValidImage = True
try:
    Image.open(img).verify()
except:
    isValidImage = False
print(isValidImage)
if isValidImage:
    with open(p, 'wb') as f:
        f.write(img)

