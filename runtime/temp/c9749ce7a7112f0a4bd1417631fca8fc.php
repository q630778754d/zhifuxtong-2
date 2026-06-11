<?php if (!defined('THINK_PATH')) exit(); /*a:4:{s:76:"/www/wwwroot/www.520818.cn/public/../application/index/view/user/charge.html";i:1553689392;s:69:"/www/wwwroot/www.520818.cn/application/index/view/layout/default.html";i:1557760016;s:66:"/www/wwwroot/www.520818.cn/application/index/view/common/meta.html";i:1549271018;s:68:"/www/wwwroot/www.520818.cn/application/index/view/common/script.html";i:1544617378;}*/ ?>
<!DOCTYPE html>
<html class="no-js">
<head>
    <meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $site['name']; ?> - 会员中心</title>
<meta name="keywords" content="<?php echo $site['keywords']; ?>" />
<meta name="description" content="<?php echo $site['desc']; ?>" />
<link href="/assets/css/backend<?php echo \think\Config::get('app_debug')?'':'.min'; ?>.css?v=<?php echo \think\Config::get('site.version'); ?>" rel="stylesheet">
<!--[if lt IE 9]>
  <script src="/assets/js/html5shiv.js"></script>
  <script src="/assets/js/respond.min.js"></script>
<![endif]-->
<script type="text/javascript">
    var require = {
        config:  <?php echo json_encode($config); ?>
    };
</script>
    <style type="text/css">
        .form-layer {height:100%;min-height:150px;min-width:300px;}
        .form-body {
            width:100%;
            overflow:auto;
            top:0;
            position:absolute;
            z-index:10;
            bottom:50px;
            padding:15px;
        }
        .form-layer .form-footer {
            height:50px;
            line-height:50px;
            background-color: #ecf0f1;
            width:100%;
            position:absolute;
            z-index:200;
            bottom:0;
            margin:0;
        }
        .form-footer .form-group{
            margin-left:0;
            margin-right:0;
        }
    </style>
    <style type="text/css">
      .msg-box{
        display: none!important;
      }
      input.form-control{
        border-radius: 0px!important;
      }
      .btn{
        border-radius: 0px!important;
      }
      li a{
        border-radius: 0px!important;
      }
      *{
        -webkit-overflow-scrolling: touch;
      }
    </style>
    <meta charset="utf-8">
    <meta name="author" content="bitlers">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/assets/user/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/user/css/icons.css">
    <link rel="stylesheet" href="/assets/user/css/main.css">
    <link rel="stylesheet" href="/assets/user/css/responsive.css">
</head>
<body>
<header class="simple-normal">
     <div class="top-bar">
          <div class="logo">
               <a href="" title=""><i class="fa fa-bullseye"></i> <?php echo $site['name']; ?></a>
          </div>
          <div class="menu-options"><span class="menu-action"><i></i></span></div>
          <div class="search-dashboard">
               <div class="responsive-search">
                    <a href="javascript:void(0)" title=""><img src="<?php echo empty($user['qq']) ? '/assets/img/avatar.png' : 'http://q4.qlogo.cn/headimg_dl?dst_uin='.$user['qq'].'&spec=100'; ?>" class="img-circle" height="40" alt="" /></a>
               </div>
          </div>
          <div class="top-bar-quick-sec hidden-xs">
               <div class="name-area">
                    <a href="javascript:void(0)" title=""><img src="<?php echo empty($user['qq']) ? '/assets/img/avatar.png' : 'http://q4.qlogo.cn/headimg_dl?dst_uin='.$user['qq'].'&spec=100'; ?>" alt="" /> <strong><?php echo $user['username']; ?></strong></a>
               </div>
          </div>
     </div>
     <div class="side-menu-sec" id="header-scroll">
          <div class="quick-report-side">
               <span>商户信息</span>
               <ul>
                    <li><div><strong><?php echo $orderMoney; ?></strong><span>流水</span></div></li>
                    <li><div><strong><?php echo round($user['money'],2); ?></strong><span>余额</span></div></li>
                    <li><div><strong><?php echo $user['freeze_money']; ?></strong><span>冻结余额</span></div></li>
               </ul>
          </div>
          <div class="side-menus"  style="margin-bottom: 20px;">
               <span>会员中心</span>
               <nav>
                    <ul class="parent-menu">
                         <li>
                              <a href="/index/user/index" title=""><i class="fa fa-home"></i><span>会员中心</span></a>
                         </li>
                      <?php if ( !strpos($_SERVER['HTTP_USER_AGENT'], 'MicroMessenger') ) { ?>
                         <li>
                              <a href="/index/user/weixin" title=""><i class="fa fa-weixin"></i><span>绑定微信</span></a>
                         </li>
                          <?php } ?>
                         <li>
                              <a href="/index/user/charge" title=""><i class="fa fa-clock-o"></i><span>模式选择</span></a>
                         </li>
                         <li>
                              <a href="/index/user/profile" title=""><i class="fa fa-user"></i><span>个人资料</span></a>
                         </li>
                         <li>
                              <a href="/index/user/order" title=""><i class="fa fa-list"></i><span>订单管理</span></a>
                         </li>
                         <li>
                              <a href="/index/user/withdraw" title=""><i class="fa fa-cogs"></i><span>结算管理</span></a>
                         </li>
                         <li>
                              <a href="/index/user/agent" title=""><i class="fa fa-users"></i><span>代理中心</span></a>
                         </li>
                         <?php if($user['agent'] != 1): if($user['pid'] == 0): ?>
                         <li>
                              <a href="javascript:;" title="" class="btn-mark"><i class="fa fa-cloud"></i><span>填写邀请码<label class="pull-right badge badge-danger" style="background-color: #f00;">Hot</label></span></a>
                         </li>
                         <?php endif; endif; ?>
                         <li>
                              <a href="/index/user/logout" title=""><i class="fa fa-ban"></i><span>退出登陆</span></a>
                         </li>
                    </ul>
               </nav>
               
          </div>
          <?php if($site['moremenu']): ?>
          <div class="side-menus">
               <span>更多内容</span>
               <nav>
                    <ul class="parent-menu">
                         
                         <?php echo $site['moremenu']; ?>
                    </ul>
               </nav>
          </div>
          <?php endif; ?>
          <div class="side-menus">
               <nav>
                    <ul class="parent-menu">
                       <li>
                         </li><li>
                         </li><li>
                         </li><li>
                         </li>
                    </ul>
               </nav>
          </div>
     </div>
