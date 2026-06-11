<?php
define("SKD_BASE", dirname(__FILE__));
define("ADAPAY_CORE", SKD_BASE."/../AdapayCore");
define("SDK_VERSION", "v1.0.6");
define("GATE_WAY_URL", "https://api-test.adapay.tech");
define("DEBUG", true);
define("LOG", dirname(SKD_BASE)."/log/test");
define("ENV", "test");

include_once ADAPAY_CORE."/AdaPay.php";
include_once ADAPAY_CORE."/AdaLoader.php";

include_once SKD_BASE."/Payment.php";
include_once SKD_BASE."/Refund.php";
include_once SKD_BASE."/Member.php";
include_once SKD_BASE."/CropMember.php";
include_once SKD_BASE."/Bill.php";
include_once SKD_BASE."/SettleAccount.php";


# 初始化ADAPAY 公钥
\AdaPay\AdaPay::setRsaPublicKey('MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCQW0T6OSr3GN9kphLXLjp0wZu+R73Zr+jeqa/dc3VE77fq3e396Fylxzp1gN1MLkCkkPSHLAfRishnHLzJATZPoKoPWwco9DMRLozLCjUOJ7ksySHYVj6gNhROiIkcTG6JkHlHvRqhpIGJ124xxAmnhHgDLcFFspyy5vClwFeKoQIDAQAB');