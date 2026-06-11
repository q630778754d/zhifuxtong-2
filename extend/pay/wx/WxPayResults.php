<?php
namespace pay\wx;
/**
* 2015-06-29 修复签名问题
**/
use \pay\wx\WxPayException;
use \pay\wx\WxPayData;

/**
 * 
 * 接口调用结果类
 * @author widyhu
 *
 */
class WxPayResults extends WxPayData
{
	/**
	 * 
	 * 检测签名
	 */
	public function CheckSign()
	{
		//fix异常
		if(!$this->IsSignSet()){
			throw new WxPayException("签名错误！");
		}
		
		$sign = $this->MakeSign();
		if($this->GetSign() == $sign){
			return true;
		}
		throw new WxPayException("签名错误！");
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
     * @throws WxPayException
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
	        		config('wxpay_appid',$config['app_id']);
			        config('wxpay_mchid',$config['mch_id']);
			        config('wxpay_key',$config['mch_key']);
			        config('wxpay_appsecret',$config['app_secret']);
	        	}
	        }
		}
		$obj->CheckSign();
        return $obj->GetValues();
	}

	/**
     * 将xml转为array（无签名校验）
     * @param string $xml
     * @throws WxPayException
     */
	public static function Init2($xml)
	{	
		$obj = new self();
		$obj->FromXml($xml);
		if($obj->values['return_code'] != 'SUCCESS'){
			 return $obj->GetValues();
		}
        return $obj->GetValues();
	}
}