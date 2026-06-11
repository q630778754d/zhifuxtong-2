<?php if (!defined('THINK_PATH')) exit(); /*a:4:{s:75:"/www/wwwroot/www.520818.cn/public/../application/index/view/user/agent.html";i:1553439128;s:69:"/www/wwwroot/www.520818.cn/application/index/view/layout/default.html";i:1557760016;s:66:"/www/wwwroot/www.520818.cn/application/index/view/common/meta.html";i:1549271018;s:68:"/www/wwwroot/www.520818.cn/application/index/view/common/script.html";i:1544617378;}*/ ?>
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
            <style type="text/css">
  .table {
    width: 100%;
    max-width: 100%;
    margin-bottom: 0px;
}
</style>
<?php if($user['agent'] == 1): ?>
<div class="row">
  <div class="col-md-12">
    <div class="row">
        <div class="col-md-6">
          <div class="widget">
              <!--Panel heading-->
              <div class="widget-title">
                  <h3 class="">我的信息</h3>
              </div>
              <table class="table">
                  <tbody>
                      <tr>
                          <td>&nbsp;&nbsp;&nbsp;我的邀请码：<?php echo $user['agent_mark']; ?><div class="pull-right"><button type="button" id="copy-btn" data-clipboard-text="<?php echo $user['agent_mark']; ?>" class="btn label label-success">复制</button></div></td>
                      </tr>
                      <tr>
                          <td>&nbsp;&nbsp;&nbsp;我的成本费率 - QQ：<?php echo $qqrate; ?>% | 微信：<?php echo $wxrate; ?>% | 支付宝：<?php echo $alirate; ?>%</td>
                      </tr>
                      <tr>
                        <?php if($my): ?>
                          <td>&nbsp;&nbsp;&nbsp;我的下级费率 - QQ：<?php echo $myarr['qq']; ?>% | 微信：<?php echo $myarr['wx']; ?>% | 支付宝：<?php echo $myarr['ali']; ?>%<div class="pull-right"><button type="button" class="btn label label-success btn-edit">编辑</button></div></td>
                        <?php else: ?>
                          <td>&nbsp;&nbsp;&nbsp;我的下级费率 - 暂无下级用户</td>
                        <?php endif; ?>
                      </tr>
                  </tbody>
              </table>
              <div class="panel-footer"> 中间赚取差 - <?php if($my): ?> QQ：<?php echo $qq; ?>% | 微信：<?php echo $wx; ?>% | 支付宝：<?php echo $ali; ?>%<?php else: ?> 0% <?php endif; ?> 费率<div class="pull-right"><button type="button" class="btn label label-success btn-adduser">添加用户</button></div></div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="widget">
              <div class="" >
                  <div class="widget-title">
                    <h3 class="">财务信息</h3>
                </div>
                  <table class="table">
                    <tbody>
                        <tr>
                            <td>&nbsp;&nbsp;&nbsp;总共赚取：<?php echo $money; ?></td>
                        </tr>
                        <tr>
                            <td>&nbsp;&nbsp;&nbsp;今日收入：<?php echo $moneyToday; ?><div class="pull-right"><button type="button" class="btn label label-success">昨日:<?php echo $moneyY; ?></button></div></td>
                        </tr>
                        <tr>
                         <td>&nbsp;&nbsp;&nbsp;我的下级：<?php echo $pcount; ?></td>
                        </tr>
                    </tbody>
                </table>
                <div class="panel-footer"> 今日收入比例：<?php echo $b; ?>% - 下级总流水: <?php echo $pmoney; ?> - 今日下级流水: <?php echo $pmoneyToday; ?></div>
              </div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="widget">
            <div class="widget-title">
                <h3 class="">下级管理 <div class="pull-right"><?php echo $pcount; ?></div></h3>
            </div>
            <div class="task-graph panel-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                              <th>账号</th>
                              <th>今日流水</th>
                              <th>总流水</th>
                              <th>今日订单</th>
                              <th>总订单</th>
                              <th>手机号码</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php if(is_array($plist) || $plist instanceof \think\Collection || $plist instanceof \think\Paginator): $i = 0; $__LIST__ = $plist;if( count($__LIST__)==0 ) : echo "<tr class='no-records-found'><td colspan='14'>暂无下级</td></tr>" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                          <tr>
                              <td><?php echo $vo['username']; ?></td>
                              <td><?php echo $vo['moneyToday']; ?></td>
                              <td><?php echo $vo['money']; ?></td>
                              <td><?php echo $vo['countToday']; ?></td>
                              <td><?php echo $vo['count']; ?></td>
                              <td><?php echo $vo['mobile']; ?></td>
                          </tr>
                          <?php endforeach; endif; else: echo "<tr class='no-records-found'><td colspan='14'>暂无下级</td></tr>" ;endif; ?>
                        </tbody>
                    </table>
                </div>
              </div>
          </div>
        </div>
      </div>
  </div>
