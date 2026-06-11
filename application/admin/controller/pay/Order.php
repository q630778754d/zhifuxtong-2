<?php

namespace app\admin\controller\pay;

use app\common\controller\Backend;

class Order extends Backend
{
    
    protected $model = null;

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new \app\common\model\PayOrder;
        $this->view->assign("statusList", $this->model->getStatusList());
        $this->view->assign("typeList", $this->model->getTypeList());

        $time2 = date("Y-m-d",strtotime("-2 day")).' 23:59:59';
        $time1 = date("Y-m-d",strtotime("-30 day")).' 23:59:59';
        $this->CommonPayOrderModel->where(['status'=>0])->where('createtime','between time',[$time1,$time2])->delete();

        $type_b = ['auth'=>'官方'];
        if (defined('EASY_PAY') && EASY_PAY) $type_b['easy'] = '易支付';
        if (defined('XUNFEI_PAY') && XUNFEI_PAY) $type_b['mayi'] = '讯飞支付';
        if (defined('HZ_PAY') && HZ_PAY) $type_b['hz'] = '互众支付';
        if (defined('YC_PAY') && YC_PAY) $type_b['hz'] = '优畅支付';
      	if (defined('QQDO_PAY') && YC_PAY) $type_b['qqdo'] = '钱包D0';
        $this->assignconfig('type_b',$type_b);
    }
  
  public function url(){
  		 $id = $this->request->param('id');
        $res = $this->model->where(['id'=>$id])->find();
        if (!$res) $this->error('订单不存在');
    	return $this->success($this->curl($res['return_url_b']));
  }
 	private function curl($url){
      
    	$curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
      	curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1);
      	 curl_setopt($curl, CURLOPT_TIMEOUT, 10);
        $data = curl_exec($curl);
      	$urls = curl_getinfo($curl);
        curl_close($curl);
      if (!empty($urls['redirect_url']) && $urls['redirect_url']) {
        $urls = $urls['redirect_url'];
      }else{
        $urls = $urls['url'];
      }
      $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $urls);
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
      	curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1);
      curl_setopt($curl, CURLOPT_TIMEOUT, 10);
        $data = curl_exec($curl);
        curl_close($curl);
      $p='#<script>window.location.href="(.+?)";</script>#s';
      preg_match($p,$data,$m);
      if(!isset($m[1])){
      	return parse_url($urls)['host'];
      }else{
      	return $this->curl($m[1]);
      }
    }

    public function refund_txt(){
        if ($this->request->isPost()) {
            $txt = $this->request->post('txt');
            $path = ROOT_PATH.'public'.$txt;
            $desc = $this->request->post('desc');
            $str = file_get_contents($path);
            $str_encoding = mb_convert_encoding($str, 'UTF-8', 'UTF-8,GBK,GB2312,BIG5');
            $arr = explode("\r\n", $str_encoding);
            $out_trade_no = [];
            foreach ($arr as $k => $v) {
                if ($k !== 0 && $v) {
                    $o = array_filter(explode(',', $v));
                    if (isset($o[2])) $out_trade_no[] = trim($o[2]);
                }
            }
            if (!$out_trade_no) $this->error('文件错误！');
            $total = 0;
            $error = '';
            foreach ($out_trade_no as $k => $v) {
                $line = $k+2;
                $id = $this->model->where(['trade_no'=>$v])->find();
                if ($id) {
                    $refund = Refund($id['id'],$desc);
                    if ($refund['code']) {
                        $total++;
                    }else{
                        $error.='第'.$line.'行：'.$refund['msg'].'<br>';
                    }
                }else{
                    $error.='第'.$line.'行订单找不到!'.'<br>';
                }
            }
            $this->success('成功退款 '.$total.' 条订单<br>'.$error);
        }
        return $this->view->fetch();
    }

    public function refund($ids = false,$desc = false){
        if(!$ids) $ids = $this->request->param('ids/a');
        if(!$desc) $desc = $this->request->param('desc')?$this->request->param('desc'):'';
        $total = 0;
        $error = '';
        $money = $this->request->param('money');
        if (is_string($ids)) $ids = [$ids];
        foreach ($ids as $k => $v) {
            $refund = Refund($v,$desc,$money);
            if ($refund['code']) {
                $total++;
            }else{
                $error.='ID:'.$v.$refund['msg'].'<br>';
            }
        }
        $this->success('成功退款 '.$total.' 条订单<br>'.$error);
    }

    public function freeze(){
        $id = $this->request->param('id');
        $res = $this->model->where(['id'=>$id])->find();
        if (!$res) $this->error('订单不存在');
        $money = $res['realmoney'];
        $usermoney = db('user')->where(['id'=>$res['uid']])->find()['money'];
        $freezemoney = db('user')->where(['id'=>$res['uid']])->find()['freeze_money'];
        if ($res['freeze'] == 1) {//解冻
            db('user')->where(['id'=>$res['uid']])->update(['money'=>$usermoney+$money,'freeze_money'=>$freezemoney-$money]);
        }else{
            db('user')->where(['id'=>$res['uid']])->update(['money'=>$usermoney-$money,'freeze_money'=>$freezemoney+$money]);
        }
        $this->model->where(['id'=>$id])->update(['freeze'=>($res['freeze'] == 1 ? 0 : 1)]);
        $this->success();
    }

    public function trash(){
        if ($this->request->isPost()) {
            $where = [];
            $time1 = date('Y-m-d',strtotime('-3 Month',time()));
            $time2 = date('Y-m-d',strtotime('-3 Days',time()));
            !empty(input('startDate')) && $time1 = (string)input('startDate');
            !empty(input('endDate')) && $time2 = (string)input('endDate');
            input('status') == '0' ? $where['status'] = (string)input('status') : '';
            !empty(input('status')) && $where['status'] = (string)input('status');
            input('freeze') == '0' ? $where['freeze'] = (string)input('freeze') : '';
            !empty(input('freeze')) && $where['freeze'] = (string)input('freeze');
            $this->model->where($where)->where('createtime','between time',[$time1,$time2])->delete();
            $this->success();
        }
        return $this->view->fetch();
    }

    public function qzbd(){
        $id = $this->request->param('id');
        $res = $this->model->where(['id'=>$id])->find();
        if (!$res) $this->error('订单不存在');
        $url = orderEnd($id);
        return json(['code'=>1,'msg'=>'OK','data'=>$url['url']]);
    }

    public function index()
    {
        //设置过滤方法
        $this->request->filter(['strip_tags']);
        if ($this->request->isAjax()) {
            //如果发送的来源是Selectpage，则转发到Selectpage
            if ($this->request->request('keyField')) {
                return $this->selectpage();
            }
            list($where, $sort, $order, $offset, $limit) = $this->buildparams();
            $total = $this->model
                ->where($where)
                ->order($sort, $order)
                ->count();

            $list = $this->model
                ->where($where)
                ->order($sort, $order)
                ->limit($offset, $limit)
                ->select();

            $list = collection($list)->toArray();
            foreach ($list as $k => &$v) {
                $v['bd'] = false;
                $user = model('User')->where(['id'=>$v['uid']])->find();
                if ($user) {
                    $array=[
                        'pid'=>$user['api_id'],
                        'trade_no'=>$v['trade_no'],
                        'out_trade_no'=>$v['out_trade_no'],
                        'type'=>$v['type'],
                        'name'=>$v['title'],
                        'money'=>round($v['money'],2),
                        'trade_status'=>'TRADE_SUCCESS'
                    ];
                    $arg = argSort(paraFilter($array));
                    $prestr = createLinkstring($arg);
                    $urlstr = createLinkstringUrlencode($arg);
                    $sign = md5Sign($prestr, $user['api_key']);
                    $n = strpos($v['return_url'],'?') ? '&' : '?';
                    $url = $v['return_url'].$n.$urlstr.'&sign='.$sign.'&sign_type=MD5';
                    $v['bd'] = $url;
                }
                $v['way'] = db('pay_way')->where(['id'=>$v['way']])->find();
                $v['way']['config'] = json_decode($v['way']['config'],true);
            }
            $result = array("total" => $total, "rows" => $list);

            return json($result);
        }
        return $this->view->fetch();
    }

}
