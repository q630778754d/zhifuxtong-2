<?php if (!defined('THINK_PATH')) exit(); /*a:3:{s:76:"/www/wwwroot/pay.azfazf.com/public/../application/index/view/user/login.html";i:1553094496;s:67:"/www/wwwroot/pay.azfazf.com/application/index/view/common/meta.html";i:1549271018;s:69:"/www/wwwroot/pay.azfazf.com/application/index/view/common/script.html";i:1544617378;}*/ ?>
<!DOCTYPE html>
<html class="no-js">
<head>
    <meta charset="utf-8">
    <title>会员中心 - 登陆</title>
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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/assets/login/login/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/login/login/css/icons.css">
    <link rel="stylesheet" href="/assets/login/login/css/main.css">
    <link rel="stylesheet" href="/assets/login/login/css/responsive.css">

    <link rel="stylesheet" href="/assets/login/css/bootstrap.min.css">
      <link rel="stylesheet" href="/assets/login/css/icofont.min.css">
      <link rel="stylesheet" href="/assets/login/css/animate.min.css">
      <link rel="stylesheet" href="/assets/login/css/style.css">
    <style type="text/css">
      .container a {
          color: white!important;
        }
        .container p{
          color: white!important;
        }
        .msg-box {
            display: none!important;
        }
    </style>
    <script src="/assets/js/require<?php echo \think\Config::get('app_debug')?'':'.min'; ?>.js" data-main="/assets/js/require-frontend<?php echo \think\Config::get('app_debug')?'':'.min'; ?>.js?v=<?php echo $site['version']; ?>"></script>
</head>
<body>
<div class="account-user-sec" style="background-image: url(<?php echo $site['beijing']; ?>);overflow-x: hidden;overflow-y: hidden;">
     <div class="account-sec">
          <div class="account-top-bar"  style="color:white">
               <div class="container">
                     <div class="logo">
                       <a href="javascript:void(0)" title="" ><i class="fa fa-bullseye" style="color: white"></i> <?php echo $site['name']; ?></a>
                   </div>
                   <ul class="account-header-link">
                    <li><a title="" href="/index/user/register"><b>注册</b></a></li>
                    <li><a class="btn-forgot" href="javascript:;"><b>忘记密码？</b></a></li>
                   </ul>
               </div>
          </div>
          <div class="acount-sec">
               <div class="container">
                    <div class="row">
                         <div class="col-md-3">
                         </div>
                         <div class="col-md-6">
                              <div class="contact-sec" style="padding: 0 0 0 0;">
                                 <div class="">
                                    <div class="login-bg text-center">
                                      <div class="login-head p-60px-lr lg-p-30px-lr">
                                        <div class="login-head-text">
                                          <div class="login-title"><span class="title">商户登陆</span><span class="validity">/ login</span></div>
                                        </div>
                                        <span class="wave"></span>
                                        <span class="wave"></span>
                                        <span class="wave"></span>
                                    </div>
                                    <div class="login-block  p-60px-lr lg-p-30px-lr">
                                      <form name="form" id="login-form" method="POST" action="">
                                        <?php echo token(); ?>
                                        <input type="hidden" name="keeplogin" id="keeplogin" value="1" />
                                        <div class="login_form">
                                          <input type="text" id="account" placeholder="<?php echo __('Email/Mobile/Username'); ?>" name="account" autocomplete="off" value="" data-rule="required;">
                                          <input type="password" id="pd-form-password" placeholder="<?php echo __('Password'); ?>" name="password" autocomplete="off" value="" data-rule="required;">
                                          <button class="btn btn-default animated-btn btn-filled" type="button" onclick="window.location.href='/index/index/qqlogin';" style="background: linear-gradient(to right bottom, #17da87 40%, #2fed6e 70%);">QQ登入</button>
                                          <button class="btn btn-default animated-btn btn-filled" type="submit">账密登陆</button>
                                          <p>还没有账号？<a href="register">快速注册</a></p>
                                        </div>
                                      </form>
                                    </div>
                                  </div>
                                </div>
                                <div class="right_box phone_box"><img src="/assets/login/picture/tel.png" alt="电话" height="20" style="vertical-align: middle"><?php echo $site['phone']; ?></div>
                                <div class="right_box qq_box"><img src="/assets/login/picture/qq.png" alt="QQ" height="20" style="vertical-align: middle"><?php echo $site['qqhm']; ?></div>
                              </div>
                         </div>
                    </div>
               </div>
          </div>
          <footer style="margin-top: 10px;padding-left: 0px;">
              <div class="container">
                  <p>2017-2019 © <?php echo $site['name']; ?> Ltd.  Made with <i class="fa fa-heart"></i></p>
              </div>
          </footer>
     </div>
