<?php
namespace pay\uline;

use \pay\uline\UlineException;
use \pay\uline\UlineConfig;
use \pay\uline\UlineData;

/**
 * 
 * 接口访问类，包含所有支付API列表的封装，类中方法为static方法，
 * 每个接口有默认超时时间（除提交被扫支付为10s，上报超时时间为1s外，其他均为6s）
 *
 */
class UlineApi
{
	/**
	 * 
	 * 微信支付统一下单，WxpayUnifiedOrder中out_trade_no、body、total_fee、trade_type必填
	 * appid、mchid、spbill_create_ip、nonce_str不需要填入
	 * @param WxpayUnifiedOrder $inputObj
	 * @param int $timeOut
	 * @throws UlineException
	 * @return 成功时返回，其他抛异常
	 */
	public static function WxpayUnifiedOrder($inputObj, $timeOut = 6)
	{
		$url = config('ycpay_url')."/wechat/orders";
		//检测必填参数
		if(!$inputObj->IsOut_trade_noSet()) {
			throw new UlineException("缺少统一支付接口必填参数out_trade_no！");
		}else if(!$inputObj->IsBodySet()){
			throw new UlineException("缺少统一支付接口必填参数body！");
		}else if(!$inputObj->IsTotal_feeSet()) {
			throw new UlineException("缺少统一支付接口必填参数total_fee！");
		}else if(!$inputObj->IsTrade_typeSet()) {
			throw new UlineException("缺少统一支付接口必填参数trade_type！");
		}
		
		//关联参数
		if($inputObj->GetTrade_type() == "JSAPI" && !$inputObj->IsOpenidSet()){
			throw new UlineException("微信支付接口中，缺少必填参数openid！trade_type为JSAPI时，openid为必填参数！");
		}
		if($inputObj->GetTrade_type() == "JSAPI" && !$inputObj->IsProduct_idSet()){
			throw new UlineException("微信支付接口中，缺少必填参数product_id！trade_type为JSAPI时，product_id为必填参数！");
		}
		if($inputObj->GetTrade_type() == "MWEB" && !$inputObj->IsScene_infoSet()){
			throw new UlineException("微信支付接口中，缺少必填参数scene_info！trade_type为MWEB时，scene_info为必填参数！");
		}
		if($inputObj->GetTrade_type() == "JSAPI"){
			$inputObj->SetAppid(config('ycpay_appid'));//公众账号ID
		}
		if($inputObj->GetTrade_type() == "APP"){
			$inputObj->SetWxapp('true');//小程序支付
		}
		
		
		$inputObj->SetMch_id(config('ycpay_id'));//商户号
		$inputObj->SetNonce_str(self::getNonceStr());//随机字符串
		
		//签名
		$inputObj->SetSign();
		$xml = $inputObj->ToXml();
		
		$response = self::postXmlCurl($xml, $url, false, $timeOut);
		$result = UlineResults::Init($response);
		
		return $result;
	}

	/**
	 * 
	 * 支付宝扫码支付下单，AlipayUnifiedOrder中out_trade_no、body、total_fee必填
	 * mchid、spbill_create_ip、nonce_str不需要填入
	 * @param AlipayUnifiedOrder $inputObj
	 * @param int $timeOut
	 * @throws UlineException
	 * @return 成功时返回，其他抛异常
	 */
	public static function AlipayUnifiedOrder($inputObj, $timeOut = 6)
	{
		$url = config('ycpay_url')."/alipay/orders/precreate";
		//检测必填参数
		if(!$inputObj->IsOut_trade_noSet()) {
			throw new UlineException("缺少统一支付接口必填参数out_trade_no！");
		}else if(!$inputObj->IsBodySet()){
			throw new UlineException("缺少统一支付接口必填参数body！");
		}else if(!$inputObj->IsTotal_feeSet()) {
			throw new UlineException("缺少统一支付接口必填参数total_fee！");
		}
		
		$inputObj->SetMch_id(config('ycpay_id'));//商户号
		$inputObj->SetNonce_str(self::getNonceStr());//随机字符串
		
		//签名
		$inputObj->SetSign();
		$xml = $inputObj->ToXml();
		
		$response = self::postXmlCurl($xml, $url, false, $timeOut);
		$result = UlineResults::Init($response);
		
		return $result;
	}

