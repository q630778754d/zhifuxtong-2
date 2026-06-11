<?php

namespace app\api\controller;

use app\common\controller\Api;

/**
 * 支付请求
 */
class Pay extends Api
{
    protected $noNeedLogin = ['*'];
    protected $noNeedRight = ['*'];
    protected $zh_cn = ['wxpay'=>'微信支付','qqpay'=>'QQ钱包','alipay'=>'支付宝'];
    protected $h5 = false;
    protected $charge = false;

    public function _initialize(){
        header("Content-Type: text/html;charset=utf-8");
        $a = rand(1,8); 
        $a = $a*100000;
        usleep($a);

        $b = rand(1,8); 
        $b = $b*13010;
        usleep($b);

        $d = rand(1,9); 
        $d = $d*8765;
        usleep($d);

        $c = rand(1,8); 
        $c = $c*5220;
        usleep($c);
      
        $c = rand(1,8); 
        $c = $c*1220;
        usleep($c);

        $this->api_url = config('site.api_url');
        if(preg_match("/^(http:\/\/|https:\/\/).*$/",$this->api_url)){
            if (substr($this->api_url, 0,7)=='http://') $h = true;
            if (substr($this->api_url, 0,8)=='https://') $h = true;
        }
        if (!isset($h)) $this->api_url = 'http://'.$this->api_url;
        $this->api_url = trim($this->api_url);
        $this->api_url = trim($this->api_url,'/');
    }

