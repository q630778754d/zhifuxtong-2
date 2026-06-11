<?php if (!defined('THINK_PATH')) exit(); /*a:3:{s:78:"/www/wwwroot/www.520818.cn/public/../application/index/view/user/register.html";i:1581076253;s:66:"/www/wwwroot/www.520818.cn/application/index/view/common/meta.html";i:1549271018;s:68:"/www/wwwroot/www.520818.cn/application/index/view/common/script.html";i:1544617378;}*/ ?>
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
    <link rel="stylesheet" href="/assets/user/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/user/css/icons.css">
    <link rel="stylesheet" href="/assets/user/css/main.css">
    <link rel="stylesheet" href="/assets/user/css/responsive.css">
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
<div class="account-user-sec" style="background-image: url(<?php echo $site['beijing']; ?>);">
     <div class="account-sec">
          <div class="account-top-bar"  style="color:white">
               <div class="container">
                     <div class="logo">
                       <a href="javascript:void(0)" title="" ><i class="fa fa-bullseye" style="color: white"></i> <?php echo $site['name']; ?></a>
                   </div>
                   <ul class="account-header-link">
                    <li><a href="/index/user/login"><b>登陆</b></a></li>
                    <li><a href="/index.html"><b>首页</b></a></li>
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
                                          <div class="login-title"><span class="title">商户注册</span><span class="validity">/ register</span></div>
                                        </div>
                                        <span class="wave"></span>
                                        <span class="wave"></span>
                                        <span class="wave"></span>
                                    </div>
                                    <div class="login-block  p-60px-lr lg-p-30px-lr">
                                      <form name="form" id="register-form" method="POST" action="">
                                        <?php echo token(); ?>
                                        <input type="hidden" name="keeplogin" id="keeplogin" value="1" />
                                        <div class="login_form">
                                                   <input type="text" name="email" autocomplete="off" id="email" data-rule="required;email" placeholder="<?php echo __('Email'); ?>">
                                                  <input type="text" id="username" autocomplete="off" name="username" data-rule="required;username" placeholder="用户名 <?php echo __('Username must be 3 to 30 characters'); ?>">
                                                  <input type="password" id="password" autocomplete="off" name="password" data-rule="required;password" placeholder="密码 <?php echo __('Password must be 6 to 30 characters'); ?>">
                                                  <input type="text" id="mobile" autocomplete="off" name="mobile" data-rule="required;mobile" placeholder="<?php echo __('Mobile'); ?>">
                                                  <div class="row">
                                                      <div class="col-md-7 col-xs-7 col-sm-7" style="padding-right: 0px;<?php if(request()->isMobile()): ?>width: 49%<?php endif; ?>">
                                                          <input type="text" name="mobile_captcha" id="mobile_captcha" placeholder="<?php echo __('手机验证码'); ?>" data-rule="required;length(4);integer[+];remote(<?php echo url('api/validate/check_sms_correct'); ?>, event=register, mobile:#mobile, captcha:#mobile_captcha)" style="">
                                                      </div>
                                                      <div class="col-md-5 col-xs-5 col-sm-5" style="padding-left: 0px;<?php if(request()->isMobile()): ?>width: 49%<?php endif; ?>">
                                                          <a href="" class="btn btn-info btn-block btn-captcha" data-url="<?php echo url('api/sms/send'); ?>" data-type="mobile" data-event="register" style="border-radius: 0px;height: 48px;line-height: 1.3333333;    font-size: 18px;padding: 10px 16px;">发送验证码</a>
                                                      </div>
                                                  </div>
                                                  <div class="row">
                                                      <div class="col-md-7 col-xs-7 col-sm-7" style="padding-right: 0px;<?php if(request()->isMobile()): ?>width: 49%<?php endif; ?>">
                                                          <input type="text" name="captcha" placeholder="<?php echo __('Captcha'); ?>" data-rule="required;length(4)" style="border-radius: 0;" autocomplete="off" />
                                                      </div>
                                                      <div class="col-md-5 col-xs-5 col-sm-5" style="padding-left: 0px;<?php if(request()->isMobile()): ?>width: 49%<?php endif; ?>">
                                                          <img src="/api/common/captcha" style="height: 48px; width: 100%" onclick="this.src = '/api/common/captcha?r=' + Math.random();"/>
                                                      </div>
                                                  </div>
                                                  <select id="withdraw_type" autocomplete="off" name="withdraw_type" data-rule="required;" style="border: 1px solid #e6eaea; float: left; font-size: 13px; letter-spacing: 0.5px; margin-bottom: 10px; padding: 13px 30px; width: 100%;">
                                                    <?php if($site['qqwithdraw'] == '1'): ?>
                                                    <option value="QQ钱包">QQ钱包结算</option>
                                                    <?php endif; if($site['wxwithdraw'] == '1'): ?>
                                                    <option value="微信">微信结算</option>
                                                    <?php endif; if($site['aliwithdraw'] == '1'): ?>
                                                    <option value="支付宝">支付宝结算</option>
                                                    <?php endif; ?>
                                                  </select>
                                                  <input type="text" id="withdraw_account" autocomplete="off" name="withdraw_account" data-rule="required;" placeholder="结算账号">
                                                  <input type="text" id="withdraw_name" autocomplete="off" name="withdraw_name" data-rule="required;" placeholder="<?php echo __('真实姓名'); ?>">
                                              <?php if(is_numeric($price)): ?>
                                                  <div class="alert alert-success" style="margin-bottom: 0px;">注册费用：<?php echo $price; ?>元 - 支付方式：
                                                      <select data-rule="required;" name="type" style="<?php if(!request()->isMobile()): ?>width: 10%;<?php endif; ?>color: black;" > 
                                                          <option value="alipay">支付宝</option>
                                                          <option value="wxpay">微信</option>
                                                          <option value="qqpay">QQ钱包</option>
                                                      </select>
                                                  </div>
                                              <?php endif; ?>
                                          <br>
                                          <div class="form-group">
                                            <label class="" for="content">
                                                <input type="checkbox" name="content" id="content" value="1" onclick="layer.alert('<?php echo $site['register_content']; ?>')" style="width:unset">用户协议</label>
                                        </div>
                                          <button class="btn btn-default animated-btn btn-filled" type="submit">注 册</button>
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