	/**
	 * 
	 * QQ钱包扫码支付下单，QqpayUnifiedOrder中out_trade_no、body、total_fee必填
	 * mchid、spbill_create_ip、nonce_str不需要填入
	 * @param QqpayUnifiedOrder $inputObj
	 * @param int $timeOut
	 * @throws UlineException
	 * @return 成功时返回，其他抛异常
	 */
	public static function QqpayUnifiedOrder($inputObj, $timeOut = 6)
	{
		$url = config('ycpay_url')."/qqpay/orders";
		//检测必填参数
		if(!$inputObj->IsOut_trade_noSet()) {
			throw new UlineException("缺少统一支付接口必填参数out_trade_no！");
		}else if(!$inputObj->IsBodySet()){
			throw new UlineException("缺少统一支付接口必填参数body！");
		}else if(!$inputObj->IsTotal_feeSet()) {
			throw new UlineException("缺少统一支付接口必填参数total_fee！");
		}
		
		$inputObj->SetMch_id(config('ycpay_id'));//商户号
		$inputObj->SetNonce_str(self::getNonceStr());//随机字符串
		
		//签名
		$inputObj->SetSign();
		$xml = $inputObj->ToXml();
		
		$response = self::postXmlCurl($xml, $url, false, $timeOut);
		$result = UlineResults::Init($response);
		
		return $result;
	}
	
	/**
	 * 
	 * 微信支付查询订单，WxpayOrderQuery中out_trade_no、transaction_id至少填一个
	 * appid、mchid、spbill_create_ip、nonce_str不需要填入
	 * @param WxpayOrderQuery $inputObj
	 * @param int $timeOut
	 * @throws UlineException
	 * @return 成功时返回，其他抛异常
	 */
	public static function WxpayOrderQuery($inputObj, $timeOut = 6)
	{
		$url = config('ycpay_url')."/wechat/orders/query";
		//检测必填参数
		if(!$inputObj->IsOut_trade_noSet() && !$inputObj->IsTransaction_idSet()) {
			throw new UlineException("订单查询接口中，out_trade_no、transaction_id至少填一个！");
		}
		$inputObj->SetMch_id(config('ycpay_id'));//商户号
		$inputObj->SetNonce_str(self::getNonceStr());//随机字符串
		
		$inputObj->SetSign();//签名
		$xml = $inputObj->ToXml();
		
		$response = self::postXmlCurl($xml, $url, false, $timeOut);
		$result = UlineResults::Init($response);
		
		return $result;
	}

	/**
	 * 
	 * 支付宝查询订单，AlipayOrderQuery中out_trade_no、transaction_id至少填一个
	 * appid、mchid、spbill_create_ip、nonce_str不需要填入
	 * @param AlipayOrderQuery $inputObj
	 * @param int $timeOut
	 * @throws UlineException
	 * @return 成功时返回，其他抛异常
	 */
	public static function AlipayOrderQuery($inputObj, $timeOut = 6)
	{
		$url = config('ycpay_url')."/alipay/orders/query";
		//检测必填参数
		if(!$inputObj->IsOut_trade_noSet() && !$inputObj->IsTransaction_idSet()) {
			throw new UlineException("订单查询接口中，out_trade_no、transaction_id至少填一个！");
		}
		$inputObj->SetMch_id(config('ycpay_id'));//商户号
		$inputObj->SetNonce_str(self::getNonceStr());//随机字符串
		
		$inputObj->SetSign();//签名
		$xml = $inputObj->ToXml();
		
		$response = self::postXmlCurl($xml, $url, false, $timeOut);
		$result = UlineResults::Init($response);
		
		return $result;
	}