    public function submit(){
        // 提交方式
        $input = input('post.pid') ? 'post.' : 'get.';
        $input = input('post.api_id') ? 'post.' : $input;
         // 必须参数
        $validate = ['api_id', 'out_trade_no', 'return_url', 'notify_url', 'title', 'money', 'sign'];
        // 所有参数
        $data = [
            'api_id'=>input($input.'api_id')?input($input.'api_id'):input($input.'pid'),
            'out_trade_no'=>input($input.'out_trade_no'),
            'notify_url'=>input($input.'notify_url'),
            'return_url'=>input($input.'return_url'),
            'title'=>input($input.'title')?input($input.'title'):input($input.'name'),
            'money'=>input($input.'money'),
            'sign'=>input($input.'sign'),
            'sign_type'=>input($input.'sign_type'),
        ];
        $data['type'] = input($input.'type');
        // 验证参数
        foreach ($validate as $k => $v) {
            if (!$data[$v]) $this->html('缺少参数：'.$v);
            $action = '_'.$v;
            if(method_exists($this,$action)){
                $vd = $this->$action($data[$v]);
                if (isset($vd['code']) && !$vd['code']) $this->html(isset($vd['msg'])?$vd['msg']:'参数验证出错：'.$v);
            }
        }
        // 验证签名
        $queryArr = input($input);
        $prestr = createLinkstring(argSort(paraFilter($queryArr)));
        $res = $this->CommonUserModel->where(['api_id'=>$data['api_id']])->find();
        $user_key = isset($res['api_key']) ? $res['api_key'] : md5(time().rand(10000,99999));
        if(!md5Verify($prestr, $queryArr['sign'], $user_key)) $this->html('签名校验失败,请检查ID秘钥是否输入正确!');
        if ($res['status'] == 'hidden') $this->html('账户状态不正常');
      	if($res['x'] !== 1) $this->html('账户状态不正常,商户没通过审核,请联系官方客服进行审核；');
        if ($res['charge'] == 1) $this->charge = true;
        // 变量
        $money = round($data['money'],2);

        if (is_numeric(config('site.min_price')) && $money < config('site.min_price')) {
            $this->html('最低提交'.config('site.min_price').'元!');
        }

        if ($this->charge) {
            $t = $res['agent'] == 1 ? 'agent' : 'default';
            $rate = is_numeric($res[$data['type'].'_rate']) ? $res[$data['type'].'_rate'] : config('site.'.$t.'_'.$data['type'].'_rate');
            if ($rate) {
                $realmoney = $money*$rate/100;
                $charge_money = $money-$realmoney;
                $c_money = $money;
                $money = round($money+$charge_money,2);
            }else{
                $this->charge = false;
            }
        }

        // 订单随机金额
        if (is_numeric($res['random_b']) && $res['random_b'].'' > '0') {
            if ($money.'' >= $res['random_b'].'') {
                $random = explode('-', $res['random']);
                if (!isset($random[0]) || !isset($random[1])) $random = false;
                if (!is_numeric($random[0]) || !is_numeric($random[1])) $random = false;
                if ($random) {
                    if ($random[0].'' > '0.09' && $random[0].'' < '0.9') {
                        # 毛
                        $a = 0;
                        $b = mt_rand(10, 99);
                        $b = mt_rand(1, (int)(substr($random[1].'', -1).'0'));
                    }elseif ($random[0].'' < '0.1') {
                        # 分
                        $a = '0.0';
                        $b = mt_rand(1, (int)(substr($random[1].'', -1)));
                    }else{
                        $a = mt_rand($random[0], $random[1]);
                        $b = mt_rand(10, 99);
                    }
                    $random = (FLOAT)($a.'.'.$b);
                    $money = $interim = round($random+$money,2);
                }
            }
        }
        //
        $name = config('site.pay_name');
        $name = str_replace("{time}", time(), $name);
        $name = str_replace("{qq}", $res['qq'], $name);
        $name = str_replace("{rand}", rand(111,999), $name);

        $http = substr($this->request->domain(),0,7) == 'http://' ? 'http://' : 'https://';
        // 可用支付渠道
        $row_type = ['wxpay','qqpay','alipay'];
        $type_ok = [];
        foreach ($row_type as $k => $v) {
            $type_ok[$v] = true;
        }
        foreach ($row_type as $k => $v) {
            if (config('site.'.$v).'' !== '1') $type_ok[$v] = false;
            if ($res[$v] !== 1) $type_ok[$v] = false;
        }

        if($data['type'] !== 'wxpay' && $data['type'] !== 'qqpay' && $data['type'] !== 'alipay'){
            $c = ['wxpay'=>'微信支付','qqpay'=>'QQ钱包','alipay'=>'支付宝'];
            $form = '';
            $type = '';
            foreach ($type_ok as $k => $v) {
                if ($k && $v) {
                    $param = input($input);
                    $param['type'] = $k;
                    $params = ['pid' => 0, "type" => 0,"out_trade_no"=>0, "notify_url" => 0, "return_url" => 0, "out_trade_no" => 0, 'name' => 0, "money" => 0];
                    foreach ($params as $a => $b) {
                        if (!isset($param[$a])) {
                            $s = false;
                            break;
                        }else{
                            $params[$a] = $param[$a];
                        }
                    }
                    $obj = new \pay\Easy();
                    $data = $obj->submit2([
                        'id'=>$params['pid'],
                        'key'=>$user_key,
                        'money'=>$params['money'],
                        'name'=>$params['name'],
                        'apiurl'=>request()->domain().'/',
                        'notify_url'=>$params['notify_url'],
                        'return_url'=>$params['return_url'],
                        'type'=>$params['type'],
                        'trade_no'=>$params['out_trade_no'],
                    ]);
                    $form.=$data;
                    $type.='<a href="javascript:document.getElementById(\''.$k.'_submit\').click();" >'.$c[$k].'</a>&nbsp;';
                }
            }
            if ($form&&$type) {
                $this->html($type.$form);
            }else{
                $this->html('当前支付方式已关闭',$type_ok,$input,$user_key);
            }
        }

        // 验证当前渠道
        if (!$type_ok[$data['type']]) {
            $this->html('当前支付方式已关闭',$type_ok,$input,$user_key);
        }
        // 关键字
        $danger = explode('|', config('site.danger_list'));
        $danger = array_filter($danger);
        if ($danger) {
            foreach ($danger as $k => $v) {
                if (strpos($data['title'],$v) !== false) {
                    $this->html('该商品禁止出售！');
                }
            }
        }
        //
        if ($res[$data['type'].'_way']) {
            $ways = explode(',', $res[$data['type'].'_way']);
            if (!$ways) $this->html('商户通道状态不正常');
            $way_arr = [];
            foreach ($ways as $k => $v) {
                $r_way = $this->CommonPayWayModel->where(['id'=>$v])->find();
                if ($r_way) $way_arr[] = $r_way;
            }
            $ways = $way_arr;
            if (!$ways) $this->html('商户通道状态不正常');
            $last = $this->CommonPayOrderModel->where(['type'=>$data['type'],'uid'=>$res['id']])->order('id desc')->field('way')->limit(1)->select();
            $last = isset($last[0])?$last[0]:false;
            if (!$last) {
                $way = $ways[0];
            }else{
                foreach ($ways as $k => $v) {
                    if ($v['id'].'' == $last['way'].'') {
                        if (isset($ways[$k+1])) {
                            $r_way_c = $this->CommonPayWayModel->where(['id'=>$ways[$k+1]['id']])->find();
                            if ($r_way_c) $h_way = $r_way_c;
                        }
                    }
                }
                $way = isset($h_way) && $h_way ? $h_way : $ways[0];
            }
        }else{
            $ways = $this->CommonPayWayModel->where(['status'=>1,'type'=>$data['type']])->order('id asc')->select();
            $last = $this->CommonPayOrderModel->where(['type'=>$data['type']])->order('id desc')->field('way')->limit(1)->select();
            $last = isset($last[0])?$last[0]:false;
            if (!$ways) $this->html('当前支付维护！');
            if (!$last) {
                $way = $ways[0];
            }else{
                $way = $this->CommonPayWayModel->where(['status'=>1,'type'=>$data['type']])->where('id','>',$last['way'])->order('id asc')->limit(1)->select();
                if (isset($way[0])) {
                    $way = $way[0];
                }else{
                    $way = $ways[0];
                }
            }
        }
        //
        $config = json_decode($way['config'],true);
        if (!$config) $this->html('当前支付维护！');
        if ($config['type'] == 'easy') {
            $name = $data['title'];
        }

        if (isset($config['url'])) {
            if(preg_match("/^(http:\/\/|https:\/\/).*$/",$config['url'])){
                if (substr($config['url'], 0,7)=='http://') $h = true;
                if (substr($config['url'], 0,8)=='https://') $h = true;
            }
            if (!isset($h)) $config['url'] = 'http://'.$config['url'];
            $config['url'] = trim($config['url']);
            $config['url'] = trim($config['url'],'/');
        }
        if (isset($config['id'])) $config['id'] = trim($config['id']);
        if (isset($config['key'])) $config['key'] = trim($config['key']);

        if ($money.''>$way['max'].'') $this->html('金额过大！请分批付款');
        if ($money.''<$way['min'].'') $this->html('最低支付'.$way['min'].'元');
        $trade_no = date("YmdHis").rand(11111,99999);

        $verify_url_notify = $this->api_url.'/api/Pay/verify_notify';
        $yc_verify_url_notify = $this->api_url.'/api/Pay/yc_verify_notify';
        $verify_url_return = $this->api_url.'/api/Pay/verify_return';
        $verify_url_qqpay = $this->api_url.'/api/Pay/qqpay_notify';
        $verify_url_wxpay = $this->api_url.'/api/Pay/wxpay_notify';
        $verify_url_qqdo = $this->api_url.'/api/Pay/qqdo_notify';
        if ($config['type'] == 'mayi' || $config['type'] == 'hz') $verify_url_return = $http.$this->api_url.'/api/Pay/verify_return/out_trade_no/'.$trade_no;
        // 保存订单
        $validate_outTradeNo = $this->CommonPayOrderModel->where(['out_trade_no'=>$data['out_trade_no'],'status'=>1])->find();
        if ($validate_outTradeNo) {
            if ($validate_outTradeNo['uid'] == $res['id']) {
                return redirect($validate_outTradeNo['return_url_b']);
                exit();
            }else{
                $this->html('订单重复');
            }
        }
            $this->CommonPayOrderModel->save([
                'trade_no'=>$trade_no,
                'out_trade_no'=>$data['out_trade_no'],
                'notify_url'=>$data['notify_url'],
                'return_url'=>$data['return_url'],
                'type'=>$data['type'],
                'type_b'=>$config['type'],
                'uid'=>$res['id'],
                'title'=>$data['title'],
                'money'=>$money,
                'realmoney'=>($this->charge?$c_money:0),
                'config'=>'',
                'charge'=>($this->charge?1:0),
                'domain'=>parse_url($data['return_url'])['host'],
                'ip'=>$this->request->ip(),
                'status'=>0,
                'freeze'=>0,
                'rate'=>($this->charge?$rate:100),
                'way'=>$way['id'],
                'buyer'=>$name,
                'createtime'=>time(),
                'updatetime'=>0,
            ]);
            $orderId = $this->CommonPayOrderModel->id;
        // 发起支付
        if ($config['type'] !== 'auth') {
            if ($config['type'] == 'easy') {
                $arr = [
                    'id' => $config['id'], 
                    'key' => $config['key'], 
                    'apiurl' => $config['url'].'/',
                    'money' => $money, 
                    'name' => $name, 
                    'type' => $data['type'], 
                    'notify_url' => $verify_url_notify, 
                    'return_url' => $verify_url_return, 
                    'trade_no' => $trade_no
                ];
                $easy_html = EasyPay($arr);
                echo $easy_html;
                exit();
            }elseif ($config['type'] == 'mayi') {
                $bankcode = $this->request->isMobile() ? $config['wap_number'] : $config['number'];
                $native = array(
                    "pay_memberid" => $config['id'],
                    "pay_orderid" => $trade_no,
                    "pay_amount" => $money,
                    "pay_applydate" => date("Y-m-d H:i:s"),
                    "pay_bankcode" => $bankcode,
                    "pay_notifyurl" => $verify_url_notify,
                    "pay_callbackurl" => $verify_url_return,
                );
                ksort($native);
                $md5str = "";
                foreach ($native as $key => $val) {
                    $md5str = $md5str . $key . "=" . $val . "&";
                }
                //echo($md5str . "key=" . $Md5key);
                $sign = strtoupper(md5($md5str . "key=" . $config['key']));
                $native["pay_md5sign"] = $sign;
                $native['pay_productname']=$name;
                $native['pay_attach']=$name;
                return view('mayipay', [
                    'native'  => $native,
                    'url'  => $config['url'],
                ]);
            }elseif($config['type'] == 'ppt'){
            	if($data['type'] == 'wxpay'){
            		$code_url = $this->api_url.'/api/Pay/ppt?trade_no='.$trade_no;
            		
					$url = file_get_contents('https://sohu.gg/api/?key=Biex1aiRX0AQ&url='.urlencode($code_url));
					if($url) $code_url = $url;
            		return view((request()->isMobile() ? 'wxapppay' : 'wxpay'), [
	                      'money'  => $money,
	                      'title'  => $name,
	                      'name'=>$name,
	                      'trade_no'  => $trade_no,
	                      'code_url'  =>$code_url,
	                      'url'  =>$code_url,
	                  ]);
            	}
            	$reqestdata = array(
				    'inst_no' => $config['id'], //机构号
				    'mch_no' => $config['mchid'],//商户号
				    'pay_trace_no' => $trade_no,//请求流水号
				    'pay_type' => $data['type'] == 'alipay'?'300':'400',
				    'pay_time' => date('YmdHis',time()),
				    'total_amount' => $money * 100,//订单总金额
				    'notify_url' => $this->api_url.'/api/Pay/ppt_notify',
				    'order_body' => $name,
				);
				if($config['mdh']){
					$reqestdata['shop_no'] = $config['mdh'];
				}
				
					
				
			
				$makesign = function ($paras, $key)
				{
					$array_sort = function ($array)
					{
					    ksort($array);                                                //按照key值升序排列数组
					    return $array;
					};
					$create_linkstring = function ($array)
					{
					    $str = "";
					    foreach ($array as $key => $val) {
					        ;
					        //键值为空的参数不参与排序，键名为key的参数不参与排序
					        if ($key != "sign") {
					            $str .= $key . "=" . $val . "&";
					        }
					    }
					    $str = trim($str, "&");
					    return $str;                                                //返回参数
					};
					$sign = function ($prestr, $sign_type)
					{
					    $sign = '';
					    if ($sign_type == 'MD5') {
					        $sign = md5($prestr);                                    //MD5加密
					    } elseif ($sign_type == 'DSA') {
					        //DSA 签名方法待后续开发
					        die("DSA 签名方法待后续开发，请先使用MD5签名方式");
					    } elseif ($sign_type == "") {
					        die("sign_type为空，请设置sign_type");
					    } else {
					        die("暂不支持" . $sign_type . "类型的签名方式");
					    }
					    return strtolower($sign);                                    //返回参数并小写
					};
				//        $sort_array = $this->array_sort(array_filter($paras));                //删除数组中的空值并排序
				    $sort_array = $array_sort($paras);
				    $prestr = $create_linkstring($sort_array);                    //把数组所有元素，按照“参数=参数值”的模式用“&”字符拼接成字符串
				    $prestr = $prestr . "&key=" . $key;                                        //把拼接后的字符串再与安全校验码直接连接起来
				//        \Think\Log::record('prestr：' . $prestr);
				    $mysgin = $sign($prestr, 'MD5');                //把最终的字符串签名，获得签名结果
				    return $mysgin;
				};
			
				//3.生成签名
				$buidSign = $makesign($reqestdata, $config['key']);
				$reqestdata['sign'] = $buidSign;
				$url = "http://open.bgp.payplat.cn:88/gopay/v3/prepay";
				
				$post_json = function ($url, $post)
				{
				    $ch = curl_init();
				    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
				    curl_setopt($ch, CURLOPT_URL, $url);
				    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
				    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
				    curl_setopt($ch, CURLOPT_HEADER, false);
				    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				    curl_setopt($ch, CURLOPT_POST, 1);
				    curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
				    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
				    $s = curl_exec($ch);
				    curl_close($ch);
				    return $s;
				};
				$respsonData = $post_json($url, json_encode($reqestdata)); //发送请求
				
				//6.获取数据
				$respsonData = json_decode($respsonData, true);
				if ($respsonData['return_code'] != 'SUCCESS' || $respsonData['result_code'] != 'PAY_SUCCESS') {
				    $error_message = "错误代码：" . $respsonData['result_code'] . " 错误描述：" . $respsonData['return_msg'] . " 错误信息" . $respsonData['return_code'];
				    exit($error_message);
				}
				$code_url = $respsonData['qrcode'];
				if($data['type'] == 'alipay'){
					$view = $this->request->isMobile()?'qf_ali_wap':'qf_ali_pc';
				}else{
					$view = request()->isMobile()?'wxapppay':'wxpay';
				}
            	return view($view, [
                      'money'  => $money,
                      'name'  => $name,
                      'title'  => $name,
                      'trade_no'  => $trade_no,
                      'code_url'  =>$code_url,
                      'url'  => $code_url
                  ]);
                  
                  
            }elseif ($config['type'] == 'hz') {
                $version='1.0';
                $customerid=$config['id'];
                $userkey=$config['key'];
                $sdorderno=$trade_no;
                $total_fee=number_format($money,2,'.','');
                if ($data['type'] == 'wxpay') {
                    $paytype = 'weixin';
                }else{
                    $paytype = $this->request->isMobile() ? 'alipaywap' : 'alipay';
                }
                $notifyurl=$verify_url_notify;
                $returnurl=$verify_url_return;
                $sign=md5('version='.$version.'&customerid='.$customerid.'&total_fee='.$total_fee.'&sdorderno='.$sdorderno.'&notifyurl='.$notifyurl.'&returnurl='.$returnurl.'&'.$userkey);
                $html = '
                    <!doctype html>
                    <html>
                    <head>
                        <meta charset="utf8">
                        <title>正在转到付款页</title>
                    </head>
                    <body onLoad="document.pay.submit()">
                        <form name="pay" action="'.$config['url'].'" method="get">
                            <input type="hidden" name="version" value="'.$version.'">
                            <input type="hidden" name="customerid" value="'.$customerid.'">
                            <input type="hidden" name="sdorderno" value="'.$sdorderno.'">
                            <input type="hidden" name="total_fee" value="'.$total_fee.'">
                            <input type="hidden" name="paytype" value="'.$paytype.'">
                            <input type="hidden" name="notifyurl" value="'.$notifyurl.'">
                            <input type="hidden" name="returnurl" value="'.$returnurl.'">
                            <input type="hidden" name="remark" value="">
                            <input type="hidden" name="bankcode" value="ICBC">
                            <input type="hidden" name="sign" value="'.$sign.'">
                            <input type="hidden" name="get_code" value="0">
                        </form>
                    </body>
                    </html>
                ';
                exit($html);
            }elseif ($config['type'] == 'xw') {
            	
            	if(request()->isMobile()){
                      cache($trade_no.'xw',true,3600);
                      $code_url = $this->api_url.'/api/Pay/xw_jsapi?trade_no='.$trade_no;
                      $url = file_get_contents('https://sohu.gg/api/?key=Biex1aiRX0AQ&url='.urlencode($code_url));
						if($url) $code_url = $url;
                      return view('wxapppay', [
                          'url'  => $code_url,
                          'money'  => $money,
                          'title'  => $name,
                          'trade_no'  => $trade_no,
                      ]);
                  }
                  $url = rtrim($config['url'],'/').'/api/payment';
                  $param = [
                      'appid'=> $config['id'],
                      'name' => $name,
                      'type' => request()->isMobile()?'jsapi':'native',
                      'money' => $money,
                      'out_trade_no' => $trade_no,
                      'notify_url' => $this->api_url.'/api/Pay/xw_notify',
                      'mchid'=> trim($config['mchid']),
                  ];
                  $sign = '';
                  ksort($param);
                  foreach ($param as $k => $v) {
                      if($v) $sign .= $k . '=' . $v . '&';
                  }

                  $param['sign'] = md5(rtrim($sign, '&') . $config['key']);



                  $c = getCurl(['url'=>$url,'param'=>$param,'type'=>'post']);
                  $c= json_decode($c,true);
                  if(isset($c['data']['code_url'])){
                      return view('wxpay', [
                          'money'  => $money,
                          'title'  => $name,
                          'trade_no'  => $trade_no,
                          'code_url'  => $c['data']['code_url'],
                      ]);
                  }else{
                      $this->html('下单失败');
                  }
                  
                  
                  
                  
                  
                  
                  
            	$url = 'http://fcypay.cn/api/payment';
            	$param = [
				    'appid'=> $config['id'],
				    'name' => $name,
				    'type' => $data['type'] == 'wxpay'?'cashier':'alipay',
				    'money' => $money,
				    'out_trade_no' => $trade_no,
				    'notify_url' => $this->api_url.'/api/Pay/xw_notify',
				    'return_url' => $this->api_url.'/api/Pay/xw_return',
				    'mchid'=> trim($config['url'],'http://'),
				];
				$sign = '';
				ksort($param);
				foreach ($param as $k => $v) {
				    if($v) $sign .= $k . '=' . $v . '&';
				}
				
				$param['sign'] = md5(rtrim($sign, '&') . $config['key']);
				
				$sHtml = "<form id='aaa' name='aaa' action='".$url ."' method='POST'>";
				foreach ($param as $key => $val){
				    $sHtml.= "<input type='hidden' name='".$key."' value='".$val."'/>";
				}
				$sHtml = $sHtml."<input type='submit' id='aaa_submit' value='aaa'></form><script>document.forms['aaa'].submit();</script>";
				
				exit($sHtml);
            }elseif ($config['type'] == 'adapay') {
            	include_once  EXTEND_PATH. "/adapay/AdapaySdk/init.php";
				\AdaPay\AdaPay::init([
					'api_key_live'=>$config['api_key_live'],
					'api_key_test'=>$config['api_key_test'],
					'rsa_private_key'=>$config['rsa_private_key'],
				], "live");
            	include_once  EXTEND_PATH. "/adapay/AdapaySdk/Payment.php";
				$payment = new \AdaPaySdk\Payment();
				$payment_params = array(
				    'app_id'=> $config['id'],
				    'order_no'=> $trade_no,
				    'pay_channel'=> request()->isMobile()?$config['wap']:$config['pc'],
				    'time_expire'=> '20200101000000',
				    'pay_amt'=>number_format($money,2),
				    'goods_title'=> $name,
				    'goods_desc'=> $name,
				    'description'=> $name,
				    'notify_url'=>$this->api_url.'/api/Pay/adapay'
				);
				
				$payment->create($payment_params);
				
				$json = json_decode($payment->result[1],true);
				$json = json_decode($json['data'],true);
				if(!isset($json['expend']['pay_info'])) exit();
				$url = $json['expend']['pay_info'];
				return view('ycalipay', [
                                'code_url'  => $url,
                                'trade_no'  => $trade_no,
                                'money'  => $money,
                                'name'  => $name,
                            ]);
            }elseif ($config['type'] == 'yc') {
                config('ycpay_url',$config['url']);
                if(isset($config['appid'])&&$config['appid']) config('ycpay_appid',$config['appid']);
                config('ycpay_id',$config['id']);
                config('ycpay_key',$config['key']);
                if(isset($config['appsecret'])&&$config['appsecret']) config('ycpay_appsecret',$config['appsecret']);
                switch ($data['type']) {
                    case 'alipay':
                        if(session($trade_no.'_ycalipay')){
                            $result = session($trade_no.'_ycalipay');
                        }else{
                            $notify = new \pay\uline\UlineNativePay();
                            $input = new \pay\uline\UlineUnifiedOrder();
                            $input->SetBody($name);
                            $input->SetOut_trade_no($trade_no);
                            $input->SetTotal_fee($money*100);
                            $input->SetSpbill_create_ip($this->request->ip());
                            $input->SetNotify_url($yc_verify_url_notify);
                            $input->SetPayment_code("ALI_OFFLINE_NATIVE");
                            $result = $notify->GetAlipayUrl($input);
                            session($trade_no.'_ycalipay',$result);
                        }
                        if(isset($result["result_code"]) && $result["result_code"]=='SUCCESS'){
                            $code_url=$result['qr_code'];
                            return view('ycalipay', [
                                'code_url'  => $code_url,
                                'trade_no'  => $trade_no,
                                'money'  => $money,
                                'name'  => $name,
                            ]);
                        }else{
                            $this->html('支付宝支付下单失败！');
                        }
                        break;

                    case 'qqpay':
                        if(session($trade_no.'_ycqqpay')){
                            $result = session($trade_no.'_ycqqpay');
                        }else{
                            $notify = new \pay\uline\UlineNativePay();
                            $input = new \pay\uline\UlineUnifiedOrder();
                            $input->SetBody($name);
                            $input->SetOut_trade_no($trade_no);
                            $input->SetTotal_fee($money*100);
                            $input->SetSpbill_create_ip($this->request->ip());
                            $input->SetNotify_url($yc_verify_url_notify);
                            $input->SetTrade_type("NATIVE");
                            $input->SetPayment_code("QQ_OFFLINE_NATIVE");
                            $result = $notify->GetQqpayUrl($input);
                            session($trade_no.'_ycqqpay',$result);
                        }
                        if(isset($result["result_code"]) && $result["result_code"]=='SUCCESS'){
                            $code_url=$result['code_url'];
                          	$code_url = 'https://myun.tenpay.com/mqq/pay/qrcode.html?_wv=1027&_bid=2183&t='.$result['prepay_id'];

                            if(isset($_SERVER['HTTP_USER_AGENT']) && strpos($_SERVER['HTTP_USER_AGENT'], 'QQ/')!==false){
                                exit("<script>window.location.href='{$code_url}';</script>");
                            }else{
                                return view('qqpay', [
                                    'money'  => $money,
                                    'title'  => $name,
                                    'trade_no'  => $trade_no,
                                    'code_url'  => $code_url,
                                ]);
                            }
                        }else{
                            $this->html('QQ钱包支付下单失败！');
                        }
                        break;

                    default:
                        $this->html('支付类型出错');
                        break;
                }
                exit('sb');
            }elseif ($config['type'] == 'qqdo') {
                list($t1, $t2) = explode(' ', microtime());
                $mtime = (float)sprintf('%.0f',(floatval($t1)+floatval($t2))*1000);
                if(strpos($_SERVER['HTTP_USER_AGENT'], 'iPhone')||strpos($_SERVER['HTTP_USER_AGENT'], 'iPad')){
                    $device = 'IOS';
                }else if(strpos($_SERVER['HTTP_USER_AGENT'], 'Android')){
                    $device = 'Android';
                }else{
                    $device = 'PC';
                }
                list($t1, $t2) = explode(' ', microtime());
                $time = (float)sprintf('%.0f',(floatval($t1)+floatval($t2))*1000);
                $param = [
                    'userid'=>$config['id'],
                    'time'=>$time,
                    'plat'=>'QQ',
                    'paycode'=>'QQPC',
                    'amount'=>(int)($money*100),
                    'billno'=>$trade_no,
                    'paytitle'=>$trade_no,
                    'payremark'=>$trade_no,
                    'redirecturl'=>$verify_url_qqdo,
                    'notifyurl'=>$verify_url_qqdo,
                    'device'=>$device,
                    'payip'=>$this->request->ip(),
                    'returntype'=>'Api',
                ];
                ksort($param);
                $a = '';
                foreach ($param as $k => $v) {
                    $a.=$k.'='.$v.'&';
                }
                $sign = md5($a.'userkey='.$config['key']);
                $param['sign'] = $sign;
                $param = http_build_query($param);
                $url = $config['url'];
                if(preg_match("/^(http:\/\/|https:\/\/).*$/",$url)){
                    if (substr($url, 0,7)=='http://') $h = true;
                    if (substr($url, 0,8)=='https://') $h = true;
                }
                if (!isset($h)) $url = 'http://'.$url;
                $url = trim($url);
                $url = trim($url,'/');
                $url = $url.'/';
                $curl_c = getCurl(['type'=>'post','url'=>$url.'PayOrder/Send','param'=>$param]);
                $json = json_decode($curl_c,true);
                if (isset($json['resmodel']['url'])) {
                    $code_url = $json['resmodel']['url'];
                    if(strpos($_SERVER['HTTP_USER_AGENT'], 'QQ/')!==false){
                        return redirect($code_url);
                    }
                    return view('qqpay', [
                        'money'  => $money,
                        'title'  => $data['title'],
                        'trade_no'  => $trade_no,
                        'code_url'  => $code_url,
                    ]);
                }else{
                    $this->html('下单失败');
                }
            }else{
                exit();
            }
        }
        switch ($data['type']) {
            case 'alipay':
                $service = $this->request->isMobile() ? "alipay.wap.create.direct.pay.by.user" : "create_direct_pay_by_user";
                $parameter = array(
                    "service" => $service,
                    "partner" => $config['id'],
                    "seller_id" => $config['id'],
                    "payment_type"  => "1",
                    "notify_url"    => $verify_url_notify,
                    "return_url"    => $verify_url_return,
                    "out_trade_no"  => $trade_no,
                    "subject"   => $name,
                    "total_fee" => $money,
                    "_input_charset"    => strtolower('utf-8')
                );
                if ($this->request->isMobile()) $parameter['app_pay'] = "Y";
                $alipay_config['partner'] = $config['id'];
                $alipay_config['seller_email'] = $config['email'];
                $alipay_config['key'] = $config['key'];
                $alipay_config['sign_type'] = strtoupper('MD5');
                $alipay_config['input_charset'] = strtolower('utf-8');
                $alipay_config['cacert'] = '\\cacert.pem';
                $alipay_config['transport'] = $http;
                $submit = new \pay\Alipay($alipay_config);
                $html_text = $submit->buildRequestForm($parameter,"get","正在跳转");
                echo $html_text;
                exit();
                break;

            case 'qqpay':
                $params = [];
                $params["out_trade_no"] = $trade_no;
                $params["body"] = $name;
                $params["fee_type"] = "CNY";
                $params["notify_url"] = $verify_url_qqpay;
                $params["spbill_create_ip"] = $this->request->ip();
                $params["total_fee"] = $money*100;
                $params["trade_type"] = "NATIVE";
                $obj = new \pay\Qpay('https://qpay.qq.com/cgi-bin/pay/qpay_unified_order.cgi', null, 10);
                $ret = $obj->reqQpay($params,$config['mch_id'],$config['mch_key']);
                $result = $obj->xmlToArray($ret);
                if($result['return_code']=='SUCCESS' && $result['result_code']=='SUCCESS'){
                    $code_url = $result['code_url'];
                  	$code_url = 'https://myun.tenpay.com/mqq/pay/qrcode.html?_wv=1027&_bid=2183&t='.$result['prepay_id'];

                }else{
                    $this->html('QQ钱包支付下单失败！请重试');
                }
                if(strpos($_SERVER['HTTP_USER_AGENT'], 'QQ/')!==false){
                    return redirect($code_url);
                }
                return view('qqpay', [
                    'money'  => $money,
                    'title'  => $params["body"],
                    'trade_no'  => $trade_no,
                    'code_url'  => $code_url,
                ]);
                break;
            
            case 'wxpay':
                config('wxpay_appid',$config['app_id']);
                config('wxpay_mchid',$config['mch_id']);
                config('wxpay_key',$config['mch_key']);
                config('wxpay_appsecret',$config['app_secret']);
                $wxpay_config = [
                    'wxpay_appid'=>config("wxpay_appid"),
                    'wxpay_mchid'=>config("wxpay_mchid"),
                    'wxpay_key'=>config("wxpay_key"),
                    'wxpay_appsecret'=>config("wxpay_appsecret"),
                ];
                if(strpos($_SERVER['HTTP_USER_AGENT'], 'MicroMessenger')!==false){
                    $jspay = $this->jspay($trade_no,$money,$verify_url_wxpay,$name);
                    if (!$jspay['code']) {
                        $this->html($jspay['msg']);
                    }
                    return view('wxjspay', [
                        'jsApiParameters'  => $jspay['data'],
                        'trade_no'  => $trade_no,
                        'money'  => $money,
                    ]);
                }else{
                    $h5 = $config['h5'] == '1' ? true : false;
                    $iswx = $this->request->isMobile() ? true : false;
                    if ($iswx && !$h5) {
                        $href_url = $this->request->domain().'/api/Pay/wxapppay?trade_no='.$trade_no;
                        $url = 'http://api.t.sina.com.cn/short_url/shorten.json?source=3271760578&url_long='.$href_url;
                        $json = getCurl(['url'=>$url,'type'=>'get']);
                        $json = json_decode($json,true);
                        if (isset($json[0]['url_short'])) {
                            $href_url = $json[0]['url_short'];
                        }
                        return view('wxapppay', [
                            'url'  => $href_url,
                            'money'  => $money,
                            'title'  => $name,
                            'trade_no'  => $trade_no,
                        ]);
                    }
                    $notify = new \pay\wx\NativePay();
                    $input = new \pay\wx\WxPayUnifiedOrder();
                    $input->SetBody($name);
                    $input->SetOut_trade_no($trade_no);
                    $input->SetTotal_fee($money*100);
                    $input->SetSpbill_create_ip($this->request->ip());
                    $input->SetTime_start(date("YmdHis"));
                    $input->SetTime_expire(date("YmdHis", time() + 600));
                    $input->SetNotify_url($verify_url_wxpay);
                    if ($h5 && $iswx) {
                        $input->SetTrade_type("MWEB");
                    }else{
                        $input->SetTrade_type("NATIVE");
                    }
                    $result = $notify->GetPayUrl($input);
                    if ($h5 && $iswx) {
                        if($result["result_code"]=='SUCCESS'){
                            $redirect_url=$this->api_url.'/api/Pay/wxh5?trade_no='.$trade_no;
                            $url=$result['mweb_url'].'&redirect_url='.urlencode($redirect_url);
                            exit("<script>window.location.replace('{$url}');</script>");
                        }else{
                            $this->html('微信支付下单失败！');
                        }
                    }else{
                        if(isset($result['code_url']) && $result['code_url']){
                            $code_url=$result['code_url'];
                        }else{
                            $this->html('微信支付下单失败！');
                        }
                    }
                    return view('wxpay', [
                        'money'  => $money,
                        'title'  => $name,
                        'trade_no'  => $trade_no,
                        'code_url'  => $code_url,
                    ]);
                }
                break;
            
            default:
                $this->html('支付类型出错');
                break;
        }
    }
    
