<?php if (!defined('THINK_PATH')) exit(); /*a:4:{s:75:"/www/wwwroot/www.520818.cn/public/../application/index/view/user/index.html";i:1568621008;s:69:"/www/wwwroot/www.520818.cn/application/index/view/layout/default.html";i:1557760016;s:66:"/www/wwwroot/www.520818.cn/application/index/view/common/meta.html";i:1549271018;s:68:"/www/wwwroot/www.520818.cn/application/index/view/common/script.html";i:1544617378;}*/ ?>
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
              <?php if($user['x'] == 0): ?><div class-"alert alert-warning"><b style="color:red">当前用户不能正常使用接口！状态：审核中，请联系人工客服:800838977【搜索QQ好友搜索不到，就搜索QQ公众号，或者搜索微信公众号：风吹雨科技运营，接入人工客服；】发您的网站给客服进行审核，审核通过后才可正常使用；</b></div><?php elseif($user['x'] == 2): ?><div class-"alert alert-warning"><b style="color:red">当前用户不能正常使用接口！状态：审核失败！原因：<?php echo $user['x_b']; ?></b></div><?php endif; ?>
			    <div class="col-md-3 col-sm-6">
                    <div class="widget">
                        <div class="quick-report-widget">
                            <span><font color="#000000">商户ID</font></span>
                            <h4><?php echo $user['api_id']; ?></h4>
                            <i class="fa fa-user skyblue-bg"></i>
                            <h5><a href="javascript:;" onclick="layer.alert('<?php echo $user['api_key']; ?>')"><font color="#000000">查看KEY密钥</font></a></h5>
                        </div>
                    </div><!-- Widget -->
                </div>
				<div class="col-md-3 col-sm-6">
                    <div class="widget">
                        <div class="quick-report-widget">
                            <span><font color="#000000">订单总数</font></span>
                            <h4><?php echo $orderCount; ?>条</h4>
                            <i class="fa fa-area-chart blue-bg"></i>
                            <h5><font color="#000000">今日订单 : <?php echo $orderCount2; ?>条</font></h5>
                        </div>
                    </div><!-- Widget -->
                </div>
				<div class="col-md-3 col-sm-6">
                    <div class="widget">
                        <div class="quick-report-widget">
                            <span><font color="#000000">今日收入</font></span>
                            <h4><?php echo $todayMoney; ?>元</h4>
                            <i class="fa fa-clock-o red-bg"></i>
                            <h5><font color="#000000">昨日收入 : <?php echo $yesterdayMoney; ?>元</font></h5>
                        </div>
                    </div><!-- Widget -->
                </div>
				<div class="col-md-3 col-sm-6">
                    <div class="widget">
                        <div class="quick-report-widget">
                            <span><font color="#000000">商户余额</font></span>
                            <h4 class="number"><?php echo round($user['money'],2); ?>元</h4>
                            <i class="fa fa-usd green-bg"></i>
                            <h5><font color="#000000">已结算 : <?php echo $withdrawMoney; ?>元</font></h5>
                        </div>
                    </div><!-- Widget -->
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="widget">
                        <div class="quick-all-report">
                            <div class="row">
                                <div class="col-md-2" <?php if(request()->isMobile()): ?>style="width: 33.333%;"<?php endif; ?>>
                                    <div class="quick-all">
                                        <i class="fa fa-qq fa-2x"></i>
                                        <h4><?php echo $aqq; ?></h4>
                                        <p>昨日QQ</p>
                                    </div>
                                </div>
                                <div class="col-md-2" <?php if(request()->isMobile()): ?>style="width: 33.333%;"<?php endif; ?>>
                                    <div class="quick-all">
                                        <i class="fa fa-weixin fa-2x"></i>
                                        <h4><?php echo $awx; ?></h4>
                                        <p>昨日微信</p>
                                    </div>
                                </div>
                                <div class="col-md-2" <?php if(request()->isMobile()): ?>style="width: 33.333%;"<?php endif; ?>>
                                    <div class="quick-all">
                                        <i class="fa fa-2x"><img src="/assets/img/alipay.png" height="30" style="border-radius:50px;"></i>
                                        <h4><?php echo $aali; ?></h4>
                                        <p>昨日支付宝</p>
                                    </div>
                                </div>
                                <div class="col-md-2" <?php if(request()->isMobile()): ?>style="width: 33.333%;"<?php endif; ?>>
                                    <div class="quick-all">
                                        <i class="fa fa-qq fa-2x" style="color: #3be3e4"></i>
                                        <h4><?php echo $qq; ?></h4>
                                        <p>今日QQ</p>
                                    </div>
                                </div>
                                <div class="col-md-2" <?php if(request()->isMobile()): ?>style="width: 33.333%;"<?php endif; ?>>
                                    <div class="quick-all">
                                        <i class="fa fa-weixin fa-2x" style="color: green"></i>
                                        <h4><?php echo $wx; ?></h4>
                                        <p>今日微信</p>
                                    </div>
                                </div>
                                <div class="col-md-2" <?php if(request()->isMobile()): ?>style="width: 33.333%;"<?php endif; ?>>
                                    <div class="quick-all">
                                        <i class="fa fa-2x"><img src="/assets/img/alipay.jpg" style="border-radius:50px;"></i>
                                        <h4><?php echo $ali; ?></h4>
                                        <p>今日支付宝</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                  <div class="widget">
                      
                        <style type="text/css">
                            .list-group {
                              margin-bottom: 0px;
                            }
                        </style>
                      <div class="support-ticket-sec" style="padding:0 0 0 0;">
                        <!--<div class="input-group">
                            <input class="form-control" type="text" value="商户ID：<?php echo $user['api_id']; ?>" style="border-radius: 0px" readonly="readonly">
                            <span class="input-group-btn"><a class="btn btn-warning" id="copy-btn" data-clipboard-text="<?php echo $user['api_id']; ?>">复制</a></span>
                        </div>
                        <div class="input-group">
                            <input class="form-control" type="text" value="密钥：<?php echo $user['api_key']; ?>" style="border-radius: 0px" readonly="readonly">
                            <span class="input-group-btn"><a class="btn btn-success" id="copy-btn" data-clipboard-text="<?php echo $user['api_key']; ?>">复制</a></span>
                        </div>-->
                        <input class="form-control" type="text" value="通道费率：QQ钱包<?php echo $qqrate; ?>%，微信<?php echo $wxrate; ?>%，支付宝<?php echo $alirate; ?>%" style="border-radius: 0px" readonly="readonly">
                        <div class="list-group">
                        
                        <?php if(is_array($gg) || $gg instanceof \think\Collection || $gg instanceof \think\Paginator): $i = 0; $__LIST__ = $gg;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                        	<a class="list-group-item">
                            <span class="pull-right"></span>
                            <em class="fa fa-fw fa-volume-up mr"></em><?php echo $vo['value']; ?></a>
                        <?php endforeach; endif; else: echo "" ;endif; ?>
                        </div>
                        <?php echo $site['notice']; ?>
                    </div>
              </div>              </div>

			  
				<div class="col-md-6">
                            <div class="widget">
                                
                                   <?php if(is_array($ggw) || $ggw instanceof \think\Collection || $ggw instanceof \think\Paginator): $i = 0; $__LIST__ = $ggw;if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                                        <a style="border-radius:0px" href="<?php echo $vo['href']; ?>" target="_blank" class="list-group-item"><span class="pull-right"> </span><em class="fa fa-fw fa-volume-up mr"></em><font color="#FF0000"><?php echo $vo['value']; ?><img border="0" width="32" src="/uploads/20190321/964d510402c2328d6e37e4793c6868d5.gif"></font></a>
                                    <?php endforeach; endif; else: echo "" ;endif; ?>
								<?php echo $site['user_right_html']; ?>
								   </div>                         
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