	/**
	 * 
	 * QQ钱包查询订单，QqpayOrderQuery中out_trade_no、transaction_id至少填一个
	 * appid、mchid、spbill_create_ip、nonce_str不需要填入
	 * @param QqpayOrderQuery $inputObj
	 * @param int $timeOut
	 * @throws UlineException
	 * @return 成功时返回，其他抛异常
	 */
	public static function QqpayOrderQuery($inputObj, $timeOut = 6)
	{
		$url = config('ycpay_url')."/qqpay/orders/query";
		//检测必填参数
		if(!$inputObj->IsOut_trade_noSet() && !$inputObj->IsTransaction_idSet()) {
			throw new UlineException("订单查询接口中，out_trade_no、transaction_id至少填一个！");
		}
		$inputObj->SetMch_id(config('ycpay_id'));//商户号
		$inputObj->SetNonce_str(self::getNonceStr());//随机字符串
		
		$inputObj->SetSign();//签名
		$xml = $inputObj->ToXml();
		
		$response = self::postXmlCurl($xml, $url, false, $timeOut);
		$result = UlineResults::Init($response);
		
		return $result;
	}
	
	/**
	 * 
	 * 关闭订单，WxpayCloseOrder中out_trade_no必填
	 * appid、mchid、spbill_create_ip、nonce_str不需要填入
	 * @param WxpayCloseOrder $inputObj
	 * @param int $timeOut
	 * @throws UlineException
	 * @return 成功时返回，其他抛异常
	 */
	public static function WxpayCloseOrder($inputObj, $timeOut = 6)
	{
		$url = config('ycpay_url')."/wechat/orders/close";
		//检测必填参数
		if(!$inputObj->IsOut_trade_noSet()) {
			throw new UlineException("订单查询接口中，out_trade_no必填！");
		}
		$inputObj->SetMch_id(config('ycpay_id'));//商户号
		$inputObj->SetNonce_str(self::getNonceStr());//随机字符串
		
		$inputObj->SetSign();//签名
		$xml = $inputObj->ToXml();
		
		$response = self::postXmlCurl($xml, $url, false, $timeOut);
		$result = UlineResults::Init($response);
		
		return $result;
	}

	/**
	 * 
	 * 微信支付申请退款，WxpayRefund中out_trade_no、transaction_id至少填一个且
	 * out_refund_no、total_fee、refund_fee、op_user_id为必填参数
	 * appid、mchid、spbill_create_ip、nonce_str不需要填入
	 * @param WxpayRefund $inputObj
	 * @param int $timeOut
	 * @throws UlineException
	 * @return 成功时返回，其他抛异常
	 */
	public static function WxpayRefund($inputObj, $timeOut = 6)
	{
		$url = config('ycpay_url')."/wechat/refunds";
		//检测必填参数
		if(!$inputObj->IsOut_trade_noSet() && !$inputObj->IsTransaction_idSet()) {
			throw new UlineException("退款申请接口中，out_trade_no、transaction_id至少填一个！");
		}else if(!$inputObj->IsOut_refund_noSet()){
			throw new UlineException("退款申请接口中，缺少必填参数out_refund_no！");
		}else if(!$inputObj->IsTotal_feeSet()){
			throw new UlineException("退款申请接口中，缺少必填参数total_fee！");
		}else if(!$inputObj->IsRefund_feeSet()){
			throw new UlineException("退款申请接口中，缺少必填参数refund_fee！");
		}else if(!$inputObj->IsOp_user_idSet()){
			throw new UlineException("退款申请接口中，缺少必填参数op_user_id！");
		}
		$inputObj->SetMch_id(config('ycpay_id'));//商户号
		$inputObj->SetNonce_str(self::getNonceStr());//随机字符串
		
		$inputObj->SetSign();//签名
		$xml = $inputObj->ToXml();
		$response = self::postXmlCurl($xml, $url, true, $timeOut);
		$result = UlineResults::Init($response);
		
		return $result;
	}
	