    public function ppt(){
    	
    	$trade_no = input('get.trade_no');
        $res = $this->CommonPayOrderModel->where(['trade_no'=>$trade_no])->find();
        if (!$res || $res['type'] !== 'wxpay')$this->html('订单不存在');
        $way = $this->CommonPayWayModel->where(['id'=>$res['way']])->find();
        if (!$way) $this->html('订单失效！');
        $config = json_decode($way['config'],true);
        if (!$config) $this->html('订单失效！');
        if(!input('openid')){
        	$reqestdata = array(
			    'inst_no' => $config['id'], //机构号
			    'mch_no' => $config['mchid'],//商户号
			    'redirect_uri' => request()->domain().'/api/Pay/ppt?trade_no='.$trade_no,//商户号
			);
			ksort($reqestdata);
			$str = "";
		    foreach ($reqestdata as $key => $val) {
		        ;
		        //键值为空的参数不参与排序，键名为key的参数不参与排序
		        if ($key != "sign") {
		            $str .= $key . "=" . $val . "&";
		        }
		    }
		    $str = trim($str, "&");
		    $prestr = md5($str . "&key=" . $config['key']);
		    $url = 'http://open.bgp.payplat.cn:88/gopay/jsapi/getauth2?inst_no='.$reqestdata['inst_no'].'&mch_no='.$reqestdata['mch_no'].'&redirect_uri='.urlencode($reqestdata['redirect_uri']).'&sign='.$prestr;
			return redirect($url);
        }else{
        	if(cache($trade_no.'ppt')){
        		$respsonData = cache($trade_no.'ppt');
        		
        	}else{
       
        
    	$reqestdata = array(
				    'inst_no' => $config['id'], //机构号
				    'mch_no' => $config['mchid'],//商户号
				    'pay_trace_no' => $trade_no,//请求流水号
				    'pay_type' => '400',
				    'pay_time' => date('YmdHis',time()),
				    'total_amount' => $res['money'] * 100,//订单总金额
				    'open_id'=>input('openid'),
				    'notify_url' => request()->domain().'/api/Pay/ppt_notify',
				    'order_body' => $res['buyer'],
				);
				if($config['mdh']){
					$reqestdata['shop_no'] = $config['mdh'];
				}
				
					
				
			
				$makesign = function ($paras, $key)
				{
					$array_sort = function ($array)
					{
					    ksort($array);                                                //按照key值升序排列数组
					    return $array;
					};
					$create_linkstring = function ($array)
					{
					    $str = "";
					    foreach ($array as $key => $val) {
					        ;
					        //键值为空的参数不参与排序，键名为key的参数不参与排序
					        if ($key != "sign") {
					            $str .= $key . "=" . $val . "&";
					        }
					    }
					    $str = trim($str, "&");
					    return $str;                                                //返回参数
					};
					$sign = function ($prestr, $sign_type)
					{
					    $sign = '';
					    if ($sign_type == 'MD5') {
					        $sign = md5($prestr);                                    //MD5加密
					    } elseif ($sign_type == 'DSA') {
					        //DSA 签名方法待后续开发
					        die("DSA 签名方法待后续开发，请先使用MD5签名方式");
					    } elseif ($sign_type == "") {
					        die("sign_type为空，请设置sign_type");
					    } else {
					        die("暂不支持" . $sign_type . "类型的签名方式");
					    }
					    return strtolower($sign);                                    //返回参数并小写
					};
				//        $sort_array = $this->array_sort(array_filter($paras));                //删除数组中的空值并排序
				    $sort_array = $array_sort($paras);
				    $prestr = $create_linkstring($sort_array);                    //把数组所有元素，按照“参数=参数值”的模式用“&”字符拼接成字符串
				    $prestr = $prestr . "&key=" . $key;                                        //把拼接后的字符串再与安全校验码直接连接起来
				//        \Think\Log::record('prestr：' . $prestr);
				    $mysgin = $sign($prestr, 'MD5');                //把最终的字符串签名，获得签名结果
				    return $mysgin;
				};
			
				//3.生成签名
				$buidSign = $makesign($reqestdata, $config['key']);
				$reqestdata['sign'] = $buidSign;
				$url = "http://open.bgp.payplat.cn:88/gopay/v3/jspay";
				
				$post_json = function ($url, $post)
				{
				    $ch = curl_init();
				    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
				    curl_setopt($ch, CURLOPT_URL, $url);
				    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
				    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
				    curl_setopt($ch, CURLOPT_HEADER, false);
				    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				    curl_setopt($ch, CURLOPT_POST, 1);
				    curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
				    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
				    $s = curl_exec($ch);
				    curl_close($ch);
				    return $s;
				};
				$respsonData = $post_json($url, json_encode($reqestdata)); //发送请求
				
				//6.获取数据
				$respsonData = json_decode($respsonData, true);
				if ($respsonData['return_code'] != 'SUCCESS' || $respsonData['result_code'] != 'PAY_SUCCESS') {
				    $error_message = "错误代码：" . $respsonData['result_code'] . " 错误描述：" . $respsonData['return_msg'] . " 错误信息" . $respsonData['return_code'];
				    exit($error_message);
				}
				
				cache($trade_no.'ppt',$respsonData,3600);
        }
				
				return view('wxjspay', [
            'jsApiParameters'  => json_encode([
            	'appId'=>$respsonData['appId'],
            	'timeStamp'=>$respsonData['timeStamp'],
            	'nonceStr'=>$respsonData['nonceStr'],
            	'package'=>$respsonData['packages'],
            	'signType'=>$respsonData['signType'],
            	'paySign'=>$respsonData['paySign'],
            	]),
            'trade_no'  => $trade_no,
        ]);
				
        }
    }
    
