<?php if (!defined('THINK_PATH')) exit(); /*a:4:{s:78:"/www/wwwroot/www.520818.cn/public/../application/admin/view/user/user/add.html";i:1553271960;s:69:"/www/wwwroot/www.520818.cn/application/admin/view/layout/default.html";i:1541768278;s:66:"/www/wwwroot/www.520818.cn/application/admin/view/common/meta.html";i:1540985180;s:68:"/www/wwwroot/www.520818.cn/application/admin/view/common/script.html";i:1544523110;}*/ ?>
<!DOCTYPE html>
<html lang="<?php echo $config['language']; ?>">
    <head>
        <meta charset="utf-8">
<title><?php echo (isset($title) && ($title !== '')?$title:''); ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<meta name="renderer" content="webkit">

<link rel="shortcut icon" href="/assets/img/favicon.ico" />
<!-- Loading Bootstrap -->
<link href="/assets/css/backend<?php echo \think\Config::get('app_debug')?'':'.min'; ?>.css?v=<?php echo \think\Config::get('site.version'); ?>" rel="stylesheet">

<!-- HTML5 shim, for IE6-8 support of HTML5 elements. All other JS at the end of file. -->
<!--[if lt IE 9]>
  <script src="/assets/js/html5shiv.js"></script>
  <script src="/assets/js/respond.min.js"></script>
<![endif]-->
<script type="text/javascript">
    var require = {
        config:  <?php echo json_encode($config); ?>
    };
