<?php

namespace app\index\controller;

use app\common\controller\Frontend;
use think\Config;
use think\Cache;
use think\Cookie;
use think\Hook;
use think\Session;
use think\Validate;
use app\common\library\Sms;

/**
 * 会员中心
 */
class User extends Frontend
{

    protected $noNeedLogin = ['login', 'register','pay_verify','qqlogin','mndl','register_v','agent_v'];
    protected $noNeedRight = ['*'];
    protected $layout = 'default';

    public function _initialize()
    {
        parent::_initialize();
        $auth = $this->auth;

        if (!Config::get('fastadmin.usercenter')) {
            $this->error(__('User center already closed'));
        }

        $ucenter = get_addon_info('ucenter');
        if ($ucenter && $ucenter['state']) {
            include ADDON_PATH . 'ucenter' . DS . 'uc.php';
        }

        //监听注册登录注销的事件
        Hook::add('user_login_successed', function ($user) use ($auth) {
            $expire = input('post.keeplogin') ? 30 * 86400 : 0;
            Cookie::set('uid', $user->id, $expire);
            Cookie::set('token', $auth->getToken(), $expire);
        });
        Hook::add('user_register_successed', function ($user) use ($auth) {
            Cookie::set('uid', $user->id);
            Cookie::set('token', $auth->getToken());
        });
        Hook::add('user_delete_successed', function ($user) use ($auth) {
            Cookie::delete('uid');
            Cookie::delete('token');
        });
        Hook::add('user_logout_successed', function ($user) use ($auth) {
            Cookie::delete('uid');
            Cookie::delete('token');
        });

        $info = '会员中心';
        $this->assign('info',$info);
      
      	$this->assignconfig('login_alert',config('site.login_alert'));

        $orderCount = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id])->count();
        $orderMoney = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id,'status'=>1])->sum('money');
        $this->assign([
            'orderCount'=>$orderCount,
            'orderMoney'=>round($orderMoney,2),
        ]);