</div>
<?php else: ?>
<div class="row">
  <div class="col-md-12">
    <div class="widget">
      <div class="widget-title">
          <h3 class="">开通商户代理</h3>
      </div>
      <div class="task-graph panel-body">
        <div class="alert alert-success" style="padding: 15px;border-radius: 0px;margin-bottom: 1px;">
            开通代理拥有超低费率 管理属于自己的下级用户 赚取费率差
        </div>
        <input type="text" class="form-control input-lg" value="开通需要 <?php echo $site['agent_price']; ?> 元" readonly="readonly" style="margin-bottom: 1px;">
        <select class="form-control input-lg" id="type" style="font-size: 20px;line-height: 1.3333333;">
          <option value="alipay">支付宝</option>
          <option value="wxpay">微信</option>
          <option value="qqpay">QQ钱包</option>
        </select>
      </div>
      <div class="panel-footer"> <a href="/index/user/index" class="btn btn-default">返回首页</a><a href="javascript:;" class="btn btn-success btn-agent pull-right">立即开通</a></div>
    </div>

  </div>
</div>
<?php endif; ?>

<script type="text/html" id="addusertpl">
    <form id="adduser-form" class="form-horizontal form-layer" method="POST" action="<?php echo url('api/user/adduser'); ?>" style="box-sizing: border-box;min-height: 300px;">
        <div class="form-body" style="box-sizing: border-box;">
            <input type="hidden" name="action" value="adduser" />
            <div class="form-group" data-type="username">
                <label for="username" class="control-label col-xs-12 col-sm-3" style="box-sizing: border-box;"><?php echo __('用户名'); ?>:</label>
                <div class="col-xs-12 col-sm-8">
                    <input type="text" class="form-control" id="username" name="username" value="" data-rule="required;username" placeholder="" style="box-sizing: border-box;">
                    <span class="msg-box"></span>
                </div>
            </div>
            <div class="form-group" data-type="email">
                <label for="email" class="control-label col-xs-12 col-sm-3" style="box-sizing: border-box;"><?php echo __('邮箱'); ?>:</label>
                <div class="col-xs-12 col-sm-8">
                    <input type="text" class="form-control" id="email" name="email" value="" data-rule="required;email" placeholder="" style="box-sizing: border-box;">
                    <span class="msg-box"></span>
                </div>
            </div>
            <div class="form-group" data-type="mobile">
                <label for="mobile" class="control-label col-xs-12 col-sm-3" style="box-sizing: border-box;"><?php echo __('手机号'); ?>:</label>
                <div class="col-xs-12 col-sm-8">
                    <input type="text" class="form-control" id="mobile" name="mobile" value="" data-rule="required;mobile" placeholder="" style="box-sizing: border-box;">
                    <span class="msg-box"></span>
                </div>
            </div>
            <div class="form-group" data-type="qq">
                <label for="qq" class="control-label col-xs-12 col-sm-3" style="box-sizing: border-box;"><?php echo __('QQ号'); ?>:</label>
                <div class="col-xs-12 col-sm-8">
                    <input type="text" class="form-control" id="qq" name="qq" value="" data-rule="required;qq" placeholder="" style="box-sizing: border-box;">
                    <span class="msg-box"></span>
                </div>
            </div>
            <div class="form-group" data-type="password">
                <label for="password" class="control-label col-xs-12 col-sm-3" style="box-sizing: border-box;"><?php echo __('密码'); ?>:</label>
                <div class="col-xs-12 col-sm-8">
                    <input type="password" class="form-control" id="password" name="password" value="" data-rule="required;password" placeholder="" style="box-sizing: border-box;">
                    <span class="msg-box"></span>
                </div>
            </div>
            <div class="form-group">
                <label for="captcha" class="control-label col-xs-12 col-sm-3" style="box-sizing: border-box;"><?php echo __('验证码'); ?>:</label>
                <div class="col-xs-12 col-sm-8">
                    <div class="input-group">
                        <input type="text" name="captcha" class="form-control" data-rule="required;length(4);"  style="box-sizing: border-box;"/>
                        <span class="input-group-btn" style="padding:0;border:none;">
                            <img src="/api/common/captcha" style="height: 35px;" onclick="this.src = '/api/common/captcha?r=' + Math.random();"/>
                        </span>
                    </div>
                    <span class="msg-box"></span>
                </div>
            </div>
        </div>
        <div class="form-group form-footer" style="box-sizing: border-box;">
            <label class="control-label col-xs-12 col-sm-3" style="box-sizing: border-box;"></label>
            <div class="col-xs-12 col-sm-8" style="box-sizing: border-box;">
                <button type="submit" class="btn btn-md btn-info"><?php echo __('Ok'); ?></button>
            </div>
        </div>
    </form>
</script>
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