	/**
	 * 
	 * 微信支付查询退款
	 * 提交退款申请后，通过调用该接口查询退款状态。退款有一定延时，
	 * 用零钱支付的退款20分钟内到账，银行卡支付的退款3个工作日后重新查询退款状态。
	 * UlineRefundQuery中out_refund_no、out_trade_no、transaction_id、refund_id四个参数必填一个
	 * appid、mchid、spbill_create_ip、nonce_str不需要填入
	 * @param WxpayRefundQuery $inputObj
	 * @param int $timeOut
	 * @throws UlineException
	 * @return 成功时返回，其他抛异常
	 */
	public static function WxpayRefundQuery($inputObj, $timeOut = 6)
	{
		$url = config('ycpay_url')."/wechat/refunds/query";
		//检测必填参数
		if(!$inputObj->IsOut_refund_noSet() &&
			!$inputObj->IsOut_trade_noSet() &&
			!$inputObj->IsTransaction_idSet() &&
			!$inputObj->IsRefund_idSet()) {
			throw new UlineException("退款查询接口中，out_refund_no、out_trade_no、transaction_id、refund_id四个参数必填一个！");
		}
		$inputObj->SetMch_id(config('ycpay_id'));//商户号
		$inputObj->SetNonce_str(self::getNonceStr());//随机字符串
		
		$inputObj->SetSign();//签名
		$xml = $inputObj->ToXml();
		
		$response = self::postXmlCurl($xml, $url, false, $timeOut);
		$result = UlineResults::Init($response);
		
		return $result;
	}
	
	/**
	 * 下载对账单，UlineDownloadBill中bill_date为必填参数
	 * appid、mchid、spbill_create_ip、nonce_str不需要填入
	 * @param UlineDownloadBill $inputObj
	 * @param int $timeOut
	 * @throws UlineException
	 * @return 成功时返回，其他抛异常
	 */
	public static function downloadBill($inputObj, $timeOut = 6)
	{
		$url = config('ycpay_url')."/bills";
		//检测必填参数
		if(!$inputObj->IsBill_dateSet()) {
			throw new UlineException("对账单接口中，缺少必填参数bill_date！");
		}
		$inputObj->SetMch_id(config('ycpay_id'));//商户号
		$inputObj->SetNonce_str(self::getNonceStr());//随机字符串
		
		$inputObj->SetSign();//签名
		$xml = $inputObj->ToXml();
		
		$response = self::postXmlCurl($xml, $url, false, $timeOut);
		if(substr($response, 0 , 5) == "<xml>"){
			return "";
		}
		return $response;
	}
	
	/**
	 * 微信支付提交被扫支付API
	 * 收银员使用扫码设备读取微信用户刷卡授权码以后，二维码或条码信息传送至商户收银台，
	 * 由商户收银台或者商户后台调用该接口发起支付。
	 * WxpayMicroPay中body、out_trade_no、total_fee、auth_code参数必填
	 * appid、mchid、spbill_create_ip、nonce_str不需要填入
	 * @param WxpayMicroPay $inputObj
	 * @param int $timeOut
	 */
	public static function WxpayMicroPay($inputObj, $timeOut = 10)
	{
		$url = config('ycpay_url')."/wechat/orders/micropay";
		//检测必填参数
		if(!$inputObj->IsBodySet()) {
			throw new UlineException("提交被扫支付API接口中，缺少必填参数body！");
		} else if(!$inputObj->IsOut_trade_noSet()) {
			throw new UlineException("提交被扫支付API接口中，缺少必填参数out_trade_no！");
		} else if(!$inputObj->IsTotal_feeSet()) {
			throw new UlineException("提交被扫支付API接口中，缺少必填参数total_fee！");
		} else if(!$inputObj->IsAuth_codeSet()) {
			throw new UlineException("提交被扫支付API接口中，缺少必填参数auth_code！");
		}
		
		$inputObj->SetSpbill_create_ip($_SERVER['REMOTE_ADDR']);//终端ip
		$inputObj->SetMch_id(config('ycpay_id'));//商户号
		$inputObj->SetNonce_str(self::getNonceStr());//随机字符串
		
		$inputObj->SetSign();//签名
		$xml = $inputObj->ToXml();
		
		$response = self::postXmlCurl($xml, $url, false, $timeOut);
		$result = UlineResults::Init($response);
		
		return $result;
	}
	
