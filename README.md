# 验证 ip 地址是否可以访问系统

# 安装说明

## 1、设置环境变量

RSHD_IP_VERIFY_URL 存放验证 ip 的域名，程序从环境变量读取这个值。

下面的命令中把 `域名.com` 替换成真实的域名。

运行完下面命令后重新打开命令行或者 phpstrom 才能生效。

```shell
# linux 如果存在则修改、不存在则添加
sudo sed -i '/^RSHD_IP_VERIFY_URL=/d' /etc/environment && echo 'RSHD_IP_VERIFY_URL="http://域名.com/"' | sudo tee -a /etc/environment

# windows 给当前用户设置环境变量，如果存在则修改、不存在则添加
setx RSHD_IP_VERIFY_URL "http://域名.com/"
```

## 2、安装

```php
composer require guoguo882010/ip-verify
```

## 3、使用

```php

// 存在返回 true，不存在返回 false
IPVerify::check('220.220.91.249');

```
