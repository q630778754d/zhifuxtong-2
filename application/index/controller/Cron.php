<?php

namespace app\index\controller;

use app\common\controller\Frontend;

/**
 * Cron监控数据
 * @internal
 */
class Cron extends Frontend
{

    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];

    public function _initialize(){
        parent::_initialize();
    }

    public function auto(){
        if (!config('site.auto_key') || input('get.key') !== config('site.auto_key')) exit('key is not ok!');
        $time = date("Y-m-d").' 00:00:00';
        $res = $this->CommonWithdrawAutoModel->where('createtime','>= time',$time)->select();
        if ($res) exit('batch list is already created');
        $res = $this->CommonUserModel->where(['status'=>'normal','withdraw'=>1])->select();
        $user = [];
        $withdraw = is_numeric(config('site.withdraw_need')) ? config('site.withdraw_need') : 10;
        foreach ($res as $k => $v) {
            if ($v['money'].'' >= $withdraw.'' && $v['withdraw_account'] && $v['withdraw_name'] && $v['withdraw_type']) {
                if ($v['api_id'].'' !== config('site.pay_id').'') {
                    $user[] = $v;
                }
            }
        }
        if (!$user) exit('no user');
        $mark = date("Ymd").rand(111,999);
        $p = is_numeric(config("site.withdraw_money")) ? config('site.withdraw_money') : 1;
        $money = 0;
        foreach ($user as $k => $v) {
            if ($v['money'] <= round(config('site.withdraw_x'),2)) {
                $p2 = config('site.withdraw_x_min_money');
            }else{
                $p2 = round($v['money']*$p/100,2);
                if ($p2 > config('site.withdraw_x_max_money')) {
                    $p2 = config('site.withdraw_x_max_money');
                }
                if ($p2 < config('site.withdraw_x_min_money')) {
                    $p2 = config('site.withdraw_x_min_money');
                }
            }
            $realmoney = round($v['money']-$p2,2);
            if ($realmoney<=0) continue;
            $this->CommonUserModel->where(['id'=>$v['id']])->update(['money'=>0]);
            $config = [ 
                'first'=>'系统自动提现成功！',
                'keyword1'=>date('Y-m-d H:i:s'),
                'keyword2'=>$v['money'].'',
                'remark'=>'系统提现申请已被受理，提现金额将在24个小时内到账',
            ];
            
            wx_new_send($v['id'],$config,'newwithdraw');
            
            $a = date('H:i:s',time());
            $a = substr($a, 0,1);
            $s = db('pay_order')->where(['status'=>1,'uid'=>$v['id']])->whereTime('updatetime','yesterday')->field('money,type')->select();
            $rcount = count($s);
            $rmoney = 0;
            $rqq = 0;
            $rwx = 0;
            $rali = 0;
            foreach($s as $a => $b){
                $rmoney = $rmoney+$b['money'];
                if($b['type'] == 'qqpay') $rqq = $rqq+$b['money'];
                if($b['type'] == 'wxpay') $rwx = $rwx+$b['money'];
                if($b['type'] == 'wxpay') $rali = $rali+$b['money'];
            }
            $config = [
              'first'=>'今日流水汇总报告！',
              'keyword1'=>'日报',
              'keyword2'=>date('Y-m-d H:i:s'),
              'keyword3'=>$rcount,
              'keyword4'=>round($rmoney,2).'（未扣除手续费）',
              'remark'=>'QQ:'.$rqq.' 微信:'.$rwx.' 支付宝:'.$rali.''."\r\n".config('site.wx_more_end'),
            ];
            wx_new_send($v['id'],$config,'day');
          
            $this->CommonWithdrawModel->insert([
                'uid'=>$v['id'],
                'type'=>0,
                'mark'=>$mark,
                'withdraw_name'=>$v['withdraw_name'],
                'withdraw_type'=>$v['withdraw_type'],
                'withdraw_account'=>$v['withdraw_account'],
                'withdraw_yh'=>$v['withdraw_yh'],
                'withdraw_h'=>$v['withdraw_h'],
                'withdraw_sf'=>$v['withdraw_sf'],
                'withdraw_s'=>$v['withdraw_s'],
                'money'=>round($v['money'],2),
                'realmoney'=>$realmoney,
                'percent'=>$p2,
                'status'=>0,
                'back'=>'',
                'createtime'=>time(),
            ]);
            $money = round($v['money']+$money,2);
        }
        $this->CommonWithdrawAutoModel->insert([
            'mark'=>$mark,
            'money'=>$money,
            'createtime'=>time(),
            'status'=>0,
            'config'=>'',
        ]);
        // 删除前天前未支付的订单
        $time2 = date("Y-m-d",strtotime("-2 day")).' 23:59:59';
        $time1 = date("Y-m-d",strtotime("-3 day")).' 23:59:59';
        $this->CommonPayOrderModel->where(['status'=>0])->where('createtime','between time',[$time1,$time2])->delete();
        // ok
        exit('ok');
    }

    public function autoTransfer(){
        if (!config('site.auto_key') || input('get.key') !== config('site.auto_key')) exit('key is not ok!');
        $res = $this->CommonUserModel->where('status','normal')->where('auto_transfer',1)->select();
        if (!$res) exit('no user');
        $user = [];
        foreach ($res as $k => $v) {
            if ($v['money'].'' >= $v['auto_transfer_money'].'' && $v['withdraw_account'] && $v['withdraw_name'] && $v['withdraw_type']) {
                if ($v['api_id'].'' !== config('site.pay_id').'') {
                    $user[] = $v;
                }
            }
        }
        if (!$user) exit('no user');
        $total = 0;
        foreach ($user as $k => $v) {
            $v = db('user')->where(['id'=>$v['id']])->find();
            $p = is_numeric($v['auto_transfer_percent']) ? $v['auto_transfer_percent'] : 0;
            $realmoney = round($v['money']-$p,2);
            $bmoney = $v['money'];
            db('user')->where(['id'=>$v['id']])->update(['money'=>0]);
            if ($v['withdraw_type']=='微信') {
                $transfer = WxTransfer($v['withdraw_account'],$v['withdraw_name'],round($realmoney,2));
            }elseif ($v['withdraw_type']=='支付宝') {
                $transfer = AliTransfer($v['withdraw_account'],$v['withdraw_name'],round($realmoney,2));
            }else{
                $transfer = QQTransfer($v['withdraw_account'],round($realmoney,2),$v['withdraw_name']);
            }

            if ($transfer['code'] !== 1) {
                $money = db('user')->where(['id'=>$v['id']])->find()['money'];
                db('user')->where(['id'=>$v['id']])->update(['money'=>round($bmoney+$money,2)]);
            }else{
                $total++;
            }

        }
        exit('ok num-'.$total);
    }

    public function order(){
        if (!config('site.auto_key') || input('get.key') !== config('site.auto_key')) exit('key is not ok!');
        $time2 = date("Y-m-d H:i:s",strtotime("-2 Minute"));
        $time1 = date("Y-m-d H:i:s",strtotime("-5 Minute"));
        $list = $this->CommonPayOrderModel->where(['status'=>0,'type_b'=>'easy'])->where('createtime','between time',[$time1,$time2])->select();
        if (!$list) exit('no order');
        $count = 0;
        foreach ($list as $k => $v) {
            $config = unserialize($v['config']);
            if (is_array($config) && isset($config['id']) && isset($config['key']) && isset($config['apiurl'])) {
                if ($config['apiurl'] !== 'http://pay.azfpay.com/') {
                    $url = $config['apiurl'].'api.php?act=order&pid='.$config['id'].'&key='.$config['key'].'&out_trade_no='.$v['trade_no'];
                    $curl = getCurl(['url'=>$url,'type'=>'get']);
                    $json = json_decode($curl,true);
                    if (isset($json['code']) && $json['code'].'' == '1') {
                        if ($json['out_trade_no'] == $v['trade_no'] && $json['type'] == $v['type'] && $json['status'].'' == '1') {
                            $config['check'] = true;
                            $this->CommonPayOrderModel->where(['id'=>$v['id']])->update(['config'=>serialize($config)]);
                            orderEnd($v['id']);
                            $count++;
                        }
                    }
                }
            }
        }
        exit($count.'-num-ok');
    }

    public function userOrder(){
        header("Content-type: text/html; charset=utf-8");
        if (!config('site.auto_key') || input('get.key') !== config('site.auto_key')) exit('key is not ok!');
        if (config('site.cron_user_order').'' == '1') {
            $user = $this->CommonUserModel->where(['status'=>'normal'])->select();
        }else{
            $user = $this->CommonUserModel->where(['cron_order'=>1,'status'=>'normal'])->select();
        }
        if (!$user) exit('no user');
        $count=0;
        foreach ($user as $k => $v) {
            $order_count = $this->CommonPayOrderModel->where(['uid'=>$v['id']])->whereTime('createtime','-'.config('site.cron_user_order_time').' hours')->count();
            if ($order_count <= 0 && !cache($v['id'].'_no_order')) {
                $phone = config('site.cron_user_order_phone');
                $phone = explode(',', config('site.cron_user_order_phone'));
                $phone = array_filter($phone);
                foreach ($phone as $b) {
                    $a = \app\common\library\Sms::send($b, $v['id'], 'cron_user_order');
                }
                $count++;
                cache($v['id'].'_no_order',true,(3600*config('site.cron_user_order_time')));
            }
        }
        exit($count.'-num-ok');
    }
}