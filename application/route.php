<?php
return [
    //别名配置,别名只能是映射到控制器且访问时必须加上请求的方法
    '__alias__'   => [
    	'user'  =>  'index/User',
    	'ajax'  =>  'index/Ajax',
    	'cron'  =>  'index/Cron',
    ],
    //变量规则
    '__pattern__' => [
    ],

];