</header>
<div class="main-content">
    <div class="panel-content" style="margin-top: 50px;">
        <div class="main-content-area" style="margin-top: -10px;">
            <div class="row">
  <div class="col-sm-3">
  </div>
  <div class="col-sm-6">
    <div class="widget">
        <div class="widget-title">
            <h3>模式选择</h3>
        </div>
        <div class="task-graph panel-body">
          <div class="alert alert-success">
            这是一个新类型自定义模式：<br><?php if(request()->isMobile()): ?><br><?php endif; ?>
            余额扣费 (传统模式)：用户支付了一元订单 假如扣除你0.1元费率 你将有手续费差 用户无任何差【通俗说就是：手续费自己出】<br><?php if(request()->isMobile()): ?><br><?php endif; ?>
            订单加费 (奸商模式)：用户支付了一元订单 假如有0.1费率 即用户支付1.1元 用户将有金额增加 你无任何手续费【通俗说就是：手续费用户出，自己无手续费】
          </div>
          <form class="" method="post" action="/api/user/charge">
            <div class="form-group">
                <div class="input-group" style="margin-bottom: 0px;"><span class="input-group-addon"><span class="fa fa-cog"></span></span>
              <select class="form-control" name="charge" data-rule="required" style="font-size: 18px;">
                <option value="0" <?php if($user['charge'] == 0): ?> selected="selected" <?php endif; ?>>余额扣费</option>
                <option value="1" <?php if($user['charge'] == 1): ?> selected="selected" <?php endif; ?>>订单加费</option>
              </select>
            <button type="submit" class="btn btn-primary btn-block" style="margin-bottom: 0px;border-radius: 0px;">确认设置</button>
          </form>
    </div>
</div>
        </div>
    </div>
</div>
<script src="/assets/user/js/jquery-2.1.3.js"></script>
<script src="/assets/user/js/bootstrap.min.js"></script>
<script src="/assets/user/js/app.js?v=1233123"></script>
<script src="/assets/user/js/common.js"></script>
<script src="/assets/user/js/home1.js"></script>
<script src="//lib.baomitu.com/clipboard.js/1.7.1/clipboard.min.js"></script>
<script>
    $(document).ready(function(){
      var clipboard = new Clipboard('#copy-btn');
      clipboard.on('success', function(e) {
          layer.msg('复制成功！');
      });
      clipboard.on('error', function(e) {
          layer.msg('复制失败！');
      });
    });
    $(document).on("click", ".btn-mark", function () {
        layer.open({
            type: 1,
            skin: 'layui-layer-molv layui-col-md12',
            title: '邀请码填写',
            content: '<div id="" class="layui-layer-content panel-body"><input type="text" id="mark" class="form-control" value="" placeholder="输入邀请码"></div><div class="layui-layer-btn layui-layer-btn-" style="padding-top: 0px;"><a class="gomark" style="color:white" href="javascript:;">确定</a></div>'
        });
    });
    $(document).on("click", ".gomark", function () {
        var mark = $("#mark").val();
        Fast.api.ajax({
            url: "/index/user/mark",
            data: {"mark":mark},
        }, function (data, res) {
            setTimeout(function(){
                location.reload();
            },1000);
        });
    });
</script>
<script src="/assets/js/require<?php echo \think\Config::get('app_debug')?'':'.min'; ?>.js" data-main="/assets/js/require-frontend<?php echo \think\Config::get('app_debug')?'':'.min'; ?>.js?v=<?php echo $site['version']; ?>"></script>
</body>
</html>