<?php if (!defined('THINK_PATH')) exit(); /*a:4:{s:79:"/www/wwwroot/www.520818.cn/public/../application/admin/view/user/user/edit.html";i:1553492130;s:69:"/www/wwwroot/www.520818.cn/application/admin/view/layout/default.html";i:1541768278;s:66:"/www/wwwroot/www.520818.cn/application/admin/view/common/meta.html";i:1540985180;s:68:"/www/wwwroot/www.520818.cn/application/admin/view/common/script.html";i:1544523110;}*/ ?>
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
        <label for="content" class="control-label col-xs-12 col-sm-2"><?php echo __('QQ钱包'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <?php echo build_radios('row[qqpay]', ['1'=>__('开启'), '0'=>__('关闭')], $row['qqpay']); ?>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-xs-12 col-sm-2"><?php echo __('通道分配'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-qqpay_way" data-rule="" data-order-by="sort" data-multiple="true" data-field="title" data-source="pay/way/index" class="form-control selectpage" name="row[qqpay_way]" type="text" value="<?php echo $row['qqpay_way']; ?>" placeholder="不填则随机所有开启状态通道" data-params='{"custom[type]":"qqpay"}'>
        </div>
    </div>
    <div class="form-group">
        <label for="content" class="control-label col-xs-12 col-sm-2"><?php echo __('支付宝'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <?php echo build_radios('row[alipay]', ['1'=>__('开启'), '0'=>__('关闭')], $row['alipay']); ?>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-xs-12 col-sm-2"><?php echo __('通道分配'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-alipay_way" data-rule="" data-order-by="id" data-multiple="true" data-field="title" data-source="pay/way/index" class="form-control selectpage" name="row[alipay_way]" type="text" value="<?php echo $row['alipay_way']; ?>" placeholder="不填则随机所有开启状态通道" data-params='{"custom[type]":"alipay"}'>
        </div>
    </div>
    <div class="form-group">
        <label for="content" class="control-label col-xs-12 col-sm-2"><?php echo __('微信'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <?php echo build_radios('row[wxpay]', ['1'=>__('开启'), '0'=>__('关闭')], $row['wxpay']); ?>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-xs-12 col-sm-2"><?php echo __('通道分配'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-wxpay_way" data-rule="" data-order-by="id" data-multiple="true" data-field="title" data-source="pay/way/index" class="form-control selectpage" name="row[wxpay_way]" type="text" value="<?php echo $row['wxpay_way']; ?>" placeholder="不填则随机所有开启状态通道" data-params='{"custom[type]":"wxpay"}'>
        </div>
    </div>
    <hr>
    <div class="form-group" style="display: none">
        <label for="c-group_id" class="control-label col-xs-12 col-sm-2"><?php echo __('Group'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <?php echo $groupList; ?>
        </div>
    </div>
    <div class="form-group">
        <label for="c-username" class="control-label col-xs-12 col-sm-2"><?php echo __('Username'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-username" data-rule="required" class="form-control" name="row[username]" type="text" value="<?php echo $row['username']; ?>">
        </div>
    </div>
    <div class="form-group" style="display: none">
        <label for="c-nickname" class="control-label col-xs-12 col-sm-2"><?php echo __('Nickname'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-nickname" class="form-control" name="row[nickname]" type="text" value="<?php echo $row['nickname']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label for="c-password" class="control-label col-xs-12 col-sm-2"><?php echo __('Password'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-password" data-rule="" class="form-control" name="row[password]" type="text" value="" placeholder="<?php echo __('Leave password blank if dont want to change'); ?>" autocomplete="new-password" />
        </div>
    </div>
    <div class="form-group">
        <label for="c-email" class="control-label col-xs-12 col-sm-2"><?php echo __('Email'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-email" data-rule="" class="form-control" name="row[email]" type="text" value="<?php echo $row['email']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label for="c-mobile" class="control-label col-xs-12 col-sm-2"><?php echo __('Mobile'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-mobile" data-rule="" class="form-control" name="row[mobile]" type="text" value="<?php echo $row['mobile']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label for="c-qq" class="control-label col-xs-12 col-sm-2"><?php echo __('QQ'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-qq" data-rule="" class="form-control" name="row[qq]" type="text" value="<?php echo $row['qq']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label for="c-money" class="control-label col-xs-12 col-sm-2">账户余额:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-money" data-rule="" class="form-control" name="row[money]" type="text" value="<?php echo $row['money']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label for="c-freeze_money" class="control-label col-xs-12 col-sm-2">账户冻结余额:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-freeze_money" data-rule="" class="form-control" name="row[freeze_money]" type="text" value="<?php echo $row['freeze_money']; ?>">
        </div>
    </div>
    <hr>
    <div class="form-group">
        <label for="c-api_id" class="control-label col-xs-12 col-sm-2"><?php echo __('Api_id'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-api_id" data-rule="" class="form-control" name="row[api_id]" type="text" value="<?php echo $row['api_id']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label for="c-api_key" class="control-label col-xs-12 col-sm-2"><?php echo __('Api_key'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-api_key" data-rule="" class="form-control" name="row[api_key]" type="text" value="<?php echo $row['api_key']; ?>">
        </div>
    </div>
    <hr>
    <div class="form-group">
        <label for="c-random_b" class="control-label col-xs-12 col-sm-2"><?php echo __('满多少随机'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-random_b" data-rule="" class="form-control" name="row[random_b]" type="number" placeholder="订单满多少随机增加金额,留空不随机增加金额" value="<?php echo $row['random_b']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label for="c-random" class="control-label col-xs-12 col-sm-2"><?php echo __('随机金额'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-random" data-rule="" class="form-control" name="row[random]" type="text" placeholder="格式：1-9,订单随机增加金额,留空不随机增加金额" value="<?php echo $row['random']; ?>">
        </div>
    </div>
    <hr>
    <div class="form-group">
        <label for="content" class="control-label col-xs-12 col-sm-2"><?php echo __('自动下发'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <?php echo build_radios('row[auto_transfer]', ['1'=>__('开启'), '0'=>__('关闭')], $row['auto_transfer']); ?>
        </div>
    </div>
    <div class="form-group">
        <label for="c-auto_transfer_money" class="control-label col-xs-12 col-sm-2"><?php echo __('余额满多少启用'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-auto_transfer_money" data-rule="" class="form-control" name="row[auto_transfer_money]" type="text" placeholder="例如：10" value="<?php echo $row['auto_transfer_money']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label for="c-auto_transfer_percent" class="control-label col-xs-12 col-sm-2"><?php echo __('手续费设置'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-auto_transfer_percent" data-rule="" class="form-control" name="row[auto_transfer_percent]" type="text" placeholder="固定金额 例如：1" value="<?php echo $row['auto_transfer_percent']; ?>">
        </div>
    </div>
    <hr>
    <div class="form-group">
        <label for="c-withdraw_name" class="control-label col-xs-12 col-sm-2">收款名字:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-withdraw_name" data-rule="" class="form-control" name="row[withdraw_name]" type="text" value="<?php echo $row['withdraw_name']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label for="c-withdraw_type" class="control-label col-xs-12 col-sm-2">收款方式:</label>
        <div class="col-xs-12 col-sm-4">
            <select id="c-withdraw_type" class="form-control" name="row[withdraw_type]">
                <option value="QQ钱包" <?php if($row['withdraw_type'] == 'QQ钱包'): ?> selected="selected" <?php endif; ?>>QQ钱包</option>
                <option value="微信" <?php if($row['withdraw_type'] == '微信'): ?> selected="selected" <?php endif; ?>>微信</option>
                <option value="支付宝" <?php if($row['withdraw_type'] == '支付宝'): ?> selected="selected" <?php endif; ?>>支付宝</option>
                <option value="银行卡" <?php if($row['withdraw_type'] == '银行卡'): ?> selected="selected" <?php endif; ?>>银行卡</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label for="c-withdraw_account" class="control-label col-xs-12 col-sm-2">收款账号:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-withdraw_account" data-rule="" class="form-control" name="row[withdraw_account]" type="text" value="<?php echo $row['withdraw_account']; ?>">
        </div>
    </div>
    <div class="yh">
    <div class="form-group">
        <label for="c-withdraw_yh" class="control-label col-xs-12 col-sm-2">开户银行:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-withdraw_yh" data-rule="" class="form-control" name="row[withdraw_yh]" type="text" value="<?php echo $row['withdraw_yh']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label for="c-withdraw_h" class="control-label col-xs-12 col-sm-2">开户行:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-withdraw_h" data-rule="" class="form-control" name="row[withdraw_h]" type="text" value="<?php echo $row['withdraw_h']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label for="c-withdraw_sf" class="control-label col-xs-12 col-sm-2">所属省份:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-withdraw_sf" data-rule="" class="form-control" name="row[withdraw_sf]" type="text" value="<?php echo $row['withdraw_sf']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label for="c-withdraw_s" class="control-label col-xs-12 col-sm-2">所属市:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-withdraw_s" data-rule="" class="form-control" name="row[withdraw_s]" type="text" value="<?php echo $row['withdraw_s']; ?>">
        </div>
    </div>
    </div>

    <hr>
    <div class="form-group">
        <label for="c-qqpay_rate" class="control-label col-xs-12 col-sm-2">QQ费率:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-qqpay_rate" data-rule="" class="form-control" name="row[qqpay_rate]" type="text" value="<?php echo $row['qqpay_rate']; ?>" placeholder="不设置为默认费率">
        </div>
    </div>
    <div class="form-group">
        <label for="c-alipay_rate" class="control-label col-xs-12 col-sm-2">支付宝费率:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-alipay_rate" data-rule="" class="form-control" name="row[alipay_rate]" type="text" value="<?php echo $row['alipay_rate']; ?>" placeholder="不设置为默认费率">
        </div>
    </div>
    <div class="form-group">
        <label for="c-wxpay_rate" class="control-label col-xs-12 col-sm-2">微信费率:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-wxpay_rate" data-rule="" class="form-control" name="row[wxpay_rate]" type="text" value="<?php echo $row['wxpay_rate']; ?>" placeholder="不设置为默认费率">
        </div>
    </div>
    <hr>
    <div class="form-group" style="display: none">
        <label for="c-avatar" class="control-label col-xs-12 col-sm-2"><?php echo __('Avatar'); ?>:</label>
        <div class="col-xs-12 col-sm-8">
            <div class="input-group">
                <input id="c-avatar" data-rule="" class="form-control" size="50" name="row[avatar]" type="text" value="<?php echo $row['avatar']; ?>">
                <div class="input-group-addon no-border no-padding">
                    <span><button type="button" id="plupload-avatar" class="btn btn-danger plupload" data-input-id="c-avatar" data-mimetype="image/gif,image/jpeg,image/png,image/jpg,image/bmp" data-multiple="false" data-preview-id="p-avatar"><i class="fa fa-upload"></i> <?php echo __('Upload'); ?></button></span>
                    <span><button type="button" id="fachoose-avatar" class="btn btn-primary fachoose" data-input-id="c-avatar" data-mimetype="image/*" data-multiple="false"><i class="fa fa-list"></i> <?php echo __('Choose'); ?></button></span>
                </div>
                <span class="msg-box n-right" for="c-avatar"></span>
            </div>
            <ul class="row list-inline plupload-preview" id="p-avatar"></ul>
        </div>
    </div>
    <div class="form-group" style="display: none" >
        <label for="c-level" class="control-label col-xs-12 col-sm-2"><?php echo __('Level'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-level" data-rule="" class="form-control" name="row[level]" type="number" value="<?php echo $row['level']; ?>">
        </div>
    </div>
    <div class="form-group" style="display: none">
        <label for="c-gender" class="control-label col-xs-12 col-sm-2"><?php echo __('Gender'); ?>:</label>
        <div class="col-xs-12 col-sm-8">
            <?php echo build_radios('row[gender]', ['1'=>__('Male'), '0'=>__('Female')], $row['gender']); ?>
        </div>
    </div>
    <div class="form-group" style="display: none">
        <label for="c-birthday" class="control-label col-xs-12 col-sm-2"><?php echo __('Birthday'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-birthday" data-rule="" class="form-control datetimepicker" data-date-format="YYYY-MM-DD" data-use-current="true" name="row[birthday]" type="text" value="<?php echo $row['birthday']; ?>">
        </div>
    </div>
    <div class="form-group" style="display: none">
        <label for="c-bio" class="control-label col-xs-12 col-sm-2"><?php echo __('Bio'); ?>:</label>
        <div class="col-xs-12 col-sm-8">
            <input id="c-bio" data-rule="" class="form-control" name="row[bio]" type="text" value="<?php echo $row['bio']; ?>">
        </div>
    </div>
    <div class="form-group" style="display: none">
        <label for="c-score" class="control-label col-xs-12 col-sm-2"><?php echo __('Score'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-score" data-rule="" class="form-control" name="row[score]" type="number" value="<?php echo $row['score']; ?>">
        </div>
    </div>
    <div class="form-group" style="display: none">
        <label for="c-successions" class="control-label col-xs-12 col-sm-2"><?php echo __('Successions'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-successions" data-rule="" class="form-control" name="row[successions]" type="number" value="<?php echo $row['successions']; ?>">
        </div>
    </div>
    <div class="form-group" style="display: none">
        <label for="c-maxsuccessions" class="control-label col-xs-12 col-sm-2"><?php echo __('Maxsuccessions'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-maxsuccessions" data-rule="" class="form-control" name="row[maxsuccessions]" type="number" value="<?php echo $row['maxsuccessions']; ?>">
        </div>
    </div>
    <div class="form-group" style="display: none">
        <label for="c-prevtime" class="control-label col-xs-12 col-sm-2"><?php echo __('Prevtime'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-prevtime" data-rule="" class="form-control datetimepicker" data-date-format="YYYY-MM-DD HH:mm:ss" data-use-current="true" name="row[prevtime]" type="text" value="<?php echo datetime($row['prevtime']); ?>">
        </div>
    </div>
    <div class="form-group" style="display: none">
        <label for="c-logintime" class="control-label col-xs-12 col-sm-2"><?php echo __('Logintime'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-logintime" data-rule="" class="form-control datetimepicker" data-date-format="YYYY-MM-DD HH:mm:ss" data-use-current="true" name="row[logintime]" type="text" value="<?php echo datetime($row['logintime']); ?>">
        </div>
    </div>
    <div class="form-group" style="display: none">
        <label for="c-loginip" class="control-label col-xs-12 col-sm-2"><?php echo __('Loginip'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-loginip" data-rule="" class="form-control" name="row[loginip]" type="text" value="<?php echo $row['loginip']; ?>">
        </div>
    </div>
    <div class="form-group" style="display: none">
        <label for="c-loginfailure" class="control-label col-xs-12 col-sm-2"><?php echo __('Loginfailure'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-loginfailure" data-rule="" class="form-control" name="row[loginfailure]" type="number" value="<?php echo $row['loginfailure']; ?>">
        </div>
    </div>
    <div class="form-group" style="display: none">
        <label for="c-joinip" class="control-label col-xs-12 col-sm-2"><?php echo __('Joinip'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-joinip" data-rule="" class="form-control" name="row[joinip]" type="text" value="<?php echo $row['joinip']; ?>">
        </div>
    </div>
    <div class="form-group" style="display: none">
        <label for="c-jointime" class="control-label col-xs-12 col-sm-2"><?php echo __('Jointime'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-jointime" data-rule="" class="form-control datetimepicker" data-date-format="YYYY-MM-DD HH:mm:ss" data-use-current="true" name="row[jointime]" type="text" value="<?php echo datetime($row['jointime']); ?>">
        </div>
    </div>
    <div class="form-group">
        <label for="content" class="control-label col-xs-12 col-sm-2"><?php echo __('Status'); ?>:</label>
        <div class="col-xs-12 col-sm-8">
            <?php echo build_radios('row[status]', ['normal'=>__('Normal'), 'hidden'=>__('关闭')], $row['status']); ?>
        </div>
    </div>
    <div class="form-group">
        <label for="c-status_content" class="control-label col-xs-12 col-sm-2"><?php echo __('禁止登陆显示内容'); ?>:</label>
        <div class="col-xs-12 col-sm-4">
            <input id="c-status_content" data-rule="" class="form-control" name="row[status_content]" type="text" value="<?php echo $row['status_content']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label for="content" class="control-label col-xs-12 col-sm-2"><?php echo __('提现'); ?>:</label>
        <div class="col-xs-12 col-sm-8">
            <?php echo build_radios('row[withdraw]', ['1'=>__('开启'), '0'=>__('关闭')], $row['withdraw']); ?>
        </div>
    </div>
    <div class="form-group">
        <label for="content" class="control-label col-xs-12 col-sm-2"><?php echo __('监控订单'); ?>:</label>
        <div class="col-xs-12 col-sm-8">
            <?php echo build_radios('row[cron_order]', ['1'=>__('开启'), '0'=>__('关闭')], $row['cron_order']); ?>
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