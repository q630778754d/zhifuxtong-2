<?php if (!defined('THINK_PATH')) exit(); /*a:4:{s:83:"/www/wwwroot/www.520818.cn/public/../application/admin/view/dashboard/transfer.html";i:1548428618;s:69:"/www/wwwroot/www.520818.cn/application/admin/view/layout/default.html";i:1541768278;s:66:"/www/wwwroot/www.520818.cn/application/admin/view/common/meta.html";i:1540985180;s:68:"/www/wwwroot/www.520818.cn/application/admin/view/common/script.html";i:1544523110;}*/ ?>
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
                                <div class="row">
    <div class="col-md-5">
      <div class="box box-success">
        <div class="box-header with-border">
          <h3 class="box-title" style="font-size: 15px;">微信/支付宝 企业付款</h3>
        </div>
        <div class="box-body">
          <form id="transfer-form" class="form-horizontal" role="form" data-toggle="validator" method="POST" action="">
            <div class="form-group">
                <label for="content" class="control-label col-xs-12 col-sm-2">转账类型:</label>
                <div class="col-xs-12 col-sm-8">
                    <div class="radio">
                      <label for="row[type]-wx">
                        <input id="row[type]-wx" checked="checked" name="row[type]" type="radio" value="wx"> 微信
                      </label> 
                      <label for="row[type]-ali">
                        <input id="row[type]-ali" name="row[type]" type="radio" value="ali"> 支付宝
                      </label>
                      <label for="row[type]-qq">
                        <input id="row[type]-qq" name="row[type]" type="radio" value="qq"> QQ
                      </label>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-xs-12 col-sm-2" id="account">OpenID:</label>
                <div class="col-xs-12 col-sm-8">
                    <input id="c-account" data-rule="required" class="form-control" name="row[account]" type="text">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-xs-12 col-sm-2" id="realname">真实姓名:</label>
                <div class="col-xs-12 col-sm-8">
                    <input id="c-realname" class="form-control" name="row[realname]" type="text">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-xs-12 col-sm-2">转账金额:</label>
                <div class="col-xs-12 col-sm-8">
                    <input id="c-money" data-rule="required" class="form-control" name="row[money]" type="number">
                </div>
            </div>
            <div class="form-group" style="display: none;">
                <label class="control-label col-xs-12 col-sm-2"></label>
                <div class="col-xs-12 col-sm-8" id="content_tip">
                </div>
            </div>
            <div class="form-group layer-footer">
                <label class="control-label col-xs-12 col-sm-3"></label>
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
                    </div>
                </div>
            </div>
        </div>
        <script src="/assets/js/require<?php echo \think\Config::get('app_debug')?'':'.min'; ?>.js" data-main="/assets/js/require-backend<?php echo \think\Config::get('app_debug')?'':'.min'; ?>.js?v=<?php echo $site['version']; ?>"></script>
    </body>
</html>