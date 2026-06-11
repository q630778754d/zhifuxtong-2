<?php
namespace pay\uline;

use \pay\uline\UlineException;
use \pay\uline\UlineConfig;
use \pay\uline\UlineData;
use \pay\uline\UlineApi;

/**
 * 
 * 接口调用结果类
 * @author widyhu
 *
 */
class UlineResults extends UlineData
{
	/**
	 * 
	 * 检测签名
	 */
	public function CheckSign()
	{
		//fix异常
		if(!$this->IsSignSet()){
			throw new UlineException("签名错误！");
		}
		
		$sign = $this->MakeSign();
		if($this->GetSign() == $sign){
			return true;
		}
		throw new UlineException("签名错误！");
	}
	
	/**
	 * 
	 * 使用数组初始化
	 * @param array $array
	 */
	public function FromArray($array)
	{
		$this->values = $array;
	}
	
	/**
	 * 
	 * 使用数组初始化对象
	 * @param array $array
	 * @param 是否检测签名 $noCheckSign
	 */
	public static function InitFromArray($array, $noCheckSign = false)
	{
		$obj = new self();
		$obj->FromArray($array);
		if($noCheckSign == false){
			$obj->CheckSign();
		}
        return $obj;
	}
	
	/**
	 * 
	 * 设置参数
	 * @param string $key
	 * @param string $value
	 */
	public function SetData($key, $value)
	{
		$this->values[$key] = $value;
	}
	
    /**
     * 将xml转为array
     * @param string $xml
     * @throws UlineException
     */
	public static function Init($xml)
	{	
		$obj = new self();
		$obj->FromXml($xml);
		//fix bug 2015-06-29
		if($obj->values['return_code'] != 'SUCCESS'){
			 return $obj->GetValues();
		}
		$res = model('PayOrder')->where(['trade_no'=>(isset($obj->values['out_trade_no'])?$obj->values['out_trade_no']:time())])->find();
		if ($res) {
			$way = model('PayWay')->where(['id'=>$res['way']])->find();
	        if ($way) {
	        	$config = json_decode($way['config'],true);
	        	if ($config) {
			        config('ycpay_url',$config['url']);
	                if(isset($config['appid'])&&$config['appid']) config('ycpay_appid',$config['appid']);
	                config('ycpay_id',$config['id']);
	                config('ycpay_key',$config['key']);
	                if(isset($config['appsecret'])&&$config['appsecret']) config('ycpay_appsecret',$config['appsecret']);
	        	}
	        }
		}
		$obj->CheckSign();
        return $obj->GetValues();
	}
}
