<?php if (!defined('THINK_PATH')) exit(); /*a:4:{s:77:"/www/wwwroot/www.520818.cn/public/../application/admin/view/pay/way/edit.html";i:1581245659;s:69:"/www/wwwroot/www.520818.cn/application/admin/view/layout/default.html";i:1541768278;s:66:"/www/wwwroot/www.520818.cn/application/admin/view/common/meta.html";i:1540985180;s:68:"/www/wwwroot/www.520818.cn/application/admin/view/common/script.html";i:1544523110;}*/ ?>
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
        <label class="control-label col-xs-12 col-sm-2">通道:</label>
        <div class="col-xs-12 col-sm-8">
            <div class="radio">
            <?php if(is_array($typeList) || $typeList instanceof \think\Collection || $typeList instanceof \think\Paginator): if( count($typeList)==0 ) : echo "" ;else: foreach($typeList as $key=>$vo): ?>
            <label for="row[type]-<?php echo $key; ?>"><input id="row[type]-<?php echo $key; ?>" name="row[type]" type="radio" value="<?php echo $key; ?>" <?php if(in_array(($key), is_array($row['type'])?$row['type']:explode(',',$row['type']))): ?>checked<?php endif; ?> /> <?php echo $vo; ?></label> 
            <?php endforeach; endif; else: echo "" ;endif; ?>
            </div>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-xs-12 col-sm-2">类型:</label>
        <div class="col-xs-12 col-sm-8">
            <div class="radio">
            <label for="row[config][type]-auth"><input id="row[config][type]-auth" name="row[config][type]" type="radio" value="auth" <?php if($type == 'auth'): ?>checked="checked"<?php endif; ?>/> 官方通道</label> 
            <?php if(defined('EASY_PAY') && EASY_PAY): ?>
            <label for="row[config][type]-easy"><input id="row[config][type]-easy" name="row[config][type]" type="radio" value="easy" <?php if($type == 'easy'): ?>checked="checked"<?php endif; ?> /> 易支付</label> 
            <?php endif; if(defined('XUNFEI_PAY') && XUNFEI_PAY): ?>
            <label for="row[config][type]-mayi"><input id="row[config][type]-mayi" name="row[config][type]" type="radio" value="mayi" <?php if($type == 'mayi'): ?>checked="checked"<?php endif; ?>/> 讯飞支付</label> 
            <?php endif; if(defined('HZ_PAY') && HZ_PAY): ?>
            <label for="row[config][type]-hz"><input id="row[config][type]-hz" name="row[config][type]" type="radio" value="hz" <?php if($type == 'hz'): ?>checked="checked"<?php endif; ?>/> 互众支付</label> 
            <?php endif; if(defined('YC_PAY') && YC_PAY): ?>
            <label for="row[config][type]-yc"><input id="row[config][type]-yc" name="row[config][type]" type="radio" value="yc" <?php if($type == 'yc'): ?>checked="checked"<?php endif; ?>/> 优畅支付</label> 
            <?php endif; if(defined('QQDO_PAY') && QQDO_PAY): ?>
            <label for="row[config][type]-qqdo"><input id="row[config][type]-qqdo" name="row[config][type]" type="radio" value="qqdo" <?php if($type == 'qqdo'): ?>checked="checked"<?php endif; ?>/> QQD0</label> 
            <?php endif; ?> 
             <label for="row[config][type]-xw"><input id="row[config][type]-xw" name="row[config][type]" type="radio" value="xw" <?php if($type == 'xw'): ?>checked="checked"<?php endif; ?>/> xw</label> 
             <label for="row[config][type]-adapay"><input id="row[config][type]-adapay" name="row[config][type]" type="radio" value="adapay" <?php if($type == 'adapay'): ?>checked="checked"<?php endif; ?>/> adapay</label> 
             <label for="row[config][type]-ppt"><input id="row[config][type]-ppt" name="row[config][type]" type="radio" value="ppt" <?php if($type == 'ppt'): ?>checked="checked"<?php endif; ?>/> ppt</label> 
            </div>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-xs-12 col-sm-2">状态:</label>
        <div class="col-xs-12 col-sm-8">
            <div class="radio">
            <?php if(is_array($statusList) || $statusList instanceof \think\Collection || $statusList instanceof \think\Paginator): if( count($statusList)==0 ) : echo "" ;else: foreach($statusList as $key=>$vo): ?>
            <label for="row[status]-<?php echo $key; ?>"><input id="row[status]-<?php echo $key; ?>" name="row[status]" type="radio" value="<?php echo $key; ?>" <?php if(in_array(($key), is_array($row['status'])?$row['status']:explode(',',$row['status']))): ?>checked<?php endif; ?> /> <?php echo $vo; ?></label> 
            <?php endforeach; endif; else: echo "" ;endif; ?>
            </div>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-xs-12 col-sm-2"><?php echo __('Title'); ?>:</label>
        <div class="col-xs-12 col-sm-8">
            <input id="c-title" data-rule="required" class="form-control" name="row[title]" type="text" value="<?php echo $row['title']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-xs-12 col-sm-2"><?php echo __('Max'); ?>:</label>
        <div class="col-xs-12 col-sm-8">
            <input id="c-max" data-rule="required" class="form-control" name="row[max]" type="text" value="<?php echo $row['max']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-xs-12 col-sm-2"><?php echo __('Min'); ?>:</label>
        <div class="col-xs-12 col-sm-8">
            <input id="c-min" data-rule="required" class="form-control" name="row[min]" type="text" value="<?php echo $row['min']; ?>">
        </div>
    </div>
    <hr>
    <div class="config">
        
    </div>
    <div class="wx_pem" style="display: none">
        <div class="form-group">
            <label class="control-label col-xs-12 col-sm-2"><?php echo __('Cert证书Pem'); ?>:</label>
            <div class="col-xs-12 col-sm-8">
                <div class="input-group">
                    <input id="c-apiclient_cert" data-rule="" class="form-control" size="50" name="row[config][apiclient_cert]" type="text" value="<?php echo isset($way_config['apiclient_cert'])?$way_config['apiclient_cert']:''; ?>">
                    <div class="input-group-addon no-border no-padding">
                        <span><button type="button" id="plupload-apiclient_cert" class="btn btn-danger plupload" data-input-id="c-apiclient_cert" data-mimetype="pem" data-multiple="false" data-preview-id="p-apiclient_cert"><i class="fa fa-upload"></i> <?php echo __('Upload'); ?></button></span>
                    </div>
                    <span class="msg-box n-right" for="c-apiclient_cert"></span>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-xs-12 col-sm-2"><?php echo __('Key证书Pem'); ?>:</label>
            <div class="col-xs-12 col-sm-8">
                <div class="input-group">
                    <input id="c-apiclient_key" data-rule="" class="form-control" size="50" name="row[config][apiclient_key]" type="text" value="<?php echo isset($way_config['apiclient_key'])?$way_config['apiclient_key']:''; ?>">
                    <div class="input-group-addon no-border no-padding">
                        <span><button type="button" id="plupload-apiclient_key" class="btn btn-danger plupload" data-input-id="c-apiclient_key" data-mimetype="pem" data-multiple="false" data-preview-id="p-apiclient_key"><i class="fa fa-upload"></i> <?php echo __('Upload'); ?></button></span>
                    </div>
                    <span class="msg-box n-right" for="c-apiclient_key"></span>
                </div>
            </div>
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