$str = <<<str
<html lang="zh-cn">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>请完成操作</title>
<link href="/assets/css/bootstrap.min.css" rel="stylesheet"/>
<style type="text/css">
.qr-text {padding: 30px;margin: 5px 0;background-color: #FDFDCA;border-radius: 3px;border: 1px solid #EEEEEE;word-wrap: break-word;word-break: break-all;}
</style>
</head>
<body>
<br>
<div class="col-xs-12 col-sm-10 col-md-8 col-lg-6 center-block" style="float: none;">
<div class="panel panel-default">
<div class="panel-heading" style="text-align: center;"><h3 class="panel-title">
完善你的用户信息
</div>
<div class="list-group" style="text-align: center;">
<div class="list-group-item list-group-item-info">谨慎填写手机号用户名等 保存后不可更改</div>
<div class="list-group-item">
<form class="form-horizontal" method="POST" action="/index/user/ch">
<div class="item form-group">
<label class="control-label col-md-3 col-sm-3 col-xs-12" for="mobile">手机号码<span class="required">*</span>
</label>
<div class="col-md-6 col-sm-6 col-xs-12">
<input class="form-control col-md-7 col-xs-12" name="mobile" id="mobile" type="text" >
</div>
</div>
<div class="item form-group">
<label class="control-label col-md-3 col-sm-3 col-xs-12" for="email">你的邮箱<span class="required">*</span>
</label>
<div class="col-md-6 col-sm-6 col-xs-12">
<input class="form-control col-md-7 col-xs-12" name="email" id="email" type="text" >
</div>
</div>
<div class="item form-group">
<label class="control-label col-md-3 col-sm-3 col-xs-12" for="username">用户名<span class="required">*</span>
</label>
<div class="col-md-6 col-sm-6 col-xs-12">
<input class="form-control col-md-7 col-xs-12" name="username" id="username" type="text" >
</div>
</div>
<div class="item form-group">
<label class="control-label col-md-3 col-sm-3 col-xs-12" for="password">密码<span class="required">*</span>
</label>
<div class="col-md-6 col-sm-6 col-xs-12">
<input class="form-control col-md-7 col-xs-12" name="password" id="password" type="text" >
</div>
</div>
<div class="item form-group">
<label class="control-label col-md-3 col-sm-3 col-xs-12" for="qq">QQ号码<span class="required">*</span>
</label>
<div class="col-md-6 col-sm-6 col-xs-12">
<input class="form-control col-md-7 col-xs-12" name="qq" id="qq" type="text" >
</div>
</div>
<div class="form-group">
<div class="col-md-6 col-md-offset-3">
<button type="submit" class="btn btn-success">保存资料</button>
</div>
</div>
</form>
</div>
</div>
</div>
</div>
</body>
</html>
str;
        //彩虹迁移过来的数据
        $user = $this->auth->getUser();
        if ($user) {
            if ($user['api_id'].'' == $user['username'].'' && md5(md5($user['api_key']).'chchch') == $user['password']) {
                if ($this->request->action() !== 'ch') {
                    exit($str);
                }
            }
        }
        //
    }

    public function _mndl(){
        if (!$this->request->get('uid')) exit();
        $res = $this->CommonUserModel->where(['id'=>$this->request->get('uid')])->find();
        if (!$res) exit();
        $key = md5(md5($res['id']).md5($res['salt']).THE_TIME);
        if ($this->request->get('key') !== $key) exit();
        $this->auth->logout();
        $this->auth->direct($this->request->get('uid'));
        $this->redirect('/index/user/index');
    }
    
    /**
     * 数据完善
     */
    public function ch()
    {
        if (!$this->request->isPost()) exit();
        $user = $this->auth->getUser();
        if ($user['api_id'].'' !== $user['username'].'' || md5(md5($user['api_key']).'chchch') !== $user['password']) exit();
        $mobile = $this->request->post('mobile');
        $email = $this->request->post('email');
        $username = $this->request->post('username');
        $password = $this->request->post('password');
        $qq = $this->request->post('qq');
        $rule = [
            'username'  => 'require|length:3,30',
            'password'  => 'require|length:6,30',
            'email'     => 'require|email',
            'mobile'    => 'regex:/^1\d{10}$/',
            'qq'    => 'require',
        ];
        $msg = [
            'qq.require' => '请填写QQ号码',
            'username.require' => '请填写用户名',
            'username.length'  => '用户名长度3-30',
            'password.require' => '请填写密码',
            'password.length'  => '密码长度6-30',
            'email'            => '邮箱格式不正确',
            'mobile'           => '手机格式不正确',
        ];
        $data = [
            'username'  => $username,
            'password'  => $password,
            'email'     => $email,
            'mobile'    => $mobile,
            'qq'    => $qq,
        ];
        $userres = $this->CommonUserModel->where(['username'=>$username])->find();
        if ($userres) $this->error('用户名已存在');
        $userres = $this->CommonUserModel->where(['mobile'=>$mobile])->find();
        if ($userres) $this->error('手机号已存在');
        $userres = $this->CommonUserModel->where(['email'=>$email])->find();
        if ($userres) $this->error('邮箱已存在');
        $validate = new Validate($rule, $msg);
        $result = $validate->check($data);
        if (!$result) {
            $this->error(__($validate->getError()));
        }else{
            $user->username = $username;
            $user->password = md5(md5($password).'chchch');
            $user->email = $email;
            $user->mobile = $mobile;
            $user->qq = $qq;
            $user->salt = 'chchch';
            $user->save();
            $this->success();
        }
    }

    public function mark(){
        $user = $this->auth->getUser();
        if ($user['pid'] !== 0) $this->error('不能填写了哦 ');
        if ($user['agent'] == 1) $this->error('不能填写了哦 ');
        $res = $this->CommonUserModel->where(['agent'=>1,'agent_mark'=>$this->request->param('mark')])->find();
        if (!$res) $this->error('邀请码不存在！');
        if ($res['pid'] == $this->auth->id) $this->error('邀请码无效！');
        if ($res['id'] == $this->auth->id) $this->error('邀请码无效！');
        $this->CommonUserModel->where(['id'=>$this->auth->id])->update(['pid'=>$res['id']]);
        $this->success('填写成功！');
    }

    public function agentrate(){
        $qqpay = $this->request->param('qqpay');
        $wxpay = $this->request->param('wxpay');
        $alipay = $this->request->param('alipay');
        if (!is_numeric($qqpay) || !is_numeric($wxpay) || !is_numeric($alipay)) $this->error('格式错误');
        $user = $this->auth->getUser();
        if ($user['agent'] !== 1) $this->error('NO！');
        $qqrate = is_numeric($user['qqpay_rate']) ? round(100-$user['qqpay_rate'],2) : round(100-config('site.agent_qqpay_rate'),2);
        $wxrate = is_numeric($user['wxpay_rate']) ? round(100-$user['wxpay_rate'],2) : round(100-config('site.agent_wxpay_rate'),2);
        $alirate = is_numeric($user['alipay_rate']) ? round(100-$user['alipay_rate'],2) : round(100-config('site.agent_alipay_rate'),2);
        if ($qqpay < $qqrate || $wxpay < $wxrate || $alipay < $alirate) {
            $this->error('不能小于成本费率！');
        }
        if ($qqpay.'' > '99' || $wxpay.'' > '99' || $alipay.'' > '99') {
            $this->error('不许这样设置');
        }
        $list = $this->CommonUserModel->where(['pid'=>$this->auth->id])->select();
        foreach ($list as $k => $v) {
            $this->CommonUserModel->where(['id'=>$v['id']])->update([
                'qqpay_rate'=>round(100-$qqpay,2),
                'wxpay_rate'=>round(100-$wxpay,2),
                'alipay_rate'=>round(100-$alipay,2),
            ]);
        }
        $this->success();
    }
	private function turl($url='')
    {
        if(preg_match("/^(http:\/\/|https:\/\/).*$/",$url)){
            if (substr($url, 0,7)=='http://') $h = true;
            if (substr($url, 0,8)=='https://') $h = true;
        }
        if (!isset($h)) $url = 'http://'.$url;
        $url = trim($url);
        $url = trim($url,'/');
        return $url.'/';
    }
    public function agent(){
        $user = $this->auth->getUser();
        if ($this->request->isPost()) {
            if ($user['agent'] == 1) $this->error('现在已是代理了！');
            if ($user['pid'] !== 0) $this->error('不能开通代理！');
            $price = round(config('site.agent_price'),2);
            if ($price.'' <= '0') $this->error('暂时不可开通！');
            $obj = new \pay\Easy();
            $url = $this->turl(config('site.pay_url'));
            $trade_no = date("YmdHis").mt_rand(100,999);
            $PayData = [
                'id' => config('site.pay_id'),
                'key' => config('site.pay_key'),
                'apiurl' => $url,
                'money' => $price,
                'name' => '升级为商户代理',
                'type' => input('type'),
                'notify_url' => request()->domain().'/index/User/agent_v',
                'return_url' => request()->domain().'/index/User/agent_v',
                'trade_no' => $trade_no,
            ];
            $config = json_encode(['uid'=>$this->auth->id]);
            db('reg_log')->insert([
                'config'=>$config,
                'status'=>0,
                'trade_no'=>$trade_no,
                'createtime'=>time(),
            ]);
            return json(['code'=>1,'msg'=>'跳转中...','data'=>$obj->submit($PayData)]);
        }
        $qqrate = is_numeric($user['qqpay_rate']) ? round(100-$user['qqpay_rate'],2) : round(100-config('site.agent_qqpay_rate'),2);
        $wxrate = is_numeric($user['wxpay_rate']) ? round(100-$user['wxpay_rate'],2) : round(100-config('site.agent_wxpay_rate'),2);
        $alirate = is_numeric($user['alipay_rate']) ? round(100-$user['alipay_rate'],2) : round(100-config('site.agent_alipay_rate'),2);
        $my = $this->CommonUserModel->where(['pid'=>$this->auth->id])->find();
        $myarr = [];
        $qq = '';
        $wx = '';
        $ali = '';
        if ($my) {
            $myarr['qq'] = is_numeric($my['qqpay_rate']) ? round(100-$my['qqpay_rate'],2) : round(100-config('site.default_qqpay_rate'),2);
            $myarr['wx'] = is_numeric($my['wxpay_rate']) ? round(100-$my['wxpay_rate'],2) : round(100-config('site.default_wxpay_rate'),2);
            $myarr['ali'] = is_numeric($my['alipay_rate']) ? round(100-$my['alipay_rate'],2) : round(100-config('site.default_alipay_rate'),2);
            $qq = $myarr['qq'] - $qqrate;
            $wx = $myarr['wx'] - $wxrate;
            $ali = $myarr['ali'] - $alirate;
            $this->assignconfig([
                'qq'=>$myarr['qq'],
                'wx'=>$myarr['wx'],
                'ali'=>$myarr['ali'],
            ]);
        }
        $money = db('agent_money')->where(['uid'=>$this->auth->id])->sum('money');
        $moneyToday = db('agent_money')->where(['uid'=>$this->auth->id])->whereTime('createtime','today')->sum('money');
        $moneyY = db('agent_money')->where(['uid'=>$this->auth->id])->whereTime('createtime','yesterday')->sum('money');
        $pcount = db('user')->where(['pid'=>$this->auth->id])->count();
        $time = date('Y-m-d',time());
        $plist = db('user')->where(['pid'=>$this->auth->id])->select();
        $pmoney = 0;
        $pmoneyToday = 0;
        foreach ($plist as $k => $v) {
            $pmoney = $pmoney+$this->CommonPayOrderModel->where(['uid'=>$v['id'],'status'=>1])->sum('money');
            $pmoneyToday = $pmoneyToday+$this->CommonPayOrderModel->where(['uid'=>$v['id'],'status'=>1])->whereTime('createtime','today')->sum('money');
        }
        if ($pmoneyToday == 0 || $moneyToday == 0) {
            $b = 0;
        }else{
            $b = round($moneyToday/$pmoneyToday*100,2);
        }
        foreach ($plist as $k => &$v) {
            $v['moneyToday'] = 'QQ:'.$this->CommonPayOrderModel->where(['uid'=>$v['id'],'type'=>'qqpay','status'=>1])->whereTime('createtime','today')->sum('money').' 微信:'.$this->CommonPayOrderModel->where(['uid'=>$v['id'],'type'=>'wxpay','status'=>1])->whereTime('createtime','today')->sum('money').' 支付宝:'.$this->CommonPayOrderModel->where(['uid'=>$v['id'],'type'=>'alipay','status'=>1])->whereTime('createtime','today')->sum('money');
            $v['countToday'] = $this->CommonPayOrderModel->where(['uid'=>$v['id'],'status'=>1])->whereTime('createtime','today')->count();
            $v['count'] = $this->CommonPayOrderModel->where(['uid'=>$v['id'],'status'=>1])->count();
            $v['money'] = 'QQ:'.$this->CommonPayOrderModel->where(['uid'=>$v['id'],'type'=>'qqpay','status'=>1])->sum('money').' 微信:'.$this->CommonPayOrderModel->where(['uid'=>$v['id'],'type'=>'wxpay','status'=>1])->sum('money').' 支付宝:'.$this->CommonPayOrderModel->where(['uid'=>$v['id'],'type'=>'alipay','status'=>1])->sum('money');
            $v['mobile'] = substr($v['mobile'],0,3).'****'.substr($v['mobile'],-4);
        }

        $this->assign([
            'qqrate'=>$qqrate,
            'wxrate'=>$wxrate,
            'alirate'=>$alirate,
            'my'=>$my,
            'myarr'=>$myarr,
            'money'=>$money,
            'moneyToday'=>$moneyToday,
            'moneyY'=>$moneyY,
            'pcount'=>$pcount,
            'time'=>$time,
            'plist'=>$plist,
            'pmoneyToday'=>$pmoneyToday,
            'pmoney'=>$pmoney,
            'b'=>$b,
            'qq'=>$qq,
            'wx'=>$wx,
            'ali'=>$ali,
        ]);
        return $this->view->fetch();
    }

    public function agent_v(){
        $obj = new \pay\Easy();
        $url = str_replace('http://', '', config('site.pay_url'));
        $url = str_replace('https://', '', $url);
        $url = str_replace('/', '', $url);
        $url = 'http://'.$url.'/';
        $PayData = [
            'id' => config('site.pay_id'),
            'key' => config('site.pay_key'),
            'apiurl' => $url,
        ];
        $obj->config($PayData);
        $data = $obj->verify_return();
        if ($data['code'] && $data['status']=='success') {
        }else{
            $data = $obj->verify_notify();
            if ($data['code'] && $data['status']=='success') {
            }else{
                $this->error('验证失败！');
            }
        }
        $res = db('reg_log')->where(['trade_no'=>input('out_trade_no')])->find();
        if (!$res) $this->error('验证失败！');
        if ($res['status'] == 1) $this->success('已开通！','/index/user/agent');
        db('reg_log')->where(['trade_no'=>input('out_trade_no')])->update(['status'=>1]);
        $config = json_decode($res['config'],true);
        if (!isset($config['uid'])) $this->error('验证失败！');
        $mark = str_rand();
        $this->CommonUserModel->where(['id'=>$config['uid']])->update(['wxpay_rate'=>'','alipay_rate'=>'','qqpay_rate'=>'','agent'=>1,'agent_mark'=>$mark]);
        $this->success('已开通！','/index/user/agent');
    }


    /**
     * 空的请求
     * @param $name
     * @return mixed
     */
    public function _empty($name)
    {
        $data = Hook::listen("user_request_empty", $name);
        foreach ($data as $index => $datum) {
            $this->view->assign($datum);
        }
        return $this->view->fetch('user/' . $name);
    }

    public function qqlogin(){
        $qc = new \qqlogin\QC();
        if (!$this->request->isPost()) {
            $qc->qq_callback();
        }
        $openid = $qc->get_openid();
        if (!$openid || strlen($openid)!==32) $this->error('QQ登陆失败','/index/user/login');
        if ($this->auth->id) {
            $res = $this->CommonUserModel->where(['qq_openid'=>$openid])->find();
            if ($res) $this->error('该QQ已绑定其他用户');
            $this->CommonUserModel->where(['id'=>$this->auth->id])->update(['qq_openid'=>$openid]);
            $this->redirect('/index/user/index');
        }else{
            $user = db('user')->where(['qq_openid'=>$openid])->find();
            if ($user) {
                $direct = $this->auth->direct($user['id']);
                $this->redirect('/index/user/index');
            }else{
                $this->error('该QQ未注册','/index/user/login');
            }
        }
    }

    public function fqq(){
        $this->CommonUserModel->where(['id'=>$this->auth->id])->update(['qq_openid'=>'']);
        $this->success();
    }

    public function withdrawadd(){
        $user = $this->auth->getUser();
        if (config('site.withdraw_today').'' !== '1') {
            $today = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id,'status'=>1])->whereTime('createtime', 'today')->sum('realmoney');
        }else{
            $today = 0;
        }
        $money = round($user['money']-$today,2);
        if ($money.'' <= 0) $money = 0.00;
        if ($this->request->isPost()) {
            if (config('site.withdraw').'' !== '1') {
                $this->error('当前不允许手动提现');
            }
            if ($user['withdraw'].'' !== '1') {
                $this->error('你被禁止提现');
            }
            if ($money.'' <= '0') {
                $this->error('账户余额不足！');
            }
            if (empty($user['withdraw_name']) || empty($user['withdraw_account']) || empty($user['withdraw_type'])) {
                $this->error('请先前往“个人资料”设置您的提现信息！');
            }
            $withdraw_need = !is_numeric(config('site.withdraw_need')) ? 10 : config('site.withdraw_need');
            $withdraw_money = !is_numeric(config('site.withdraw_money2')) ? 1 : config('site.withdraw_money2');

            $withdraw_num = !is_numeric(config('site.withdraw_num')) ? 1 : config('site.withdraw_num');
            $cache = cache(md5('withdraw'.$this->auth->id));
            if (is_numeric($cache) && $cache >= $withdraw_num) {
                $this->error('每天最多提现'.$withdraw_num.'次！');
            }
            $input_money = input('post.money');
            if ($input_money < $withdraw_need) {
                $this->error('最低提现'.$withdraw_need.'元！');
            }
            if ($input_money > $money) {
                $this->error('账户余额不足！');
            }
            if ($input_money <= round(config('site.withdraw_x'),2)) {
                $withdraw_money = config('site.withdraw_x_min_money');
            }else{
                $withdraw_money = round($input_money*$withdraw_money/100,2);
                if ($withdraw_money > config('site.withdraw_x_max_money')) {
                    $withdraw_money = config('site.withdraw_x_max_money');
                }
                if ($withdraw_money < config('site.withdraw_x_min_money')) {
                    $withdraw_money = config('site.withdraw_x_min_money');
                }
            }
            $this->CommonWithdrawModel->insert([
                'uid'=>$this->auth->id,
                'withdraw_name'=>$user['withdraw_name'],
                'withdraw_account'=>$user['withdraw_account'],
                'withdraw_type'=>$user['withdraw_type'],
                'withdraw_yh'=>$user['withdraw_yh'],
                'withdraw_h'=>$user['withdraw_h'],
                'withdraw_sf'=>$user['withdraw_sf'],
                'withdraw_s'=>$user['withdraw_s'],
                'money'=>round($input_money,2),
                'realmoney'=>round($input_money-$withdraw_money,2),
                'percent'=>$withdraw_money,
                'status'=>0,
                'back'=>'',
                'createtime'=>time(),
            ]);
            $newmoney = round($user['money'] - $input_money,2);
            $this->CommonUserModel->where(['id'=>$this->auth->id])->update(['money'=>$newmoney]);
            if (is_numeric($cache)) {
                Cache::inc(md5('withdraw'.$this->auth->id));
            }else{
                cache(md5('withdraw'.$this->auth->id),1,86400);
            }
            $config = [
                'first'=>'手动提现申请提交成功！',
                'keyword1'=>date('Y-m-d H:i:s'),
                'keyword2'=>$input_money,
                'remark'=>'您的提现申请已被受理，提现金额将在24个小时内到账',
            ];
            wx_new_send($this->auth->id,$config,'newwithdraw');
            $this->success('提现成功','/index/user/withdraw');
        }
    }

    public function withdraw(){
        if ($this->request->isPost()) {
            $id = $this->request->post('id');
            $res = $this->CommonWithdrawModel->where(['uid'=>$this->auth->id,'id'=>$id,'status'=>2])->find();
            if (!$res) $this->error('记录不存在！');
            return json(['code'=>1,'msg'=>'OK','data'=>!empty($res['back'])?$res['back']:'无']);
        }
        $user = $this->auth->getUser();
        if (config('site.withdraw_today').'' !== '1') {
            $today = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id,'status'=>1])->whereTime('createtime', 'today')->sum('realmoney');
        }else{
            $today = 0;
        }
        $money = round($user['money']-$today,2);
        if ($money.'' <= 0) $money = 0.00;
        $list = $this->CommonWithdrawModel->where(['uid'=>$this->auth->id])->order('id desc')->paginate(15);
        $this->view->assign('list',$list);
        $this->view->assign('today',$today);
        $this->view->assign('money',$money);
        return $this->view->fetch();
    }

    /**
     * 订单管理
     */
    public function order()
    {
        $where = [];
        $where['uid'] = $this->auth->id;
        !empty(input('trade_no')) && $where['trade_no'] = (string)input('trade_no');
        !empty(input('name')) && $where['title'] = (string)input('name');
        !empty(input('out_trade_no')) && $where['out_trade_no'] = (string)input('out_trade_no');
        !empty(input('type')) && $where['type'] = (string)input('type');
        !empty(input('money')) && $where['money'] = (string)input('money');
        input('status') == '0' ? $where['status'] = (string)input('status') : '';
        input('charge') == '0' ? $where['charge'] = (string)input('charge') : '';
        input('freeze') == '0' ? $where['freeze'] = (string)input('freeze') : '';
        $time1 = date('Y-m-d',strtotime('-3 Month',time()));
        $time2 = date('Y-m-d',time());
        !empty(input('startDate')) && $time1 = (string)input('startDate');
        !empty(input('endDate')) && $time2 = (string)input('endDate');
        $time2 = date('Y-m-d',strtotime('+1 day',strtotime($time2)));
        !empty(input('status')) && $where['status'] = (string)input('status');
        !empty(input('charge')) && $where['charge'] = (string)input('charge');
        !empty(input('freeze')) && $where['freeze'] = (string)input('freeze');
        $res = $this->CommonPayOrderModel->where($where)->where('createtime','between time',[$time1,$time2])->order('id desc')->paginate(15,false,['query'=>request()->param()]);
        $count = $this->CommonPayOrderModel->where($where)->where('createtime','between time',[$time1,$time2])->count();
        $this->assign([
            'res'=>$res,
            'count'=>$count,
        ]);
        return $this->view->fetch();
    }

    /**
     * 会员中心
     */
    public function index()
    {
        // 结算总额
        $user = $this->auth->getUser();
        $withdrawMoney = $this->CommonWithdrawModel->where(['uid'=>$this->auth->id,'status'=>1])->sum('realmoney');
        $orderMoney2 = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id])->whereTime('createtime', 'today')->sum('realmoney');
        $orderCount2 = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id])->whereTime('createtime', 'today')->count();
        $todayMoney = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id,'status'=>1])->whereTime('createtime', 'today')->sum('money');
        $wx = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id,'type'=>'wxpay','status'=>1])->whereTime('createtime', 'today')->sum('money');
        $yesterdayMoney = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id,'status'=>1])->whereTime('createtime', 'yesterday')->sum('money');
        $yesterdayMoney2 = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id,'status'=>1])->whereTime('createtime', 'yesterday')->sum('realmoney');
        $qq = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id,'type'=>'qqpay','status'=>1])->whereTime('createtime', 'today')->sum('money');
        $ali = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id,'type'=>'alipay','status'=>1])->whereTime('createtime', 'today')->sum('money');
        $awx = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id,'type'=>'wxpay','status'=>1])->whereTime('createtime', 'yesterday')->sum('money');
        $aqq = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id,'type'=>'qqpay','status'=>1])->whereTime('createtime', 'yesterday')->sum('money');
        $aali = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id,'type'=>'alipay','status'=>1])->whereTime('createtime', 'yesterday')->sum('money');
        if ($user['withdraw_name'] && $user['withdraw_account'] && $user['withdraw_type']) {
            $withdraw = true;
        }else{
            $withdraw = false;
        }
        $_type = $user['agent']==1?'agent':'default';
        $qqrate = is_numeric($user['qqpay_rate']) ? round(100-$user['qqpay_rate'],2) : round(100-config('site.'.$_type.'_qqpay_rate'),2);
        $wxrate = is_numeric($user['wxpay_rate']) ? round(100-$user['wxpay_rate'],2) : round(100-config('site.'.$_type.'_wxpay_rate'),2);
        $alirate = is_numeric($user['alipay_rate']) ? round(100-$user['alipay_rate'],2) : round(100-config('site.'.$_type.'_alipay_rate'),2);
        
        $gg = db('notice')->where('status',1)->order('weigh desc')->select();
        $ggw = db('ggw')->where('status',1)->order('weigh desc')->select();
        $this->view->assign([
            'qqlogin'=>($user['qq_openid']?true:false),
            'withdraw'=>$withdraw,
            'orderCount2'=>$orderCount2,
            'todayMoney'=>$todayMoney,
            'orderMoney2'=>$orderMoney2,
            'yesterdayMoney'=>round($yesterdayMoney,2),
            'yesterdayMoney2'=>round($yesterdayMoney2,2),
            'withdrawMoney'=>round($withdrawMoney,2),
            'qq'=>$qq,
            'ali'=>$ali,
            'wx'=>$wx,
            'aqq'=>$aqq,
            'aali'=>$aali,
            'awx'=>$awx,
            'qqrate'=>$qqrate,
            'wxrate'=>$wxrate,
            'alirate'=>$alirate,
            'gg'=>$gg,
            'ggw'=>$ggw,
        ]);
        return $this->view->fetch();
    }

    public function zzt(){
        $row = strtotime(date('Y-m-d').' 23:59:59');
        $date = [];
        for ($i=0; $i < 7; $i++) { 
            $new = strtotime('-'.$i.' Days',$row);
            $time = date('Y-m-d H:i:s',$new);
            $date[] = $time;
        }
        asort($date);
        $date = array_values($date);
        $echart = [];
        for ($i=0; $i < count($date); $i++) { 
            if (isset($date[($i-1)])) {
                $money = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id,'status'=>1])->where('createtime','between time',[$date[$i-1],$date[($i)]])->sum('money');
                $count = $this->CommonPayOrderModel->where(['uid'=>$this->auth->id,'status'=>1])->where('createtime','between time',[$date[$i-1],$date[($i)]])->count();
                $echart[1][] = [
                    'x'=>strtotime($date[$i]),
                    'y'=>round($money,2),
                    'y0'=>0,
                ];
                $echart[0][] = [
                    'x'=>strtotime($date[$i]),
                    'y'=>$count,
                    'y0'=>0,
                ];
            }
        }
        return json($echart);
    }

    public function register_v(){
        $obj = new \pay\Easy();
        $url = str_replace('http://', '', config('site.pay_url'));
        $url = str_replace('https://', '', $url);
        $url = str_replace('/', '', $url);
        $url = 'http://'.$url.'/';
        $PayData = [
            'id' => config('site.pay_id'),
            'key' => config('site.pay_key'),
            'apiurl' => $url,
        ];
        $obj->config($PayData);
        $data = $obj->verify_return();
        if ($data['code'] && $data['status']=='success') {
        }else{
            $data = $obj->verify_notify();
            if ($data['code'] && $data['status']=='success') {
            }else{
                $this->error('验证失败！');
            }
        }
        $res = db('reg_log')->where(['trade_no'=>input('out_trade_no')])->find();
        if (!$res) $this->error('验证失败！');
        if ($res['status'] == 1) $this->success('已开通！请登录','/index/user/index');
        db('reg_log')->where(['trade_no'=>input('out_trade_no')])->update(['status'=>1]);
        $config = json_decode($res['config'],true);
        if (!isset($config['username']) || !isset($config['password'])) $this->error('验证失败！');
        $username = $config['username'];
        $password = $config['password'];
        $email = $config['email'];
        $mobile = $config['mobile'];
        $extends = $config['extends'];
        if ($this->auth->register($username, $password, $email, $mobile,$extends)) {
            $synchtml = '';
            ////////////////同步到Ucenter////////////////
            if (defined('UC_STATUS') && UC_STATUS) {
                $uc = new \addons\ucenter\library\client\Client();
                $synchtml = $uc->uc_user_synregister($this->auth->id, $password);
            }
            $userApi = new \app\api\controller\User();
            $userApi->replaceapi();
            $this->success(__('Sign up successful') . $synchtml, url('user/index'));
        } else {
            $this->error($this->auth->getError(), null, ['token' => $this->request->token()]);
        }
    }

    /**
     * 注册会员
     */
    public function register()
    {
        if (config("site.user_register").'' !== "1") {
            $this->error('已关闭注册！','/index/user/login');
        }
        $url = $this->request->request('url');
        if ($this->auth->id)
            $this->success(__('You\'ve logged in, do not login again'), $url);
        if ($this->request->isPost()) {
            $username = $this->request->post('username');
            $password = $this->request->post('password');
            $email = $this->request->post('email');
            $mobile = $this->request->post('mobile', '');
            $captcha = $this->request->post('captcha');
            $pid = $this->request->post('pid');
            $qq_openid = $this->request->post('qq_openid');
            $withdraw_type = $this->request->post('withdraw_type');
            $withdraw_account = $this->request->post('withdraw_account');
            $withdraw_name = $this->request->post('withdraw_name');
            $token = $this->request->post('__token__');
            $rule = [
                'username'  => 'require|length:3,30',
                'password'  => 'require|length:6,30',
                'email'     => 'require|email',
                'mobile'    => 'regex:/^1\d{10}$/',
                'captcha'   => 'require|captcha',
                '__token__' => 'token',
                'withdraw_type'=> 'require',
                'withdraw_account'=> 'require',
                'withdraw_name'=> 'require',
            ];

            $msg = [
                'withdraw_type.require' => '请填写结算方式',
                'withdraw_account.require' => '请填写结算账号',
                'withdraw_name.require' => '请填写真实姓名',
                'username.require' => 'Username can not be empty',
                'username.length'  => 'Username must be 3 to 30 characters',
                'password.require' => 'Password can not be empty',
                'password.length'  => 'Password must be 6 to 30 characters',
                'captcha.require'  => 'Captcha can not be empty',
                'captcha.captcha'  => 'Captcha is incorrect',
                'email'            => 'Email is incorrect',
                'mobile'           => 'Mobile is incorrect',
            ];
            $data = [
                'username'  => $username,
                'password'  => $password,
                'email'     => $email,
                'mobile'    => $mobile,
                'captcha'   => $captcha,
                '__token__' => $token,
                'withdraw_type'=>$withdraw_type,
                'withdraw_account'=>$withdraw_account,
                'withdraw_name'=>$withdraw_name,
            ];
            $content = $this->request->post('content');
            if ($content !== '1') {
                $this->error(__('请勾选并阅读用户协议'));
            }
            $mobile_captcha = $this->request->post('mobile_captcha');
            $result = Sms::check($mobile, $mobile_captcha, 'register');
            if (!$result)
            {
                $this->error(__('Captcha is incorrect'));
            }
            $userres = $this->CommonUserModel->where(['username'=>$username])->find();
            if ($userres) $this->error('用户名已存在');
            $validate = new Validate($rule, $msg);
            $result = $validate->check($data);
            if (!$result) {
                $this->error(__($validate->getError()), null, ['token' => $this->request->token()]);
            }
            //
           $durl = config('site.danger_url').'search?key='.$email;
            $a = json_decode(getCurl(['url'=>$durl]),true);
            if (isset($a['code']) && $a['code']) $this->error('你已被拉黑！原因：'.(isset($a['data'])&&$a['data']?$a['data']:'未知'));
            $durl = config('site.danger_url').'search?key='.$mobile;
            $a = json_decode(getCurl(['url'=>$durl]),true);
            if (isset($a['code']) && $a['code']) $this->error('你已被拉黑！原因：'.(isset($a['data'])&&$a['data']?$a['data']:'未知'));
            $durl = config('site.danger_url').'search?key='.$withdraw_account;
            $a = json_decode(getCurl(['url'=>$durl]),true);
            if (isset($a['code']) && $a['code']) $this->error('你已被拉黑！原因：'.(isset($a['data'])&&$a['data']?$a['data']:'未知'));
            $durl = config('site.danger_url').'search?key='.$withdraw_name;
            $a = json_decode(getCurl(['url'=>$durl]),true);
            if (isset($a['code']) && $a['code']) $this->error('你已被拉黑！原因：'.(isset($a['data'])&&$a['data']?$a['data']:'未知'));
            //
            $extends = [];
			$extends['x'] = 0;

            if ($qq_openid && strlen($qq_openid)==32) {
                $extends['qq_openid'] = $qq_openid;
            }
            $extends['withdraw'] = 1;
            $extends['withdraw_type'] = $withdraw_type;
            $extends['withdraw_account'] = $withdraw_account;
            $extends['withdraw_name'] = $withdraw_name;
            $price = config('site.register_price');
            $type = input('type');
            if (is_numeric($price) && $price.'' > '0') {
                $obj = new \pay\Easy();
                $url = config('site.pay_url');
                if(preg_match("/^(http:\/\/|https:\/\/).*$/",$url)){
                    if (substr($url, 0,7)=='http://') $h = true;
                    if (substr($url, 0,8)=='https://') $h = true;
                }
                if (!isset($h)) $url = 'http://'.$url;
                $url = trim($url);
                $url = trim($url,'/');
                $url = $url.'/';
                $trade_no = date("YmdHis").mt_rand(100,999);
                $PayData = [
                    'id' => config('site.pay_id'),
                    'key' => config('site.pay_key'),
                    'apiurl' => $url,
                    'money' => $price,
                    'name' => '充值成为会员',
                    'type' => $type,
                    'notify_url' => request()->domain().'/index/User/register_v',
                    'return_url' => request()->domain().'/index/User/register_v',
                    'trade_no' => $trade_no,
                ];
                $config = json_encode(['username'=>$username, 'password'=>$password, 'email'=>$email, 'mobile'=>$mobile, 'extends'=>$extends, ]);
                db('reg_log')->insert([
                    'config'=>$config,
                    'status'=>0,
                    'trade_no'=>$trade_no,
                    'createtime'=>time(),
                ]);
                return json(['code'=>1,'msg'=>'跳转中...','data'=>$obj->submit($PayData)]);
            }
            if ($this->auth->register($username, $password, $email, $mobile,$extends)) {
                $synchtml = '';
                ////////////////同步到Ucenter////////////////
                if (defined('UC_STATUS') && UC_STATUS) {
                    $uc = new \addons\ucenter\library\client\Client();
                    $synchtml = $uc->uc_user_synregister($this->auth->id, $password);
                }
                $userApi = new \app\api\controller\User();
                $userApi->replaceapi();
                $this->success(__('Sign up successful') . $synchtml, $url ? $url : url('user/index'));
            } else {
                $this->error($this->auth->getError(), null, ['token' => $this->request->token()]);
            }
        }
        //判断来源
        $referer = $this->request->server('HTTP_REFERER');
        if (!$url && (strtolower(parse_url($referer, PHP_URL_HOST)) == strtolower($this->request->host()))
            && !preg_match("/(user\/login|user\/register)/i", $referer)) {
            $url = $referer;
        }
        $price = config('site.register_price');
        if (is_numeric($price) && $price.'' > '0') {
            $price = round($price,2);
        }else{
            $price = false;
        }
        $this->view->assign('url', $url);
        $this->view->assign('price', $price);
        $this->view->assign('title', __('Register'));
        return $this->view->fetch();
    }

    /**
     * 会员登录
     */
    public function login()
    {
        $url = $this->request->request('url');
        if ($this->auth->id) $this->redirect($url?$url:'/index/user/index');
        if ( strpos($_SERVER['HTTP_USER_AGENT'], 'MicroMessenger') !== false && !$this->auth->id ) {
            $Appid=config("site.wx_more_appid");
            $AppSecret=config("site.wx_more_appsecret");
            $tools = new \wx\Openid($Appid,$AppSecret);
            $openid = $tools->GetOpenid();
            if ($openid) {
                $resopenid = $this->CommonUserModel->where(['wx_openid_b'=>$openid,'status'=>'normal'])->find();
                if ($resopenid) {
                    $direct = $this->auth->direct($resopenid['id']);
                    if ($direct) {
                        $this->redirect('/index/user/index');
                    }
                }
            }
        }
        if ($this->request->isPost()) {
            $account = $this->request->post('account');
            $password = $this->request->post('password');
            $keeplogin = (int)$this->request->post('keeplogin');
            $token = $this->request->post('__token__');
            $rule = [
                'account'   => 'require|length:3,50',
                'password'  => 'require|length:6,32',
                '__token__' => 'token',
            ];

            $msg = [
                'account.require'  => 'Account can not be empty',
                'account.length'   => 'Account must be 3 to 50 characters',
                'password.require' => 'Password can not be empty',
                'password.length'  => 'Password must be 6 to 30 characters',
            ];
            $data = [
                'account'   => $account,
                'password'  => $password,
                '__token__' => $token,
            ];
            $validate = new Validate($rule, $msg);
            $result = $validate->check($data);
            if (!$result) {
                $this->error(__($validate->getError()), null, ['token' => $this->request->token()]);
                return FALSE;
            }
            if ($this->auth->login($account, $password)) {
                $synchtml = '';
                ////////////////同步到Ucenter////////////////
                if (defined('UC_STATUS') && UC_STATUS) {
                    $uc = new \addons\ucenter\library\client\Client();
                    $synchtml = $uc->uc_user_synlogin($this->auth->id);
                }
                $this->success(__('Logged in successful') . $synchtml, $url ? $url : url('user/index'));
            } else {
                $this->error($this->auth->getError(), null, ['token' => $this->request->token()]);
            }
        }
        //判断来源
        $referer = $this->request->server('HTTP_REFERER');
        if (!$url && (strtolower(parse_url($referer, PHP_URL_HOST)) == strtolower($this->request->host()))
            && !preg_match("/(user\/login|user\/register)/i", $referer)) {
            $url = $referer;
        }
        $this->view->assign('url', $url);
        $this->view->assign('title', __('Login'));
        return $this->view->fetch();
    }

    /**
     * 注销登录
     */
    function logout()
    {
        //注销本站
        $this->auth->logout();
        $synchtml = '';
        ////////////////同步到Ucenter////////////////
        if (defined('UC_STATUS') && UC_STATUS) {
            $uc = new \addons\ucenter\library\client\Client();
            $synchtml = $uc->uc_user_synlogout();
        }
        $this->success(__('Logout successful') . $synchtml, url('user/index'));
    }

    /**
     * 个人信息
     */
    public function profile()
    {
        $user = $this->auth->getUser();
        $validateurl = url('api/validate/check_sms_correct');
        $sendurl = url('api/sms/send');
        $withdraw = [
            'name'=>$user['withdraw_name'],
            'account'=>$user['withdraw_account'],
            'type'=>$user['withdraw_type'],
            'sendurl'=>$sendurl,
            'validateurl'=>$validateurl,
        ];
        $this->assignconfig('withdraw',$withdraw);
        $this->assignconfig('wxqrcode',config('site.wx_public_code'));
        $this->assignconfig('wxalert',config('site.wx_public_alert'));
        return $this->view->fetch();
    }

    /**
     * 修改密码
     */
    public function changepwd()
    {
        if ($this->request->isPost()) {
            $oldpassword = $this->request->post("oldpassword");
            $newpassword = $this->request->post("newpassword");
            $renewpassword = $this->request->post("renewpassword");
            $token = $this->request->post('__token__');
            $rule = [
                'oldpassword'   => 'require|length:6,30',
                'newpassword'   => 'require|length:6,30',
                'renewpassword' => 'require|length:6,30|confirm:newpassword',
                '__token__'     => 'token',
            ];

            $msg = [
            ];
            $data = [
                'oldpassword'   => $oldpassword,
                'newpassword'   => $newpassword,
                'renewpassword' => $renewpassword,
                '__token__'     => $token,
            ];
            $field = [
                'oldpassword'   => __('Old password'),
                'newpassword'   => __('New password'),
                'renewpassword' => __('Renew password')
            ];
            $user = $this->auth->getUser();
            $validate = new Validate($rule, $msg, $field);
            $result = $validate->check($data);
            if (!$result) {
                $this->error(__($validate->getError()), null, ['token' => $this->request->token()]);
                return FALSE;
            }

            $ret = $this->auth->changepwd($newpassword, $oldpassword);
            if ($ret) {
                $synchtml = '';
                ////////////////同步到Ucenter////////////////
                if (defined('UC_STATUS') && UC_STATUS) {
                    $uc = new \addons\ucenter\library\client\Client();
                    $synchtml = $uc->uc_user_synlogout();
                }
                $this->success(__('Reset password successful') . $synchtml, url('user/login'));
            } else {
                $this->error($this->auth->getError(), null, ['token' => $this->request->token()]);
            }
        }
    }

}
