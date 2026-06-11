<?php

namespace pay\uline;

use \pay\uline\UlineException;

/**
 * 
 * 支付API异常类
 *
 */
class UlineException extends \Exception {
	public function errorMessage()
	{
		return $this->getMessage();
	}
}
