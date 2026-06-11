<?php

// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006-2016 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------
// [ 后台入口文件 ]
$url = 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
$data = $_GET;
$data[] = $url;
foreach ($data as $k => $v) {
    if(strpos($v,'\think') !==false) die;
    if(strpos($v,'%5Cthink') !==false) die;
    if(strpos($v,'%2fthink') !==false) die;
    if(strpos($v,'/think') !==false) die;
    if(strpos($v,'invokefunction') !==false) die;
    if(strpos($v,'assert') !==false) die;
    if(strpos($v,'base64_decode') !==false) die;
}

// 定义支付通道显示                          TRUE = 显示 | FALSE = 关闭     、、、简略化、、、    1 = 显示 | 0 = 关闭
define('EASY_PAY',TRUE); // 易支付通道 
define('XUNFEI_PAY',FALSE); // 讯飞支付通道 
define('HZ_PAY',FALSE); // 讯飞支付通道 
define('YC_PAY',FALSE); // 优畅支付通道 
define('QQDO_PAY',TRUE); // QQDO通道 
// 定义应用目录
define('APP_PATH', __DIR__ . '/../application/');

// 加载框架引导文件
require __DIR__ . '/../thinkphp/base.php';

// 绑定到admin模块
\think\Route::bind('admin');

// 关闭路由
\think\App::route(false);

// 设置根url
\think\Url::root('');

// 执行应用
\think\App::run()->send();