    public function ppt_notify(){
    	$makesign = function ($paras, $key)
		{
			$array_sort = function ($array)
			{
			    ksort($array);                                                //按照key值升序排列数组
			    return $array;
			};
			$create_linkstring = function ($array)
			{
			    $str = "";
			    foreach ($array as $key => $val) {
			        ;
			        //键值为空的参数不参与排序，键名为key的参数不参与排序
			        if ($key != "sign") {
			            $str .= $key . "=" . $val . "&";
			        }
			    }
			    $str = trim($str, "&");
			    return $str;                                                //返回参数
			};
			$sign = function ($prestr, $sign_type)
			{
			    $sign = '';
			    if ($sign_type == 'MD5') {
			        $sign = md5($prestr);                                    //MD5加密
			    } elseif ($sign_type == 'DSA') {
			        //DSA 签名方法待后续开发
			        die("DSA 签名方法待后续开发，请先使用MD5签名方式");
			    } elseif ($sign_type == "") {
			        die("sign_type为空，请设置sign_type");
			    } else {
			        die("暂不支持" . $sign_type . "类型的签名方式");
			    }
			    return strtolower($sign);                                    //返回参数并小写
			};
		//        $sort_array = $this->array_sort(array_filter($paras));                //删除数组中的空值并排序
		    $sort_array = $array_sort($paras);
		    $prestr = $create_linkstring($sort_array);                    //把数组所有元素，按照“参数=参数值”的模式用“&”字符拼接成字符串
		    $prestr = $prestr . "&key=" . $key;                                        //把拼接后的字符串再与安全校验码直接连接起来
		//        \Think\Log::record('prestr：' . $prestr);
		    $mysgin = $sign($prestr, 'MD5');                //把最终的字符串签名，获得签名结果
		    return $mysgin;
		};
		$data = input('post.');
		if(!$data)  {
    		$data = file_get_contents("php://input");
    		$data = json_decode($data,true);
    	}
    	
    	 if (!isset($data['pay_trace_no']) || !$data['pay_trace_no']) $this->html('支付验证失败！');
        $res = $this->CommonPayOrderModel->where(['trade_no'=>$data['pay_trace_no']])->find();
        if (!$res) $this->html('订单不存在！');
        if ($res['status'] == 1) {
            exit('success');
        }
        $way = $this->CommonPayWayModel->where(['id'=>$res['way']])->find();
        if (!$way) $this->html('订单失效！');
        $config = json_decode($way['config'],true);
        if (!$config) $this->html('订单失效！');
        
		$buidSign = $makesign($data, $config['key']);
		if($buidSign == $data['sign']){
			$data = orderEnd($res['id'],input('get.'),input('post.'),NULL);
            if (!$data['code']) exit(8);
            echo "success";
		}
    	
    }