	/**
	 * 
	 * 撤销订单API接口，WxpayReverse中参数out_trade_no和transaction_id必须填写一个
	 * appid、mchid、spbill_create_ip、nonce_str不需要填入
	 * @param WxpayReverse $inputObj
	 * @param int $timeOut
	 * @throws UlineException
	 */
	public static function WxpayReverse($inputObj, $timeOut = 6)
	{
		$url = config('ycpay_url')."/wechat/orders/reverse";
		//检测必填参数
		if(!$inputObj->IsOut_trade_noSet() && !$inputObj->IsTransaction_idSet()) {
			throw new UlineException("撤销订单API接口中，参数out_trade_no和transaction_id必须填写一个！");
		}
		
		$inputObj->SetMch_id(config('ycpay_id'));//商户号
		$inputObj->SetNonce_str(self::getNonceStr());//随机字符串
		
		$inputObj->SetSign();//签名
		$xml = $inputObj->ToXml();
		
		$response = self::postXmlCurl($xml, $url, true, $timeOut);
		$result = UlineResults::Init($response);
		
		return $result;
	}
		
	
 	/**
 	 * 
 	 * 支付结果通用通知
 	 * @param function $callback
 	 * 直接回调函数使用方法: notify(you_function);
 	 * 回调类成员函数方法:notify(array($this, you_function));
 	 * $callback  原型为：function function_name($data){}
 	 */
	public static function notify($callback, &$msg)
	{
		//获取通知的数据
		$xml = file_get_contents("php://input");
		//如果返回成功则验证签名
		try {
			$result = UlineResults::Init($xml);
		} catch (UlineException $e){
			$msg = $e->errorMessage();
			return false;
		}
		
		return call_user_func($callback, $result);
	}
	
	/**
	 * 
	 * 产生随机字符串，不长于32位
	 * @param int $length
	 * @return 产生的随机字符串
	 */
	public static function getNonceStr($length = 32) 
	{
		$chars = "abcdefghijklmnopqrstuvwxyz0123456789";  
		$str ="";
		for ( $i = 0; $i < $length; $i++ )  {  
			$str .= substr($chars, mt_rand(0, strlen($chars)-1), 1);  
		} 
		return $str;
	}
	
	/**
	 * 直接输出xml
	 * @param string $xml
	 */
	public static function replyNotify($xml)
	{
		echo $xml;
	}
	
	/**
	 * 以post方式提交xml到对应的接口url
	 * 
	 * @param string $xml  需要post的xml数据
	 * @param string $url  url
	 * @param bool $useCert 是否需要证书，默认不需要
	 * @param int $second   url执行超时时间，默认30s
	 * @throws UlineException
	 */
	private static function postXmlCurl($xml, $url, $useCert = false, $second = 30)
	{		
		$ch = curl_init();
		//设置超时
		curl_setopt($ch, CURLOPT_TIMEOUT, $second);
		
		curl_setopt($ch,CURLOPT_URL, $url);
		curl_setopt($ch,CURLOPT_SSL_VERIFYPEER,FALSE);
		curl_setopt($ch,CURLOPT_SSL_VERIFYHOST,FALSE);
		//设置header
		curl_setopt($ch, CURLOPT_HEADER, FALSE);
		//要求结果为字符串且输出到屏幕上
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
	
		//post提交方式
		curl_setopt($ch, CURLOPT_POST, TRUE);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $xml);
		//运行curl
		$data = curl_exec($ch);
		//返回结果
		if($data){
			curl_close($ch);
			return $data;
		} else { 
			$error = curl_errno($ch);
			curl_close($ch);
			throw new UlineException("curl出错，错误码:$error");
		}
	}
	
	/**
	 * 获取毫秒级别的时间戳
	 */
	private static function getMillisecond()
	{
		//获取毫秒的时间戳
		$time = explode ( " ", microtime () );
		$time = $time[1] . ($time[0] * 1000);
		$time2 = explode( ".", $time );
		$time = $time2[0];
		return $time;
	}
}