</script>
    </head>

    <body class="inside-header inside-aside <?php echo defined('IS_DIALOG') && IS_DIALOG ? 'is-dialog' : ''; ?>">
        <div id="main" role="main">
            <div class="tab-content tab-addtabs">
                <div id="content">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                            <section class="content-header hide">
                                <h1>
                                    <?php echo __('Dashboard'); ?>
                                    <small><?php echo __('Control panel'); ?></small>
                                </h1>
                            </section>
                            <?php if(!IS_DIALOG && !$config['fastadmin']['multiplenav']): ?>
                            <!-- RIBBON -->
                            <div id="ribbon">
                                <ol class="breadcrumb pull-left">
                                    <li><a href="dashboard" class="addtabsit"><i class="fa fa-dashboard"></i> <?php echo __('Dashboard'); ?></a></li>
                                </ol>
                                <ol class="breadcrumb pull-right">
                                    <?php foreach($breadcrumb as $vo): ?>
                                    <li><a href="javascript:;" data-url="<?php echo $vo['url']; ?>"><?php echo $vo['title']; ?></a></li>
                                    <?php endforeach; ?>
                                </ol>
                            </div>
                            <!-- END RIBBON -->
                            <?php endif; ?>
                            <div class="content">
                                <form id="edit-form" class="form-horizontal" role="form" data-toggle="validator" method="POST" action="">

    <div class="form-group">
        <label for="c-username" class="control-label col-xs-12 col-sm-2"><?php echo __('Username'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-username" data-rule="required" class="form-control" name="row[username]" type="text">
        </div>
    </div>
    <div class="form-group" style="display: none">
        <label for="c-nickname" class="control-label col-xs-12 col-sm-2"><?php echo __('Nickname'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-nickname" class="form-control" name="row[nickname]" type="text">
        </div>
    </div>
    <div class="form-group">
        <label for="c-password" class="control-label col-xs-12 col-sm-2"><?php echo __('Password'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-password" data-rule="" class="form-control" name="row[password]" type="text" value="" placeholder="" autocomplete="new-password" />
        </div>
    </div>
    <div class="form-group">
        <label for="c-email" class="control-label col-xs-12 col-sm-2"><?php echo __('Email'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-email" data-rule="" class="form-control" name="row[email]" type="text" >
        </div>
    </div>
    <div class="form-group">
        <label for="c-mobile" class="control-label col-xs-12 col-sm-2"><?php echo __('Mobile'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-mobile" data-rule="" class="form-control" name="row[mobile]" type="text">
        </div>
    </div>
    <div class="form-group">
        <label for="c-qq" class="control-label col-xs-12 col-sm-2"><?php echo __('QQ'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-qq" data-rule="" class="form-control" name="row[qq]" type="text">
        </div>
    </div>
    <div class="form-group">
        <label for="c-money" class="control-label col-xs-12 col-sm-2">账户余额:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-money" data-rule="" class="form-control" name="row[money]" type="text">
        </div>
    </div>
    <hr>
    <div class="form-group">
        <label for="c-withdraw_name" class="control-label col-xs-12 col-sm-2">收款名字:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-withdraw_name" data-rule="" class="form-control" name="row[withdraw_name]" type="text">
        </div>
    </div>
    <div class="form-group">
        <label for="c-withdraw_type" class="control-label col-xs-12 col-sm-2">收款方式:</label>
        <div class="col-xs-12 col-sm-4">
            <select id="c-withdraw_type" class="form-control" name="row[withdraw_type]">
                <option value="QQ钱包">QQ钱包</option>
                <option value="微信">微信</option>
                <option value="支付宝">支付宝</option>
                <option value="银行卡">银行卡</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label for="c-withdraw_account" class="control-label col-xs-12 col-sm-2">收款账号:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-withdraw_account" data-rule="" class="form-control" name="row[withdraw_account]" type="text">
        </div>
    </div>
    <div class="yh">
    <div class="form-group">
        <label for="c-withdraw_yh" class="control-label col-xs-12 col-sm-2">开户银行:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-withdraw_yh" data-rule="" class="form-control" name="row[withdraw_yh]" type="text">
        </div>
    </div>
    <div class="form-group">
        <label for="c-withdraw_h" class="control-label col-xs-12 col-sm-2">开户行:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-withdraw_h" data-rule="" class="form-control" name="row[withdraw_h]" type="text">
        </div>
    </div>
    <div class="form-group">
        <label for="c-withdraw_sf" class="control-label col-xs-12 col-sm-2">所属省份:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-withdraw_sf" data-rule="" class="form-control" name="row[withdraw_sf]" type="text">
        </div>
    </div>
    <div class="form-group">
        <label for="c-withdraw_s" class="control-label col-xs-12 col-sm-2">所属市:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-withdraw_s" data-rule="" class="form-control" name="row[withdraw_s]" type="text">
        </div>
    </div>
    </div>
    <hr>
    <div class="form-group">
        <label for="c-qqpay_rate" class="control-label col-xs-12 col-sm-2">QQ费率:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-qqpay_rate" data-rule="" class="form-control" name="row[qqpay_rate]" type="text" placeholder="不设置为默认费率">
        </div>
    </div>
    <div class="form-group">
        <label for="c-alipay_rate" class="control-label col-xs-12 col-sm-2">支付宝费率:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-alipay_rate" data-rule="" class="form-control" name="row[alipay_rate]" type="text" placeholder="不设置为默认费率">
        </div>
    </div>
    <div class="form-group">
        <label for="c-wxpay_rate" class="control-label col-xs-12 col-sm-2">微信费率:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-wxpay_rate" data-rule="" class="form-control" name="row[wxpay_rate]" type="text" placeholder="不设置为默认费率">
        </div>
    </div>
    <hr>
    <div class="form-group">
        <label for="content" class="control-label col-xs-12 col-sm-2"><?php echo __('Status'); ?>:</label>
        <div class="col-xs-12 col-sm-8">
            <?php echo build_radios('row[status]', ['normal'=>__('Normal'), 'hidden'=>__('关闭')]); ?>
        </div>
    </div>
    <div class="form-group">
        <label for="content" class="control-label col-xs-12 col-sm-2"><?php echo __('提现'); ?>:</label>
        <div class="col-xs-12 col-sm-8">
            <?php echo build_radios('row[withdraw]', ['1'=>__('开启'), '0'=>__('关闭')]); ?>
        </div>
    </div>
    <hr>
    <div class="form-group">
        <label for="content" class="control-label col-xs-12 col-sm-2"><?php echo __('QQ钱包'); ?>:</label>
        <div class="col-xs-12 col-sm-8">
            <?php echo build_radios('row[qqpay]', ['1'=>__('开启'), '0'=>__('关闭')], 1); ?>
        </div>
    </div>
    <div class="form-group">
        <label for="content" class="control-label col-xs-12 col-sm-2"><?php echo __('支付宝'); ?>:</label>
        <div class="col-xs-12 col-sm-8">
            <?php echo build_radios('row[alipay]', ['1'=>__('开启'), '0'=>__('关闭')], 1); ?>
        </div>
    </div>
    <div class="form-group">
        <label for="content" class="control-label col-xs-12 col-sm-2"><?php echo __('微信'); ?>:</label>
        <div class="col-xs-12 col-sm-8">
            <?php echo build_radios('row[wxpay]', ['1'=>__('开启'), '0'=>__('关闭')], 1); ?>
        </div>
    </div>
    <div class="form-group layer-footer">
        <label class="control-label col-xs-12 col-sm-2"></label>
        <div class="col-xs-12 col-sm-8">
            <button type="submit" class="btn btn-success btn-embossed disabled"><?php echo __('OK'); ?></button>
            <button type="reset" class="btn btn-default btn-embossed"><?php echo __('Reset'); ?></button>
        </div>
    </div>
</form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="/assets/js/require<?php echo \think\Config::get('app_debug')?'':'.min'; ?>.js" data-main="/assets/js/require-backend<?php echo \think\Config::get('app_debug')?'':'.min'; ?>.js?v=<?php echo $site['version']; ?>"></script>
    </body>
</html>