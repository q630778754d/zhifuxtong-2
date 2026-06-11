<?php if (!defined('THINK_PATH')) exit(); /*a:4:{s:80:"/www/wwwroot/www.520818.cn/public/../application/admin/view/pay/order/trash.html";i:1553483774;s:69:"/www/wwwroot/www.520818.cn/application/admin/view/layout/default.html";i:1541768278;s:66:"/www/wwwroot/www.520818.cn/application/admin/view/common/meta.html";i:1540985180;s:68:"/www/wwwroot/www.520818.cn/application/admin/view/common/script.html";i:1544523110;}*/ ?>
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
                                <form id="trash-form" class="form-horizontal" role="form" data-toggle="validator" method="POST" action="">
    <div class="form-group">
        <label class="control-label col-xs-12 col-sm-2"></label>
        <div class="col-xs-12 col-sm-8">
                <div class="alert alert-warning">请慎重！</div>
            </div>
    </div>
    <div class="form-group">
        <label class="control-label col-xs-12 col-sm-2">选择时间:</label>
        <div class="col-xs-12 col-sm-8">
                <div class="input-group" style="margin-bottom: 0px;"><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
        <input type="date" class="form-control input-inline " data-rule="required" name="startDate" value="<?php echo empty(input('startDate')) ? date('Y-m-d',strtotime('-3 Month',time())) : input('startDate'); ?>"  id="datepicker" >
            <span class="input-group-addon">至</span>
        <input type="date" class="form-control input-inline " data-rule="required" name="endDate" id="datepicker2" value="<?php echo empty(input('endDate')) ? date('Y-m-d',strtotime('-3 Days',time())) : input('endDate'); ?>">
                </div>
            </div>
    </div>

    <div class="form-group">
        <label class="control-label col-xs-12 col-sm-2">选择状态:</label>
        <div class="col-xs-12 col-sm-8">
            <select class="form-control" name="status" data-rule="">
                <option value="">全部</option>
                <option value="0">未支付</option>
                <option value="1">已支付</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label class="control-label col-xs-12 col-sm-2">选择类型:</label>
        <div class="col-xs-12 col-sm-8">
            <select class="form-control" name="freeze" data-rule="">
                <option value=""> 全部</option>
                <option value="1">冻结</option>
                <option value="0">未冻结</option>
            </select>
        </div>
    </div>
    <div class="form-group layer-footer">
        <label class="control-label col-xs-12 col-sm-2"></label>
        <div class="col-xs-12 col-sm-8">
            <button type="submit" class="btn btn-danger btn-embossed disabled"><?php echo __('确认删除'); ?></button>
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