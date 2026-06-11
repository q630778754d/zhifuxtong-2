<?php
namespace pay\uline;
/**
* 	配置账号信息
*/

class UlineConfig
{
	//接口API地址
	const APIURL = 'http://mapi.bosc.uline.cc';
	//商户号，由UCHANG分配
	const MCHID = '';
	//商户密钥
	const KEY = '';
	//微信公众号APPID（微信公众号支付时使用）
	const APPID = '';
	//微信公众号secert（仅JSAPI支付的时候需要配置， 登录公众平台，进入开发者中心可设置）
	const APPSECRET = '';
}