    public function qqdo_notify(){
        if ($this->request->isPost()) {
            $get = $_POST;
            if (!isset($_POST['billno'])) exit(1);
            if (!isset($_POST['sign'])) exit(2);
            $res = $this->CommonPayOrderModel->where(['trade_no'=>$this->request->post('billno')])->find();
            if (!$res) exit(3);
            if ($res['status'] == 1) exit('notify_ok');
            $way = $this->CommonPayWayModel->where(['id'=>$res['way']])->find();
            if (!$way) exit(4);
            $config = json_decode($way['config'],true);
            if (!$config) exit(5);
            $arr = [];
            foreach ($get as $k => $v) {
                if ($k !== 'sign') $arr[$k] =$v;
            }
            if (!$arr) exit(6);
            ksort($arr);
            $arr = http_build_query($arr);
            $sign = $arr.'&userkey='.$config['key'];
            if (md5($sign) !== $this->request->post('sign')) exit(7);
            $data = orderEnd($res['id'],input('get.'),input('post.'),NULL);
            if (!$data['code']) exit(8);
            echo "notify_ok";
        }
    }
    
    public function adapay(){
    	$data = input();
    	if(!$data)  {
    		$data = file_get_contents("php://input");
    		$data = json_decode($data,true);
    	}
    	$trade_no = json_decode($data['data'],true)['order_no'];
    	$id = json_decode($data['data'],true)['id'];
    	$res = $this->CommonPayOrderModel->where(['trade_no'=>$trade_no])->find();
        if (!$res) exit();
        if ($res['status'] == 1) {
            exit();
        }
        $way = $this->CommonPayWayModel->where(['id'=>$res['way']])->find();
        if (!$way) $this->html('订单失效！');
        $config = json_decode($way['config'],true);
        if (!$config) $this->html('订单失效！');
        
        include_once  EXTEND_PATH. "/adapay/AdapaySdk/init.php";
		\AdaPay\AdaPay::init([
			'api_key_live'=>$config['api_key_live'],
			'api_key_test'=>$config['api_key_test'],
			'rsa_private_key'=>$config['rsa_private_key'],
		], "live");
    	include_once  EXTEND_PATH. "/adapay/AdapaySdk/Payment.php";
		$payment = new \AdaPaySdk\Payment();
		$payment->orderQuery(['payment_id'=> $id]);
	$json  = json_decode($payment->result[1],true);
	$json = json_decode($json['data'],true);
		if($json['status'] == 'succeeded' && (float)$json['pay_amt'] == (float)$res['money']){
			$data = orderEnd($res['id'],input('get.'),input('post.'),NULL);
		}
    }
    
