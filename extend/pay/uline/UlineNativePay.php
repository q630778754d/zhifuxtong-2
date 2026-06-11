<?php
namespace pay\uline;
use \pay\uline\UlineApi;
/**
 * 
 * 刷卡支付实现类
 * @author widyhu
 *
 */
class UlineNativePay
{
	
	/**
	 * 
	 * 生成微信支付url，支付url有效期为2小时
	 * @param UnifiedOrderInput $input
	 */
	public function GetWxPayUrl($input)
	{
		$result = UlineApi::WxpayUnifiedOrder($input);
		return $result;
	}

	/**
	 * 
	 * 生成支付宝支付url，支付url有效期为2小时
	 * @param UnifiedOrderInput $input
	 */
	public function GetAlipayUrl($input)
	{
		$result = UlineApi::AlipayUnifiedOrder($input);
		return $result;
	}

	/**
	 * 
	 * 生成QQ钱包支付url，支付url有效期为2小时
	 * @param UnifiedOrderInput $input
	 */
	public function GetQqpayUrl($input)
	{
		$result = UlineApi::QqpayUnifiedOrder($input);
		return $result;
	}
}