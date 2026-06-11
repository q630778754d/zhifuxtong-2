<?php if (!defined('THINK_PATH')) exit(); /*a:4:{s:75:"/www/wwwroot/www.520818.cn/public/../application/index/view/user/order.html";i:1557797760;s:69:"/www/wwwroot/www.520818.cn/application/index/view/layout/default.html";i:1557760016;s:66:"/www/wwwroot/www.520818.cn/application/index/view/common/meta.html";i:1549271018;s:68:"/www/wwwroot/www.520818.cn/application/index/view/common/script.html";i:1544617378;}*/ ?>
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
  <div class="col-sm-12">
   <div class="widget">
        <div class="widget-title">
             <h3>订单管理</h3>
             <span> <?php echo $count; ?>条</span>
        </div>
        <div class="task-graph panel-body">
          <form class="form-inline" method="get" action="">
            <div class="form-group">
                <div class="input-group" style="margin-bottom: 0px;"><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
        <input type="date" class="form-control input-inline " name="startDate" value="<?php echo empty(input('startDate')) ? date('Y-m-d',strtotime('-3 Month',time())) : input('startDate'); ?>" data-toggle="tooltip" title="" data-placement="top" data-original-title="选择开始时间" id="datepicker" >
        <?php if(request()->isMobile()): ?>
        </div>
        <div class="form-group">
        <?php endif; ?>
            <span class="input-group-addon">至</span>
        <input type="date" class="form-control input-inline " name="endDate" data-toggle="tooltip" title="" data-placement="top" data-original-title="选择结束时间" id="datepicker2" value="<?php echo empty(input('endDate')) ? date('Y-m-d',time()) : input('endDate'); ?>">
                </div>
              </div>
            <div class="form-group">
              <select name="status" class="form-control" data-toggle="tooltip" title="" data-placement="top" data-original-title="选择支付状态">
                <option value="" selected="">全部状态</option>
                <option value="0" <?php if(input('status') == '0'): ?> selected="selected" <?php endif; ?>>待付款</option>
                <option value="1" <?php if(input('status') == '1'): ?> selected="selected" <?php endif; ?>>已付款</option>
              </select>
            </div>
            <div class="form-group">
              <select class="form-control" name="type" data-toggle="tooltip" title="" data-placement="top" data-original-title="选择支付通道">
                <option value="" selected="">全部通道</option>
                <option value="qqpay" <?php if(input('type') == 'qqpay'): ?> selected="selected" <?php endif; ?>>QQ钱包</option>
                <option value="alipay" <?php if(input('type') == 'alipay'): ?> selected="selected" <?php endif; ?>>支付宝</option>
                <option value="wxpay" <?php if(input('type') == 'wxpay'): ?> selected="selected" <?php endif; ?>>微信</option>
              </select>
            </div>
            <div class="form-group">
              <select class="form-control" name="charge">
                <option value="" selected="">全部模式</option>
                <option value="1" <?php if(input('charge') == '1'): ?> selected="selected" <?php endif; ?>>订单加费</option>
                <option value="0" <?php if(input('charge') == '0'): ?> selected="selected" <?php endif; ?>>余额扣费</option>
              </select>
            </div>
            <div class="form-group">
              <select class="form-control" name="freeze">
                <option value="" selected="">全部订单</option>
                <option value="1" <?php if(input('freeze') == '1'): ?> selected="selected" <?php endif; ?>>被冻结订单</option>
                <option value="0" <?php if(input('freeze') == '0'): ?> selected="selected" <?php endif; ?>>正常订单</option>
              </select>
            </div>
            <div class="form-group">
              <input type="text" class="form-control" name="trade_no" placeholder="<?php echo $site['name']; ?>系统订单号" data-toggle="tooltip" title="" data-placement="top" data-original-title="<?php echo $site['name']; ?>系统订单号" value="<?php echo input('trade_no'); ?>">
            </div>
            <div class="form-group">
              <input type="text" class="form-control" name="out_trade_no" placeholder="输入商户订单号" data-toggle="tooltip" title="" data-placement="top" data-original-title="输入商户订单号" value="<?php echo input('out_trade_no'); ?>">
            </div>
            <div class="form-group">
              <input type="text" class="form-control" name="money" placeholder="输入商品金额" value="<?php echo input('money'); ?>">
            </div>
            <div class="form-group">
              <input type="text" class="form-control" name="name" placeholder="输入商品名称" value="<?php echo input('name'); ?>">
            </div>
            <button type="submit" class="btn btn-primary" style="margin-bottom: 0px;"><span class="glyphicon glyphicon-search"></span>搜索</button>
          </form>
          <hr>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                          <th>系统订单号</th>
                          <th>商户订单号</th>
                          <th>支付方式</th>
                          <th>模式</th>
                          <th>状态</th>
                          <th>名称</th>
                          <th>金额</th>
                          <th>创建时间</th>
                          <th>结束时间</th>
                          <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(is_array($res) || $res instanceof \think\Collection || $res instanceof \think\Paginator): $i = 0; $__LIST__ = $res;if( count($__LIST__)==0 ) : echo "<td colspan='10' class='text-center'>暂无订单数据.</td>" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                        <tr>
                          <td><?php echo $vo['trade_no']; ?></td>
                          <td><?php echo $vo['out_trade_no']; ?></td>
                          <td><?php echo $vo['type_text']; ?></td>
                          <td><?php if($vo['charge'] == 1): ?>
                              <span class="label label-info"> 订单加费</span>
                              <?php else: ?>
                              <span class="label label-default"> 余额扣费</span>
                              <?php endif; ?></td>
                          <td><?php if($vo['status'] == 1): ?>
                              <span class="label label-success"> 已付款</span>
                              <?php elseif($vo['status'] == 2): ?>
                              <span class="label label-danger"> 已退款</span>
                              <?php else: ?>
                              <span class="label label-warning"> 未支付</span>
                              <?php endif; ?></td>
                          <td><?php echo $vo['title']; ?></td>
                          <td><?php echo $vo['money']; ?></td>
                         <td><?php echo date('Y-m-d H:i:s',$vo['createtime']); ?></td>
                          <td><?php echo !empty($vo['updatetime'])?date('Y-m-d H:i:s',$vo['updatetime']) : '无'; ?></td>
                          <td>
                            <?php if($vo['freeze'] == 1): ?>
                            <a href="javascript" class="label label-danger">该笔订单已被冻结</a>
                            <?php else: if($vo['status'] == 1): 
                            $array=[
                                'pid'=>$user['api_id'],
                                'trade_no'=>$vo['trade_no'],
                                'out_trade_no'=>$vo['out_trade_no'],
                                'type'=>$vo['type'],
                                'name'=>$vo['title'],
                                'money'=>round($vo['money'],2),
                                'trade_status'=>'TRADE_SUCCESS'
                            ];
                            $arg = argSort(paraFilter($array));
                            $prestr = createLinkstring($arg);
                            $urlstr = createLinkstringUrlencode($arg);
                            $sign = md5Sign($prestr, $user['api_key']);
                            $n = strpos($vo['notify_url'],'?') ? '&' : '?';
                            $url = $vo['notify_url'].$n.$urlstr.'&sign='.$sign.'&sign_type=MD5';
                     ?>
                          <a href="<?php echo $url; ?>" target="_blank" class="label label-primary">补单</a>
                          <?php if($vo->way($vo['id'])): ?>
                          <a href="javascript:;" data-id="<?php echo $vo['id']; ?>" data-money="<?php echo $vo['money']; ?>" class="back label label-default">退款给用户</a>
                          <?php endif; else: ?>
                          无
                          <?php endif; endif; ?>
                    </td>
                      </tr>
                      <?php endforeach; endif; else: echo "<td colspan='10' class='text-center'>暂无订单数据.</td>" ;endif; ?>
                    </tbody>
                </table>
            </div>
            <?php echo $res->render(); ?>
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