    public function xw_jsapi(){
        $trade_no = input('get.trade_no/s');
        if(!cache($trade_no.'xw')) exit();
        $res = $this->CommonPayOrderModel->where(['trade_no'=>$trade_no])->find();
        $way = $this->CommonPayWayModel->where(['id'=>$res['way']])->find();
        if (!$way) $this->html('订单失效！');
        $config = json_decode($way['config'],true);
        if (!$config) $this->html('订单失效！');
        if ($res['type'] !== 'wxpay') $this->html('一边去');
        if ($res['status'] !== 0) $this->html('该订单已完成支付！');
        if(!input("get.openid")){
            $param = [
                'appid'=>$config['id'],
                'mchid'=>$config['mchid'],
                'redirect_url'=>urlencode($this->api_url.'/api/Pay/xw_jsapi?trade_no='.$trade_no)
            ];
            $key = $config['key'];
            $url = rtrim($config['url'],'/').'/api/openid';
            ksort($param);
            $sign = '';
            foreach ($param as $k => $v) {
                $sign.=$k.'='.$v.'&';
            }
            $sign = trim($sign,'&');
            $sign = md5($sign.$key);
            $url = $url.'?appid='.$param['appid'].'&redirect_url='.$param['redirect_url'].'&sign='.$sign.'&mchid='.$param['mchid'];
            return redirect($url);
        }else{
            $url = rtrim($config['url'],'/').'/api/payment';
            $param = [
                'appid'=> $config['id'],
                'name' => $res['buyer'],
                'type' => 'jsapi',
                'money' => $res['money'],
                'out_trade_no' => $trade_no,
                'notify_url' => $this->api_url.'/api/Pay/xw_notify',
                'mchid'=> ($config['mchid']),
                'openid'=> (input("get.openid/s")),
            ];
            $sign = '';
            ksort($param);
            foreach ($param as $k => $v) {
                if($v) $sign .= $k . '=' . $v . '&';
            }
            
            $param['sign'] = md5(rtrim($sign, '&') . $config['key']);
            $c = getCurl(['url'=>$url,'param'=>$param,'type'=>'post']);
            $c= json_decode($c,true);
            if(isset($c['data']['packge'])){
                return view('wxjspay', [
                    'jsApiParameters'  => $c['data']['packge'],
                    'trade_no'  => $trade_no,
                ]);
            }else{
                $this->html('下单失败2');
            }
        }
    }

    public function yc_verify_notify(){
        $notify = new \pay\uline\UlineNotify();
        $notify->Handle(false);
    }
    
    public function xw_notify(){
        $data = input('post.');
        if (!isset($data['out_trade_no']) || !$data['out_trade_no']) $this->html('支付验证失败！');
        $res = $this->CommonPayOrderModel->where(['trade_no'=>$data['out_trade_no']])->find();
        if (!$res) $this->html('订单不存在！');
        if ($res['status'] == 1) {
            return redirect($res['return_url_b']);
            exit();
        }
        $way = $this->CommonPayWayModel->where(['id'=>$res['way']])->find();
        if (!$way) $this->html('订单失效！');
        $config = json_decode($way['config'],true);
        if (!$config) $this->html('订单失效！');
        $sign = '';
		ksort($data);
		foreach ($data as $k => $v) {
		    if($v && $k !== 'sign') $sign .= $k . '=' . $v . '&';
		}
		
		$sign = md5(rtrim($sign, '&') . $config['key']);
		if($sign == $data['sign']){
			$data = orderEnd($res['id'],input('get.'),input('post.'),NULL);
            if (!$data['code']) exit(8);
            echo "notify_ok";
		}
    }
    
    public function xw_return(){
    	$data = input('get.');
        if (!isset($data['out_trade_no']) || !$data['out_trade_no']) $this->html('支付验证失败！');
        $res = $this->CommonPayOrderModel->where(['trade_no'=>$data['out_trade_no']])->find();
        if (!$res) $this->html('订单不存在！');
        if ($res['status'] == 1) {
            $user = $this->CommonUserModel->where(['id'=>$res['uid']])->find();
            if (!$user) return redirect($res['return_url']);
            $array=[
                'pid'=>$user['api_id'],
                'trade_no'=>$res['trade_no'],
                'out_trade_no'=>$res['out_trade_no'],
                'type'=>$res['type'],
                'name'=>$res['title'],
                'money'=>($res['charge']?$res['realmoney']:$res['money']),
                'trade_status'=>'TRADE_SUCCESS'
            ];
            $arg = argSort(paraFilter($array));
            $prestr = createLinkstring($arg);
            $urlstr = createLinkstringUrlencode($arg);
            $sign = md5Sign($prestr, $user['api_key']);
            $n = strpos($res['return_url'],'?') ? '&' : '?';
            $url = $res['return_url'].$n.$urlstr.'&sign='.$sign.'&sign_type=MD5';
            return redirect($url);
        }else{
        	echo "<script> window.location.reload() </script>";
        }
    }

    public function wxh5(){
        $trade_no = input('get.trade_no');
        $res = db('pay_order')->where(['trade_no'=>$trade_no])->find();
        if (!$res) $this->html('订单不存在！');
        if ($res['type'] !== 'wxpay') $this->html('一边去');
        if ($res['status'] !== 0) {
            $user = $this->CommonUserModel->where(['id'=>$res['uid']])->find();
            if (!$user) return redirect($res['return_url']);
            $array=[
                'pid'=>$user['api_id'],
                'trade_no'=>$res['trade_no'],
                'out_trade_no'=>$res['out_trade_no'],
                'type'=>$res['type'],
                'name'=>$res['title'],
                'money'=>($res['charge']?$res['realmoney']:$res['money']),
                'trade_status'=>'TRADE_SUCCESS'
            ];
            $arg = argSort(paraFilter($array));
            $prestr = createLinkstring($arg);
            $urlstr = createLinkstringUrlencode($arg);
            $sign = md5Sign($prestr, $user['api_key']);
            $n = strpos($res['return_url'],'?') ? '&' : '?';
            $url = $res['return_url'].$n.$urlstr.'&sign='.$sign.'&sign_type=MD5';
            return redirect($url);
            exit();
        }
        return view('wxh5', [
            'trade_no'  => $trade_no,
        ]);
    }

    public function wxapppay(){
        $trade_no = input('get.trade_no');
        $res = $this->CommonPayOrderModel->where(['trade_no'=>$trade_no])->find();
        $way = $this->CommonPayWayModel->where(['id'=>$res['way']])->find();
        if (!$way) $this->html('订单失效！');
        $config = json_decode($way['config'],true);
        if (!$config) $this->html('订单失效！');
        if ($res['type'] !== 'wxpay') $this->html('一边去');
        if ($res['status'] !== 0) $this->html('该订单已完成支付！');
        config('wxpay_appid',$config['app_id']);
        config('wxpay_mchid',$config['mch_id']);
        config('wxpay_key',$config['mch_key']);
        config('wxpay_appsecret',$config['app_secret']);
        $verify_url_wxpay = $this->request->domain().'/api/Pay/wxpay_notify';
        $jspay = $this->jspay($res['trade_no'],$res['money'],$verify_url_wxpay,$res['title']);
        if (!$jspay['code']) $this->html($jspay['msg']);
        return view('wxjspay', [
            'jsApiParameters'  => $jspay['data'],
            'trade_no'  => $trade_no,
        ]);
    }

    private function jspay($trade_no,$money,$notify,$name){
        if(session($trade_no.'_wxpay')){
            $jsApiParameters = session($trade_no.'_wxpay');
        }else{
            $tools = new \pay\wx\JsApiPay();
            $openId = $tools->GetOpenid();
            if(!$openId) return ['code'=>0,'msg'=>'OpenId获取失败！请退出重试'];
            $this->CommonPayOrderModel->where(['trade_no'=>$trade_no])->update(['buyer'=>$openId]);
            $input = new \pay\wx\WxPayUnifiedOrder();
            $input->SetBody($name);
            $input->SetOut_trade_no($trade_no);
            $input->SetTotal_fee($money*100);
            $input->SetTime_start(date("YmdHis"));
            $input->SetTime_expire(date("YmdHis", time() + 600));
            $input->SetNotify_url($notify);
            $input->SetTrade_type("JSAPI");
            $input->SetProduct_id("01001");
            $input->SetOpenid($openId);
            $order = \pay\wx\WxPayApi::unifiedOrder($input);
            if(isset($order["result_code"]) && $order["result_code"]=='SUCCESS'){
                $jsApiParameters = $tools->GetJsApiParameters($order);
            }else{
                return ['code'=>0,'msg'=>'微信支付下单失败！'];
            }
            session($trade_no.'_wxpay',$jsApiParameters);
        }
        return ['code'=>1,'msg'=>'OK','data'=>$jsApiParameters];
    }

    public function qqpay_notify(){
        $obj = new \pay\Qpay('', null, 10);
        $data = $obj->getParams();
        if (!isset($data['out_trade_no']) || !$data['out_trade_no']) $this->html('QQ钱包支付验证失败！');
        $res = $this->CommonPayOrderModel->where(['trade_no'=>$data['out_trade_no']])->find();
        if (!$res) $this->html('订单不存在！');
        if ($res['status'] == 1) {
            return redirect($res['return_url_b']);
            exit();
        }
        $way = $this->CommonPayWayModel->where(['id'=>$res['way']])->find();
        if (!$way) $this->html('订单失效！');
        $config = json_decode($way['config'],true);
        if (!$config) $this->html('订单失效！');
        if($obj->verifySign($config['mch_key'])) {
            if($data['trade_state'] !== "SUCCESS") $this->html('QQ钱包支付验证失败！');
            // 二次验证
            $params = [];
            $params["out_trade_no"] = $data['out_trade_no'];
            $obj = new \pay\Qpay('https://qpay.qq.com/cgi-bin/pay/qpay_order_query.cgi', null, 10);
            $ret = $obj->reqQpay($params,$config['mch_id'],$config['mch_key']);
            $result = $obj->xmlToArray($ret);
            $money = $res['money']*100;
            if ($result['return_code'] == 'SUCCESS' && isset($result['trade_state']) && $result['trade_state'] == 'SUCCESS' && isset($result['total_fee']) && $result['total_fee'].'' == $money.'' && isset($result['out_trade_no']) && $result['out_trade_no'] == $data['out_trade_no']) {
                $data = orderEnd($res['id'],input('get.'),input('post.'),$data);
                if (!$data['code']) $this->html($data['msg']);
                echo "success";
            }
            // end
        }else{
            $this->html('QQ钱包支付验证失败！');
        }
    }

