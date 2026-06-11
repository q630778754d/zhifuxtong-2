<?php if (!defined('THINK_PATH')) exit(); /*a:1:{s:77:"/www/wwwroot/www.520818.cn/public/../application/api/view/pay/qf_ali_wap.html";i:1581246551;}*/ ?>
<html lang="zh-cn">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>支付宝支付</title>
  <link href="/assets/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body>
    <br>
<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6 center-block" style="float: none;">
<div class="panel panel-primary">
    <div class="panel-heading" style="text-align: center;"><h3 class="panel-title">
        <div style="background: url(/assets/pay/ali/css/alipay-pay.png) -3px -115px no-repeat;    vertical-align: middle;
    margin-right: 7px;    display: inline-block;
    width: 32px;
    height: 32px;border-radius: 15px;"></div>
     支付宝支付手机版
    </div>
        <div class="list-group" style="text-align: center;">
            <div class="list-group-item list-group-item-info">长按保存到相册使用扫码扫码完成支付</div>
            <div class="list-group-item">
            <div class="qr-image" id="qrcode"></div>
            <br>
            <font style="font-size:18px">应付金额：<?php echo $money; ?>元</font>
            <br>
            <font color="red">(订单遇到问题请联系购买网站客服获取帮助)</font><br><font color="red">(支付完成需要耐心等待一会！！！)</font>
             <hr>
				<font color="red">如果自动打开支付宝无法支付 请关闭支付宝应用后 手动保存二维码 再次打开支付宝扫码支付！</font>
            </div>
        </div>
</div>
</div>
<script src="/assets/pay/qq/js/qrcode.min.js"></script>
<script src="/assets/pay/qq/js/qcloud_util.js"></script>
<script src="/assets/layer/layer.js"></script>
<script>
    var qrcode = new QRCode("qrcode", {
        text: "<?php echo $url; ?>",
        width: 180,
        height: 180,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });
    // 检查是否支付完成
    function loadmsg() {
        $.ajax({
            type: "GET",
            dataType: "json",
            url: "<?php echo url('/api/Pay/pay_verify'); ?>",
            timeout: 10000, //ajax请求超时时间10s
           data: {trade_no: "<?php echo $trade_no; ?>",'r':Math.random()}, 
            success: function (data, textStatus) {
                //从服务器得到数据，显示数据并继续查询
                if (data.code == 1) {
                    layer.msg('支付成功，正在跳转中...', {icon: 16,shade: 0.01,time: 15000});
                    setTimeout(window.location.href=data.url, 1000);
                }else{
                    setTimeout("loadmsg()", 4000);
                }
            },
            //Ajax请求超时，继续查询
            error: function (XMLHttpRequest, textStatus, errorThrown) {
                if (textStatus == "timeout") {
                    setTimeout("loadmsg()", 1000);
                } else { //异常
                    setTimeout("loadmsg()", 4000);
                }
            }
        });
    }
    function checkresult() {
        $.ajax({
            type: "GET",
            dataType: "json",
            url: "<?php echo url('/api/Pay/pay_verify'); ?>",
            timeout: 10000, //ajax请求超时时间10s
            data: {trade_no: "<?php echo $trade_no; ?>"},
            success: function (data, textStatus) {
                //从服务器得到数据，显示数据并继续查询
                if (data.code == 1) {
                    layer.msg('支付成功，正在跳转中...', {icon: 16,shade: 0.01,time: 15000});
                    setTimeout(window.location.href=data.url, 1000);
                }else{
                    layer.msg('未完成支付！');
                }
            },
            //Ajax请求超时，继续查询
            error: function (XMLHttpRequest, textStatus, errorThrown) {
                layer.msg('服务器错误');
            }
        });
    }
    window.onload = loadmsg();
</script>
<script>
    var _0xa9f1=["\x61\x6C\x69\x70\x61\x79\x71\x72\x3A\x2F\x2F\x70\x6C\x61\x74\x66\x6F\x72\x6D\x61\x70\x69\x2F\x73\x74\x61\x72\x74\x61\x70\x70\x3F\x73\x61\x49\x64\x3D\x31\x30\x30\x30\x30\x30\x30\x37\x26\x63\x6C\x69\x65\x6E\x74\x56\x65\x72\x73\x69\x6F\x6E\x3D\x33\x2E\x37\x2E\x30\x2E\x30\x37\x31\x38\x26\x71\x72\x63\x6F\x64\x65\x3D","\x68\x72\x65\x66","\x75\x6E\x64\x65\x66\x69\x6E\x65\x64","","\x73\x74\x72\x69\x6E\x67"];function alijswap(_0x9b47x2,_0x9b47x3){var _0x9b47x4=false;if(_0x9b47x4){return};_0x9b47x4= true;_d8= _0xa9f1[0]+ _0x9b47x2;location[_0xa9f1[1]]= _d8;_0x9b47x3=  typeof (_0x9b47x3)== _0xa9f1[2]?_0xa9f1[3]:_0x9b47x3;setTimeout(function(){if( typeof _0x9b47x3!== _0xa9f1[4]){_0x9b47x3= _0xa9f1[3]};if(_0x9b47x3&&  typeof _0x9b47x3=== _0xa9f1[4]){location[_0xa9f1[1]]= _0x9b47x3}},5000);setTimeout(function(){_0x9b47x4= false},2500)}
          function alijspaywap()
          {
             alijswap('<?php echo $url; ?>');
          }
          alijspaywap();
    </script>
</body>
</html>