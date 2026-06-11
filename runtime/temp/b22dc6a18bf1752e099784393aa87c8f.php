<?php if (!defined('THINK_PATH')) exit(); /*a:4:{s:83:"/www/wwwroot/www.520818.cn/public/../application/admin/view/withdraw_auto/edit.html";i:1552261890;s:69:"/www/wwwroot/www.520818.cn/application/admin/view/layout/default.html";i:1541768278;s:66:"/www/wwwroot/www.520818.cn/application/admin/view/common/meta.html";i:1540985180;s:68:"/www/wwwroot/www.520818.cn/application/admin/view/common/script.html";i:1544523110;}*/ ?>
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

    <div class="alert alert-success"><?php echo $count; ?> 条结算操作  <?php echo $money; ?>元</div>
    <div class="btn-group">
        <?php if(isset($row['id'])): ?>
        <a href="<?php echo $row['id']; ?>?dialog=1" class="btn btn-success"><i class="fa fa-list">&nbsp;全部</i></a>
        <a href="<?php echo $row['id']; ?>?dialog=1&type=微信" class="btn btn-info">微信自动转账</a>
        <a href="<?php echo $row['id']; ?>?dialog=1&type=支付宝" class="btn btn-warning">支付宝自动转账</a>
        <a href="<?php echo $row['id']; ?>?dialog=1&type=QQ钱包" style="background-color: #631313b8;" class="btn btn-warning">QQ钱包自动转账</a>
        <a href="<?php echo url('export'); ?>/ids/<?php echo $row['id']; ?>?dialog=1" class="btn btn-primary">导出列表数据</a>
        <?php else: ?>
        <a href="<?php echo $action; ?>?dialog=1" class="btn btn-success"><i class="fa fa-list">&nbsp;全部</i></a>
        <a href="<?php echo $action; ?>?dialog=1&type=微信" class="btn btn-info">微信自动转账</a>
        <a href="<?php echo $action; ?>?dialog=1&type=支付宝" class="btn btn-warning">支付宝自动转账</a>
        <a href="<?php echo $action; ?>?dialog=1&type=QQ钱包" style="background-color: #631313b8;" class="btn btn-warning">QQ钱包自动转账</a>
        <?php endif; ?>
    </div>
    <hr>
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th width="10"><input type="checkbox" id="checkbox" value="" /></th>
                    <th>ApiId</th>
                    <th>金额</th>
                    <th>实际</th>
                    <th>手续费</th>
                    <th>状态</th>
                    <th>姓名</th>
                    <th>账号</th>
                    <th>方式</th>
                    <th>提现时间</th>
                    <?php if(input('get.type')): ?><th>自动转账</th><?php endif; ?>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php if(is_array($list) || $list instanceof \think\Collection || $list instanceof \think\Paginator): $i = 0; $__LIST__ = $list;if( count($__LIST__)==0 ) : echo "<tr class='no-records-found'><td colspan='14'>没有找到匹配的记录</td></tr>" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($i % 2 );++$i;?>
                <tr>
                    <th width="10" style="vertical-align:middle;"><input type="checkbox" id="<?php echo $vo['id']; ?>" value="" name="data" /></th>
                    <td width="10"><?php echo $vo['api_id']; ?></td>
                    <td><?php echo $vo['money']; ?></td>
                    <td><?php echo $vo['realmoney']; ?></td>
                    <td><?php echo $vo['percent']; ?></td>
                    <td class="status status<?php echo $vo['id']; ?>"><?php if($vo['status'] == 1): ?><font color="green"><i class="fa fa-check"></i></font><?php elseif($vo['status'] == 0): ?><font color="blue"><i class="fa fa-refresh"></i></font><?php else: ?><font color="red"><i class="fa fa-remove"></i></font><?php endif; ?></td>
                    <td><?php echo $vo['withdraw_name']; ?></td>
                    <td><?php echo $vo['withdraw_account']; ?></td>
                    <td><?php echo $vo['withdraw_type']; ?></td>
                    <td><?php echo date('m-d H:i',$vo['createtime']); ?></td>
                    <?php if(input('get.type')): ?><th class="transfer transfer<?php echo $vo['id']; ?>"><?php if($vo['transfer_status'] == 1): ?><font color="green">成功</font><?php elseif($vo['transfer_status'] == 0): ?><font color="blue">未转</font><?php else: ?><font color="red">失败：<?php echo $vo['transfer_result']; ?></font><?php endif; ?></th><?php endif; ?>
                    <td>
                        <a href="javascript:;" title="已完成" data-status="1" data-id="<?php echo $vo['id']; ?>" class="btn btn-success btn-xs btn-exec"><i class="fa fa-check"></i></a>
                        <a href="javascript:;" title="待处理" data-status="0" data-id="<?php echo $vo['id']; ?>" class="btn btn-warning btn-xs btn-exec"><i class="fa fa-refresh"></i></a>
                        <a href="javascript:;" title="失败" data-status="2" data-id="<?php echo $vo['id']; ?>" class="btn btn-primary btn-xs btn-exec"><i class="fa fa-remove"></i></a>
                </tr>
                <?php endforeach; endif; else: echo "<tr class='no-records-found'><td colspan='14'>没有找到匹配的记录</td></tr>" ;endif; ?>
            </tbody>
        </table>
    </div>

    <div class="form-group layer-footer">
        <label class="control-label col-xs-12 col-sm-2"></label>
        <div class="col-xs-12 col-sm-8">
            <button type="submit" title="将所有待处理状态变更为已完成。并且将当前结算列表的状态改为已完成，对自动转账操作不影响" class="btn btn-success btn-embossed disabled"><?php echo __('确定更新数据状态'); ?></button>
            <?php if(input('get.type')): ?><button type="button" class="btn btn-primary btn-transfer"><?php echo __('对选中项转账'); ?></button><?php endif; ?>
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