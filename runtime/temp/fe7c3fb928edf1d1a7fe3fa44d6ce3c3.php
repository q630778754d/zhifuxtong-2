<?php if (!defined('THINK_PATH')) exit(); /*a:4:{s:77:"/www/wwwroot/www.520818.cn/public/../application/index/view/user/profile.html";i:1581073837;s:69:"/www/wwwroot/www.520818.cn/application/index/view/layout/default.html";i:1557760016;s:66:"/www/wwwroot/www.520818.cn/application/index/view/common/meta.html";i:1549271018;s:68:"/www/wwwroot/www.520818.cn/application/index/view/common/script.html";i:1544617378;}*/ ?>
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
  <div class="col-md-12">

    <div class="widget white no-padding">
      <div class="widget-tabs">
           <ul class="nav nav-tabs">
                <li class="active">
                    <a data-toggle="tab" data-target="#demo-lft-tab-1">提现</a>
                </li>
                <li class="">
                    <a data-toggle="tab" data-target="#demo-lft-tab-4">换绑</a>
                </li>
                <li class="">
                    <a data-toggle="tab" data-target="#demo-lft-tab-3">改密</a>
                </li>
                <li class="">
                    <a data-toggle="tab" data-target="#demo-lft-tab-2">API</a>
                </li>
             <li class="">
               <?php if(!$user['qq_openid']): ?>
				<a class="btn-qq" data-target="#demo-lft-tab-2" href="javascript:void(0);"><i class="fa fa-qq"> 绑定QQ</i></a>
               <?php else: ?>
				<a class="btn-fqq" data-target="#demo-lft-tab-2" href="javascript:void(0);"><i class="fa fa-qq"> 已绑定QQ</i></a>
               <?php endif; ?>
                </li>
           </ul>
           <div class="tab-content">
                     <div id="demo-lft-tab-1" class="tab-pane fade active in">
              <form id="profile-form" class="" role="form" data-toggle="validator" method="POST" action="<?php echo url('api/user/profile'); ?>">
                  <?php echo token(); ?>
                  <div style="display: none">
                      <input class="form-control col-md-7 col-xs-12" name="mobile" id="mobile" type="text" value="<?php echo XEncode($user['id']); ?>" readonly="readonly">
                  </div>
                  <div class="">
                      <div class="row">
                          <div class="col-sm-6">
                              <div class="form-group">
                                  <label class="control-label">收款方式</label>
                                  <select id="c-withdraw_type" data-rule="required" class="form-control" name="withdraw_type">
                                    <?php if($site['qqwithdraw'] == '1'): ?>
                                      <option value="QQ钱包" <?php if($user['withdraw_type'] == 'QQ钱包'): ?> selected="selected"<?php endif; ?>>QQ钱包</option>
                                      <?php endif; if($site['wxwithdraw'] == '1'): ?>
                                      <option value="微信" <?php if($user['withdraw_type'] == '微信'): ?> selected="selected"<?php endif; ?>>微信</option>
                                      <?php endif; if($site['aliwithdraw'] == '1'): ?>
                                      <option value="支付宝" <?php if($user['withdraw_type'] == '支付宝'): ?> selected="selected"<?php endif; ?>>支付宝</option>
                                      <?php endif; if($site['yhwithdraw'] == '1'): ?>
                                      <option value="银行卡" <?php if($user['withdraw_type'] == '银行卡'): ?> selected="selected"<?php endif; ?>>银行卡</option>
                                      <?php endif; ?>
                                  </select>
                              </div>
                          </div>
                          <div class="col-sm-6">
                              <div class="form-group">
                                  <label class="control-label">收款名字</label>
                                  <input id="c-withdraw_name" data-rule="required" data-tip="QQ即昵称 其他为真实姓名 填错可能会导致提现出错" class="form-control" name="withdraw_name" type="text" value="<?php echo $user['withdraw_name']; ?>">
                              </div>
                          </div>
                      </div>
                      <div class="row">
                          <div class="col-sm-6">
                              <div class="form-group">
                                  <label class="control-label">收款账号【微信结算需要打Openid，支付宝QQ打正常账号即可】</label>
                                  <input id="c-withdraw_account" data-rule="required" class="form-control" name="withdraw_account" type="text" value="<?php echo $user['withdraw_account']; ?>">
                              </div>
                          </div>
                          <div class="col-sm-6">
                              <div class="form-group">
                                  <label class="control-label">联系QQ</label>
                                  <input id="c-qq" data-rule="required" class="form-control" name="qq" type="text" value="<?php echo $user['qq']; ?>" placeholder="填写您的联系QQ，便于客服沟通联系！">
                              </div>
                          </div>
                      </div>
                      <div class="yh">
                        <hr>
                        <div class="row">
                          <div class="col-sm-6">
                              <div class="form-group">
                                  <label class="control-label">开户银行</label>
                                  <input id="c-withdraw_yh" data-rule="" class="form-control" name="withdraw_yh" type="text" value="<?php echo $user['withdraw_yh']; ?>" placeholder="填写您银行卡是什么银行！">
                              </div>
                          </div>
                          <div class="col-sm-6">
                              <div class="form-group">
                                  <label class="control-label">开户行</label>
                                  <input id="c-withdraw_h" data-rule="" class="form-control" name="withdraw_h" type="text" value="<?php echo $user['withdraw_h']; ?>" placeholder="填写您银行卡开户支行名称PS：在APP上查！">
                              </div>
                          </div>
                      </div>
                      <div class="row">
                          <div class="col-sm-6">
                              <div class="form-group">
                                  <label class="control-label">所属省份</label>
                                  <input id="c-withdraw_sf" data-rule="" class="form-control" name="withdraw_sf" type="text" value="<?php echo $user['withdraw_sf']; ?>" placeholder="填写您所属省份！">
                              </div>
                          </div>
                          <div class="col-sm-6">
                              <div class="form-group">
                                  <label class="control-label">所属市</label>
                                  <input id="c-withdraw_s" data-rule="" class="form-control" name="withdraw_s" type="text" value="<?php echo $user['withdraw_s']; ?>" placeholder="填写您所属市！">
                              </div>
                          </div>
                      </div>
                      </div>
                      <div class="mobile_validate"></div>
                  </div>
                  <div class="text-right">
                    <button class="btn btn-info" type="submit">确认</button>
                  </div>
                                                   <div class="col-md-12">

                                                                <div class="alert alert-danger" style="margin-bottom: 0px;">
																
																<a href="#" target="_blank"><font color="#ffffff">温馨提示1：微信结算账号请获取Openid，点击查看微信Openid获取教程（微信姓名必须是微信实名认证的真实姓名）</font></a><br>
																温馨提示2：支付宝收款的姓名必须填写支付宝实名认证的真实姓名
                                                                </div>

                                                            </div>
              </form>
          </div>
          <div id="demo-lft-tab-2" class="tab-pane fade">
              <form id="" class="" role="form" data-toggle="validator" method="POST" action="">
                  <?php echo token(); ?>
                  <div class="">
                      <div class="row">
                          <div class="col-sm-12">
                              <div class="form-group">
                                  <label class="control-label">商户ID</label>
                                  <input class="form-control" value="<?php echo $user['api_id']; ?>" disabled="disabled">
                              </div>
                          </div>
                      </div>
                      <div class="row">
                          <div class="col-sm-12">
                              <div class="form-group">
                                  <label class="control-label">商户密钥</label>
                                  <input class="form-control" value="<?php echo $user['api_key']; ?>" disabled="disabled">
                              </div>
                          </div>
                      </div>
                  </div>
                  <div class="text-right">
                    <button class="btn btn-warning btn-api" type="button">一键更换</button>
                  </div>
                  
              </form>
          </div>
          <div id="demo-lft-tab-3" class="tab-pane fade">
             <form id="changepwd-form" class="" role="form" data-toggle="validator" method="POST"action="<?php echo url('/index/user/changepwd'); ?>">
                  <?php echo token(); ?>
                  <div class="">
                      <div class="row">
                          <div class="col-sm-12">
                              <div class="form-group">
                                  <label class="control-label">旧密码</label>
                                   <input type="password" class="form-control" id="oldpassword" name="oldpassword" value="" data-rule="required" placeholder="<?php echo __('Old password'); ?>">
                              </div>
                          </div>
                      </div>
                      <div class="row">
                          <div class="col-sm-6">
                              <div class="form-group">
                                  <label class="control-label">新密码</label>
                                  <input type="password" class="form-control" id="newpassword" name="newpassword" value="" data-rule="required" placeholder="<?php echo __('New password'); ?>" />
                              </div>
                          </div>
                          <div class="col-sm-6">
                              <div class="form-group">
                                  <label class="control-label">重复密码</label>
                                  <input type="password" class="form-control" id="renewpassword" name="renewpassword" value="" data-rule="required" placeholder="<?php echo __('Renew password'); ?>" />
                              </div>
                          </div>
                      </div>
                  </div>
                  <div class="text-right">
                    <button class="btn btn-info" type="submit">修改密码</button>
                  </div>
                  
              </form>
          </div>

          <div id="demo-lft-tab-4" class="tab-pane fade">
             <form id="changemobile-form" class="form-horizontal" method="post" action="<?php echo url('api/user/changemobile'); ?>">
          <div class="form-group">
                <label class="col-md-2 control-label">旧手机号码：
                </label>
                <div class="col-md-4">
                  <input class="form-control col-md-7 col-xs-12" type="text" value="<?php echo substr($user['mobile'],0,3); ?>****<?php echo substr($user['mobile'],-4); ?>" readonly="readonly">
                </div>
              </div>
              <div class="form-group" style="display: none">
            <label class="control-label col-xs-12 col-sm-2" for="mobile">手机号码:
            </label>
            <div class="col-xs-12 col-sm-4">
              <input class="form-control col-md-7 col-xs-12" name="mobile" id="mobile" type="text" value="<?php echo XEncode($user['id']); ?>" readonly="readonly">
            </div>
          </div>
      <div class="form-group">
        <label class="col-md-2 control-label">旧手机验证码：</label>
        <div class="col-md-4">
          <div class="input-group">
            <input type="text" name="old_captcha" id="old_captcha" class="form-control" placeholder="您账户已绑定的手机号为<?php echo substr($user['mobile'],0,3); ?>****<?php echo substr($user['mobile'],-4); ?>" maxlength="4" data-toggle="tooltip" title="" data-placement="top"  data-rule="required;length(4);integer[+];remote(<?php echo url('api/validate/check_sms_correct'); ?>, captcha:#old_captcha, event=old, mobile:#mobile)">
            <span class="input-group-btn">
            <button class="btn btn-default btn-captcha" type="button" data-url="<?php echo url('api/sms/send'); ?>" data-type="mobile" data-event="old">获取验证码</button>
            </span> 
          <span class="msg-box n-right" for="old_captcha"></span></div>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-2 control-label">新手机号：</label>
        <div class="col-md-4">
          <input type="text" class="form-control" name="new_mobile" id="new_mobile" value="" placeholder="您的新手机号" data-rule="required;mobile;remote(<?php echo url('api/validate/check_mobile_available'); ?>, mobile:#new_mobile, event=changemobile, id=<?php echo $user['id']; ?>)">
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-2 control-label">新手机验证码：</label>
        <div class="col-md-4">
          <div class="input-group">
            <input type="text" name="new_captcha" id="new_captcha" class="form-control" placeholder="您的新手机验证码" maxlength="4" data-toggle="tooltip" title="" data-placement="top" data-rule="required;length(4);integer[+];remote(<?php echo url('api/validate/check_sms_correct'); ?>, captcha:#new_captcha, event=changemobile, mobile:#new_mobile)">
            <span class="input-group-btn">
            <button class="btn btn-default btn-captcha" data-url="<?php echo url('api/sms/send'); ?>" data-type="new_mobile" data-event="changemobile" type="button">获取验证码</button>
            </span> 
            <span class="msg-box n-right" for="new_captcha"></span>
          </div>
        </div>
      </div>
      <div class="form-group">
         <div class="col-md-offset-2 col-md-6">
           <button type="submit" class="btn btn-success" >&nbsp;点击修改&nbsp;</button>
         </div>
      </div>
      
    </form>
          </div>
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