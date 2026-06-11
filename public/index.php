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
// [ 应用入口文件 ]
// 定义应用目录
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
define('APP_PATH', __DIR__ . '/../application/');
// 加载框架引导文件
require __DIR__ . '/../thinkphp/start.php';
