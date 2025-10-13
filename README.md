# 验证 ip 地址是否可以访问系统

# 安装说明

## 1、安装

```php
composer require guoguo882010/ip-verify
```

## 2、使用

```php
// 存在返回 true，不存在返回 false
IPVerify::check('220.220.91.249', 'http://验证域名.com');
```
