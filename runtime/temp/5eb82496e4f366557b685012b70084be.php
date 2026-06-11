<?php if (!defined('THINK_PATH')) exit(); /*a:1:{s:75:"/www/wwwroot/www.520818.cn/public/../application/api/view/pay/wxapppay.html";i:1553688764;}*/ ?>
<html lang="zh-cn">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>微信支付</title>
  <link href="/assets/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body>
    <br>
<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6 center-block" style="float: none;">
<div class="panel panel-primary">
    <div class="panel-heading" style="text-align: center;"><h3 class="panel-title">
        <img src="/assets/pay/wx/wechat.ico">微信支付手机版
    </div>
        <div class="list-group" style="text-align: center;">
            <div class="list-group-item list-group-item-info">长按保存到相册使用扫码扫码完成支付</div>
            <div class="list-group-item">
            <div class="qr-image" id="qrcode"></div>
            <br>
            <font style="font-size:18px">应付金额：<?php echo $money; ?>元</font>
            <br>
            <font color="red">(订单遇到问题请联系购买网站客服获取帮助)</font>
            </div>
            <div class="list-group-item list-group-item-info">或复制以下链接到微信打开：</div>
            <div class="list-group-item">
            <a href="<?php echo $url; ?>" style="font-size: 20px;"><?php echo $url; ?></a><hr style="margin-top: 5px;margin-bottom: 8px;"><button id="copy-btn" data-clipboard-text="<?php echo $url; ?>" class="btn btn-info btn-sm">点击一键复制</button>
            </div>
            <div class="list-group-item"><small>提示：你可以将以上链接发到自己微信的聊天框（在微信顶部搜索框可以搜到自己的微信），即可点击进入支付</small></div>
            <div class="list-group-item"><a href="weixin://" class="btn btn-primary">打开微信</a>&nbsp;<a href="#" onclick="checkresult()" class="btn btn-success">检测支付状态</a></div>
        </div>
</div>
</div>
<script src="/assets/pay/qq/js/qrcode.min.js"></script>
<script src="/assets/pay/qq/js/qcloud_util.js"></script>
<script src="/assets/layer/layer.js"></script>
<script src="//lib.baomitu.com/clipboard.js/1.7.1/clipboard.min.js"></script>
<script>
    var clipboard = new Clipboard('#copy-btn');
    clipboard.on('success', function(e) {
        layer.msg('复制成功，请到微信里面粘贴');
    });
    clipboard.on('error', function(e) {
        layer.msg('复制失败，请长按链接后手动复制');
    });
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
</body>
</html>