    public function wxpay_notify(){
        $notify = new \pay\wx\Notify();
        $notify->Handle(false);
    }

    // 支付回调
    public function verify_notify(){
        $out_trade_no = input('out_trade_no');
        if (!$out_trade_no) $out_trade_no = input('orderid');
        if (!$out_trade_no) $out_trade_no = input('sdorderno');
        $res = $this->CommonPayOrderModel->where(['trade_no'=>$out_trade_no])->find();
        if (!$res) $this->html('订单不存在！');
        if ($res['status'] == 1) {
            exit('success');
        }
        $way = $this->CommonPayWayModel->where(['id'=>$res['way']])->find();
        if (!$way) $this->html('订单失效！');
        $config = json_decode($way['config'],true);
        if (!$config) $this->html('订单失效！');
        if (isset($config['id']) && isset($config['key']) && isset($config['url']) && !isset($config['email'])) {
            $config = [
                'id' => trim($config['id']), 
                'key' => trim($config['key']), 
                'apiurl' => trim($config['url']),
            ];
        }
        if ($res['type_b'] == 'easy') { // 易支付
          
            $verify = EasyPay($config,false);
          
            if (!$verify) $this->html('支付验证出错1！');
        }elseif ($res['type_b'] == 'mayi') {
            $returnArray = array(
                "memberid" => $this->request->param('memberid'), 
                "orderid" =>  $this->request->param('orderid'), 
                "amount" =>  $this->request->param('amount'), 
                "datetime" =>  $this->request->param('datetime'), 
                "transaction_id" => $this->request->param('transaction_id'), 
                "returncode" => $this->request->param('returncode'), 
            );
            ksort($returnArray);
            reset($returnArray);
            $md5str = "";
            $request_sign = $this->request->param('sign');
            foreach ($returnArray as $key => $val) {
                $md5str = $md5str . $key . "=" . $val . "&";
            }
            $sign = strtoupper(md5($md5str . "key=" . $config['key']));
            if ($sign !== $request_sign) $this->html('支付验证出错！');
            if ($this->request->param('returncode') !== "00") $this->html('支付验证出错！');
        }elseif ($res['type_b'] == 'hz') {
            $status=input('status');
            $customerid=input('customerid');
            $sdorderno=input('sdorderno');
            $total_fee=input('total_fee');
            $paytype=input('paytype');
            $sdpayno=input('sdpayno');
            $remark=input('remark');
            $sign=input('sign');
            $mysign=md5('customerid='.$customerid.'&status='.$status.'&sdpayno='.$sdpayno.'&sdorderno='.$sdorderno.'&total_fee='.$total_fee.'&paytype='.$paytype.'&'.$config['key']);
            if($sign!==$mysign) $this->html('支付验证出错！');
            if($status!=='1') $this->html('支付验证出错！');
        }else{ // 官方
            if ($res['type'] == 'alipay') {
                $http = substr($this->request->domain(),0,7) == 'http://' ? 'http://' : 'https://';
                $config = [
                    'partner' => $config['id'],
                    'seller_email' => $config['email'],
                    'key' => $config['key'],
                    'sign_type' => strtoupper('MD5'),
                    'input_charset' => strtolower('utf-8'),
                    'cacert' => '\\cacert.pem',
                    'transport' => $http,
                ];
                $obj = new \pay\AlipayNotify($config);
                $verify = $obj->verifyNotify();
                if(!$verify) $this->html('支付验证出错！');
                if (input('post.trade_status') !== 'TRADE_SUCCESS') $this->html('支付验证出错！');
            }else{
                $this->html('订单出错咯');
            }
        }
        if (!isset($verify)) $verify = NULL;
        $data = orderEnd($res['id'],input('get.'),input('post.'),$verify);
        if (!$data['code']) $this->html($data['msg']);
        echo "success";
    }

    public function verify_return(){
        $out_trade_no = input('out_trade_no');
        if (!$out_trade_no) $out_trade_no = input('orderid');
        if (!$out_trade_no) $out_trade_no = input('sdorderno');
        $res = $this->CommonPayOrderModel->where(['trade_no'=>$out_trade_no])->find();
        if (!$res) $this->html('订单不存在1！');
        if ($res['status'] == 1) {
            $user = $this->CommonUserModel->where(['id'=>$res['uid']])->find();
          	$array=[
                'pid'=>$user['api_id'],
                'trade_no'=>$res['trade_no'],
                'out_trade_no'=>$res['out_trade_no'],
                'type'=>$res['type'],
                'name'=>$res['title'],
                'money'=>($res['charge']?$res['realmoney']:$res['money']),
                'trade_status'=>'TRADE_SUCCESS'
            ];
            $arg = argSort(paraFilter($array));
            $prestr = createLinkstring($arg);
            $urlstr = createLinkstringUrlencode($arg);
            $sign = md5Sign($prestr, $user['api_key']);
            $n = strpos($res['return_url'],'?') ? '&' : '?';
            $url = $res['return_url'].$n.$urlstr.'&sign='.$sign.'&sign_type=MD5';
			return redirect($url);
        }
        $way = $this->CommonPayWayModel->where(['id'=>$res['way']])->find();
        if (!$way) $this->html('订单失效！');
        $config = json_decode($way['config'],true);
        if (!$config) $this->html('订单失效！');
        if ($res['type_b'] == 'easy') { // 易支付
            $config = [
                'id' => $config['id'], 
                'key' => $config['key'], 
                'apiurl' => $config['url'],
                'url' => $config['url'],
            ];
            $verify = EasyPay($config,false);
            if (!$verify) $this->html('支付验证出错！');
        }else{ // 官方
            if ($res['type'] == 'alipay') {
                $http = substr($this->request->domain(),0,7) == 'http://' ? 'http://' : 'https://';
                $config = [
                    'partner' => $config['id'],
                    'seller_email' => $config['email'],
                    'key' => $config['key'],
                    'sign_type' => strtoupper('MD5'),
                    'input_charset' => strtolower('utf-8'),
                    'cacert' => '\\cacert.pem',
                    'transport' => $http,
                ];
                $obj = new \pay\AlipayNotify($config);
                $verify = $obj->verifyReturn();
                if(!$verify) $this->html('支付验证出错！');
                if (input('get.trade_status') !== 'TRADE_FINISHED' && input('get.trade_status') !== 'TRADE_SUCCESS') $this->html('支付验证出错！');
            }else{
                $this->html('订单出错咯');
            }
        }
        if (!isset($verify)) $verify = NULL;
        $data = orderEnd($res['id'],input('get.'),input('post.'),$verify);
        if (!$data['code']) $this->html($data['msg']);
        return redirect($data['url']);
    }

    public function pay_verify(){
        $trade_no = input('trade_no');
        $res = $this->CommonPayOrderModel->where(['trade_no'=>$trade_no])->find();
        if ($res['status'] == 1) {
            $user = model('User')->where(['id'=>$res['uid']])->find();
            if ($user) {
                $array=[
                    'pid'=>$user['api_id'],
                    'trade_no'=>$res['trade_no'],
                    'out_trade_no'=>$res['out_trade_no'],
                    'type'=>$res['type'],
                    'name'=>$res['title'],
                    'money'=>($res['charge']?$res['realmoney']:$res['money']),
                    'trade_status'=>'TRADE_SUCCESS'
                ];
                $arg = argSort(paraFilter($array));
                $prestr = createLinkstring($arg);
                $urlstr = createLinkstringUrlencode($arg);
                $sign = md5Sign($prestr, $user['api_key']);
                $n = strpos($res['return_url'],'?') ? '&' : '?';
                $url = $res['return_url'].$n.$urlstr.'&sign='.$sign.'&sign_type=MD5';
            }else{
                $url = $res['return_url'];
            }
            return json(['code'=>1,'msg'=>'OK','url'=>$url]);
        }else{
            return json(['code'=>0,'msg'=>'Not Ok']);
        }
    }