</div>
</body>
</html>
<script type="text/html" id="resetpwdtpl">
    <form id="resetpwd-form" class="form-horizontal form-layer" method="POST" action="<?php echo url('api/user/resetpwd'); ?>">
        <div class="form-body">
            <input type="hidden" name="action" value="resetpwd" />
            <div class="form-group">
                <label for="" class="control-label col-xs-12 col-sm-3"><?php echo __('Type'); ?>:</label>
                <div class="col-xs-12 col-sm-8">
                    <div class="radio">
                        <label for="type-email"><input id="type-email" checked="checked" name="type" data-send-url="<?php echo url('api/ems/send'); ?>" data-check-url="<?php echo url('api/validate/check_ems_correct'); ?>" type="radio" value="email"> <?php echo __('Reset password by email'); ?></label>
                        <label for="type-mobile"><input id="type-mobile" name="type" type="radio" data-send-url="<?php echo url('api/sms/send'); ?>" data-check-url="<?php echo url('api/validate/check_sms_correct'); ?>" value="mobile"> <?php echo __('Reset password by mobile'); ?></label>
                    </div>        
                </div>
            </div>
            <div class="form-group" data-type="email">
                <label for="email" class="control-label col-xs-12 col-sm-3"><?php echo __('Email'); ?>:</label>
                <div class="col-xs-12 col-sm-8">
                    <input type="text" class="form-control" id="email" name="email" value="" data-rule="required(#type-email:checked);email;remote(<?php echo url('api/validate/check_email_exist'); ?>, event=resetpwd, id=<?php echo $user['id']; ?>)" placeholder="">
                    <span class="msg-box"></span>
                </div>
            </div>
            <div class="form-group hide" data-type="mobile">
                <label for="mobile" class="control-label col-xs-12 col-sm-3"><?php echo __('Mobile'); ?>:</label>
                <div class="col-xs-12 col-sm-8">
                    <input type="text" class="form-control" id="mobile" name="mobile" value="" data-rule="required(#type-mobile:checked);mobile;remote(<?php echo url('api/validate/check_mobile_exist'); ?>, event=resetpwd, id=<?php echo $user['id']; ?>)" placeholder="">
                    <span class="msg-box"></span>
                </div>
            </div>
            <div class="form-group">
                <label for="captcha" class="control-label col-xs-12 col-sm-3"><?php echo __('Captcha'); ?>:</label>
                <div class="col-xs-12 col-sm-8">
                    <div class="input-group" style="width: 50%;">
                        <input type="text" name="captcha" class="form-control" data-rule="required;length(4);integer[+];remote(<?php echo url('api/validate/check_ems_correct'); ?>, event=resetpwd, email:#email)" />
                        <span class="input-group-btn" style="padding:0;border:none;">
                            <a href="javascript:;" class="btn btn-info btn-captcha" data-url="<?php echo url('api/ems/send'); ?>" data-type="email" data-event="resetpwd"><?php echo __('Send verification code'); ?></a>
                        </span>
                    </div>
                    <span class="msg-box"></span>
                </div>
            </div>
            <div class="form-group">
                <label for="newpassword" class="control-label col-xs-12 col-sm-3"><?php echo __('New password'); ?>:</label>
                <div class="col-xs-12 col-sm-8">
                    <input type="password" class="form-control" id="newpassword" name="newpassword" value="" data-rule="required;password" placeholder="">
                    <span class="msg-box"></span>
                </div>
            </div>
        </div>
        <div class="form-group form-footer">
            <label class="control-label col-xs-12 col-sm-3"></label>
            <div class="col-xs-12 col-sm-8">
                <button type="submit" class="btn btn-md btn-info"><?php echo __('Ok'); ?></button>
            </div>
        </div>
    </form>
</script>