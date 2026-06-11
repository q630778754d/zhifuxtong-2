<?php if (!defined('THINK_PATH')) exit(); /*a:2:{s:83:"/www/wwwroot/pay.azfazf.com/public/../application/index/view/index/test_pay_pc.html";i:1581320446;s:69:"/www/wwwroot/pay.azfazf.com/application/index/view/common/script.html";i:1544617378;}*/ ?>
<!DOCTYPE html>
<html><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=0" name="viewport">
<title><?php echo $site['name']; ?> | 在线测试 </title>
<link href="/assets/test/pc/css/reset.css" rel="stylesheet" type="text/css">
<script src="/assets/test/pc/js/jquery-1.11.3.min.js"></script>
<link href="/assets/test/pc/css/main12.css" rel="stylesheet" type="text/css">
<script type="text/javascript">
    var require = {
        config:  <?php echo json_encode($config); ?>
    };
</script>
<script src="/assets/js/require<?php echo \think\Config::get('app_debug')?'':'.min'; ?>.js" data-main="/assets/js/require-frontend<?php echo \think\Config::get('app_debug')?'':'.min'; ?>.js?v=<?php echo $site['version']; ?>"></script>
</head>
<body style="background-color:#f9f9f9">
<div class="pay_sure12" style="<?php if(input('msg')): ?> display: block; <?php endif; ?>">
  <div class="pay_sure12-main">
      <h2>支付确认</h2>
       <h3 class="h3-01" style="font-size: 20px;"><?php echo input('msg'); ?></h3>
        <div class="pay_sure12-btngroup">
          <a class="immediate_button immediate_payComplate" href="<?php echo url('/index/index/test'); ?>" style="width: 100%;">点击关闭</a>
        </div>
  </div>
</div>
<!--导航-->
<div class="w100 navBD12">
    <div class="w1080 nav12">
        <div class="nav12-left">
            <a href="<?php echo url('/index'); ?>"><img src="<?php echo $site['logo']; ?>" style="height: 50px;"></a>
        </div>
    </div>
</div>
<!--订单金额-->
<div class="w1080 order-amount12">
<form name="payFrom" id="payFrom" action="./epayapi.php" method=post style="display: none;">
  <input name="WIDout_trade_no" value="20181011020914632"/>
  <input name="WIDsubject" value="爱支付测试商品"  />
  <input name="WIDtotal_fee" value="1"  /> 
  <input name="type" id="type" value="alipay" />
</form>  
    <ul class="order-amount12-left">
        <li>
            <span>商品名称：</span>
            <span>老婆大人</span>
        </li>
        <li>
            <span>商户订单号：</span>
            <span>20181011020914632</span>
        </li>
    </ul>
    <div class="order-amount12-right">
        <span>订单金额：</span>
        <strong><?php echo $site['test_pay_money']; ?></strong>
        <span>元</span>
    </div>  
</div>
<!--支付方式-->
<div class="w1080 PayMethod12">
    <div class="row">
        <h2>支付方式</h2>
        <ul class="types">
          <li class="pay_li active" value="alipay">
             <i class="i1"></i>
                    <span>支付宝</span>
          </li>
   
          <li class="pay_li" value="wxpay">
            <i class="i2"></i>
                    <span>微信支付</span>
          </li>
          <li class="pay_li" value="qqpay">
            <i class="i3"></i>
                    <span>QQ钱包</span>
          </li>

        </ul>
    </div>
</div>
<!--立即支付-->
<div class="w1080 immediate-pay12">
  <div class="immediate-pay12-right">
      <span>需支付：<strong><?php echo $site['test_pay_money']; ?></strong>元</span>
        <a class="immediate_pay">立即支付</a>
    </div>
</div>
<div class="mt_agree">
  <div class="mt_agree_main">
    <h2>提示信息</h2>
    <p id="errorContent" style="text-align:center;line-height:36px;"></p>
    <a class="close_btn">确定</a>
  </div>
</div>
<script type="text/javascript">
  $(".pay_li").click();
</script>