    // 彩虹暂适应接口
    public function api(){
        $action = $this->request->get('act');
        switch ($action) {
            case 'order': //查询单个订单
                $pid = $this->request->param('pid');
                $key = $this->request->param('key');
                $out_trade_no = $this->request->param('out_trade_no');
                if (!$pid) exit(json_encode(['code'=>0,'msg'=>'请提交商户ID']));
                if (!$key) exit(json_encode(['code'=>0,'msg'=>'请提交商户Key']));
                if (!$out_trade_no) exit(json_encode(['code'=>0,'msg'=>'请提交订单号']));
                $res = model('PayOrder')->where(['out_trade_no'=>$out_trade_no])->find();
                if (!$res) exit(json_encode(['code'=>0,'msg'=>'订单不存在']));
                $user = model('User')->where(['id'=>$res['uid']])->find();
                if (!$user) exit(json_encode(['code'=>0,'msg'=>'订单不存在']));
                if ($user['api_id'].''!==$pid.'' || $user['api_key']!==$key) exit(json_encode(['code'=>0,'msg'=>'订单不存在']));
                exit(json_encode([
                    'code'=>1,
                    'msg'=>'OK',
                    'trade_no'=>$res['trade_no'],
                    'out_trade_no'=>$res['out_trade_no'],
                    'type'=>$res['type'],
                    'pid'=>$pid,
                    'addtime'=>date('Y-m-d H:i:s',$res['createtime']),
                    'endtime'=>!$res['updatetime'] ? 0 : date('Y-m-d H:i:s',$res['updatetime']),
                    'name'=>$res['title'],
                    'money'=>($res['charge']?$res['realmoney']:$res['money']),
                    'status'=>$res['status'],
                ]));
                break;

            case 'orders': //批量查询订单
                $pid = $this->request->param('pid');
                $key = $this->request->param('key');
                $limit = $this->request->param('limit');
                $limit = !preg_match("/^[1-9][0-9]*$/",$limit) ? 50 : $limit;
                $limit = $limit>50 ? 50 : $limit;
                if (!$pid) exit(json_encode(['code'=>0,'msg'=>'请提交商户ID']));
                if (!$key) exit(json_encode(['code'=>0,'msg'=>'请提交商户Key']));
                $user = model('User')->where(['api_id'=>$pid,'api_key'=>$key])->find();
                if (!$user) exit(json_encode(['code'=>0,'msg'=>'商户不存在']));
                $res = model('PayOrder')->where(['uid'=>$user['id']])->order('trade_no desc')->limit($limit)->select();
                if (!$res) exit(json_encode(['code'=>0,'msg'=>'没有订单']));
                $data = [];
                foreach ($res as $k => $v) {
                    $data[] = [
                        'trade_no'=>$v['trade_no'],
                        'out_trade_no'=>$v['out_trade_no'],
                        'status'=>$v['status'],
                        'addtime'=>date('Y-m-d H:i:s',$v['createtime']),
                        'endtime'=>!$v['updatetime'] ? 0 : date('Y-m-d H:i:s',$v['updatetime']),
                        'name'=>$v['title'],
                        'money'=>($v['charge']?$v['realmoney']:$v['money']),
                        'pid'=>$user['api_id'],
                        'type'=>$v['type'],
                    ];
                }
                exit(json_encode(['code'=>1,'msg'=>'OK','data'=>$data]));
                break;

            case 'query': //查询商户信息与结算规则
                $pid = $this->request->param('pid');
                $key = $this->request->param('key');
                if (!$pid) exit(json_encode(['code'=>0,'msg'=>'请提交商户ID']));
                if (!$key) exit(json_encode(['code'=>0,'msg'=>'请提交商户Key']));
                $user = model('User')->where(['api_id'=>$pid,'api_key'=>$key])->find();
                if (!$user) exit(json_encode(['code'=>0,'msg'=>'商户不存在']));
                exit(json_encode([
                    'code'=>1,
                    'msg'=>'OK',
                    'pid'=>$pid,
                    'key'=>$key,
                    'type'=>1,
                    'active'=>$user['status'] == 'normal' ? 1 : 0,
                    'money'=>$user['money'],
                    'account'=>$user['withdraw_account'],
                    'username'=>$user['withdraw_name'],
                    'settle_money'=>config('site.withdraw_need'),
                    'settle_fee'=>config('site.withdraw_money'),
                    'money_rate'=>config('site.default_rate'),
                ]));
                break;

            case 'settle': //查询结算记录
                $pid = $this->request->param('pid');
                $key = $this->request->param('key');
                if (!$pid) exit(json_encode(['code'=>0,'msg'=>'请提交商户ID']));
                if (!$key) exit(json_encode(['code'=>0,'msg'=>'请提交商户Key']));
                $user = model('User')->where(['api_id'=>$pid,'api_key'=>$key])->find();
                if (!$user) exit(json_encode(['code'=>0,'msg'=>'商户不存在']));
                $withdraw = model('Withdraw')->where(['uid'=>$user['id']])->select();
                if (!$withdraw) exit(json_encode(['code'=>0,'msg'=>'没有结算记录']));
                $data = [];
                foreach ($withdraw as $k => $v) {
                    $data[] = [
                        'id'=>$v['id'],
                        'pid'=>$pid,
                        'batch'=>$v['mark'] ? $v['mark'] : '0',
                        'type'=>$v['type'],
                        'username'=>$v['withdraw_name'],
                        'account'=>$v['withdraw_account'],
                        'money'=>$v['money'],
                        'fee'=>$v['percent'],
                        'time'=>date('Y-m-d H:i:s',$v['createtime']),
                        'status'=>$v['status'],
                    ];
                }
                exit(json_encode(['code'=>1,'msg'=>'OK','data'=>$data]));
                break;

            case 'change': //修改结算账号
                $this->html('已关闭接口修改结算账号');
                break;
            
            default:
                exit(json_encode(['code'=>0,'msg'=>'接口方法不存在']));
                break;
        }
    }

    private function _api_id($e){
        if(!preg_match("/^[1-9][0-9]*$/",$e)) return ['code'=>0,'msg'=>'Api_Id错误'];
    }
    private function _type($e){
        if($e !== 'wxpay' && $e !== 'qqpay' && $e !== 'alipay') return ['code'=>0,'msg'=>'支付方式出错'];
    }
    private function _out_trade_no($e){
        if(!preg_match('/^[a-zA-Z0-9.\_\-|]+$/',$e)) return ['code'=>0,'msg'=>'订单号格式出错'];
    }
    private function _money($e){
        $e = round($e,2);
        if(!is_numeric($e) || $e <= 0) return ['code'=>0,'msg'=>'支付金额只能为正浮点数'];
        if($e > 9999) return ['code'=>0,'msg'=>'支付金额过大，请分批付款'];
    }

    protected function json($code,$msg='',$data=''){
        $content = ['code'=>($code ? 1 : 0),'msg'=>$msg];
        if ($data) $content['data'] = $data;
        $json = json_encode($content);
        exit($json);
    }

    protected function html($data,$t = false,$p = false,$user_key = ''){
        $str = '
        <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
        <html xmlns="http://www.w3.org/1999/xhtml">
        <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=0.5, maximum-scale=2.0, user-scalable=yes" />  
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
            <title>跳转提示</title>';
        if($this->request->isMobile()){
            $str.= '
            <style type="text/css">
                body, h1, h2, p,dl,dd,dt{margin: 0;padding: 0;font: 15px/1.5 微软雅黑,tahoma,arial;}
                body{background:#efefef;}
                h1, h2, h3, h4, h5, h6 {font-size: 100%;cursor:default;}
                ul, ol {list-style: none outside none;}
                a {text-decoration: none;color:#447BC4}
                a:hover {text-decoration: underline;}
                .ip-attack{width:100%; margin:200px auto 0;}
                .ip-attack dl{ background:#fff; padding:30px; border-radius:10px;border: 1px solid #CDCDCD;-webkit-box-shadow: 0 0 8px #CDCDCD;-moz-box-shadow: 0 0 8px #cdcdcd;box-shadow: 0 0 8px #CDCDCD;}
                .ip-attack dt{text-align:center;}
                .ip-attack dd{font-size:16px; color:#333; text-align:center;}
                .tips{text-align:center; font-size:14px; line-height:50px; color:#999;}
            </style>';
        }else{
            $str.= '
            <style type="text/css">
                body, h1, h2, p,dl,dd,dt{margin: 0;padding: 0;font: 15px/1.5 微软雅黑,tahoma,arial;}
                body{background:#efefef;}
                h1, h2, h3, h4, h5, h6 {font-size: 100%;cursor:default;}
                ul, ol {list-style: none outside none;}
                a {text-decoration: none;color:#447BC4}
                a:hover {text-decoration: underline;}
                .ip-attack{width:600px; margin:200px auto 0;}
                .ip-attack dl{ background:#fff; padding:30px; border-radius:10px;border: 1px solid #CDCDCD;-webkit-box-shadow: 0 0 8px #CDCDCD;-moz-box-shadow: 0 0 8px #cdcdcd;box-shadow: 0 0 8px #CDCDCD;}
                .ip-attack dt{text-align:center;}
                .ip-attack dd{font-size:16px; color:#333; text-align:center;}
                .tips{text-align:center; font-size:14px; line-height:50px; color:#999;}
            </style>
            ';
        }
        $str.= '
            </head>
            <body>

                <div class="ip-attack">
                <dl>
                    <dt>
                        <font style="color: red">'.$data.'</font>
                    </dt>';
        if (is_array($t) || $p) {
            $type = '';
            $form = '';
            foreach ($t as $k => $v) {
                if ($k && $v) {
                    $param = input($p);
                    if (!isset($param['type']) || !isset($this->zh_cn[$param['type']])) {
                        $s = false;
                        break;
                    }
                    $param['type'] = $k;
                    $params = ['pid' => 0, "type" => 0,"out_trade_no"=>0, "notify_url" => 0, "return_url" => 0, "out_trade_no" => 0, 'name' => 0, "money" => 0];
                    foreach ($params as $a => $b) {
                        if (!isset($param[$a])) {
                            $s = false;
                            break;
                        }else{
                            $params[$a] = $param[$a];
                        }
                    }
                    $obj = new \pay\Easy();
                    $data = $obj->submit2([
                        'id'=>$params['pid'],
                        'key'=>$user_key,
                        'money'=>$params['money'],
                        'name'=>$params['name'],
                        'apiurl'=>request()->domain().'/',
                        'notify_url'=>$params['notify_url'],
                        'return_url'=>$params['return_url'],
                        'type'=>$params['type'],
                        'trade_no'=>$params['out_trade_no'],
                    ]);
                    $form.=$data;
                    $type.='<a href="javascript:document.getElementById(\''.$k.'_submit\').click();" >'.$this->zh_cn[$k].'</a>&nbsp;';
                }
            }
            if (!isset($s)) $str.='<br><dt><b>更换其他方式：</b>'.$type.'</dt>'.$form;
        }
        $str.= '</dl>
                </div>
            </body>
            </html>
        ';
        exit($str);
    }
}
