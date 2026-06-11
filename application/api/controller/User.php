<?php

namespace app\api\controller;

use app\common\controller\Api;
use app\common\library\Ems;
use app\common\library\Sms;
use fast\Random;
use think\Validate;

/**
 * 会员接口
 */
class User extends Api
{

    protected $noNeedLogin = ['login', 'mobilelogin', 'register', 'resetpwd', 'changeemail', 'changemobile', 'captcha'];
    protected $noNeedRight = '*';

    public function _initialize()
    {
        parent::_initialize();
    }

    /**
     * 添加会员
     */
    public function adduser()
    {
        $user = $this->auth->getUser();
        if ($user['agent'] !== 1 || $user['status'] == 'hidden') $this->error('状态不正常');
        $qq = $this->request->post('qq');
        $username = $this->request->post('username');
        $password = $this->request->post('password');
        $email = $this->request->post('email');
        $mobile = $this->request->post('mobile');
        $captcha = $this->request->post('captcha');
        $rule = [
            'username'  => 'require|length:3,30',
            'qq'  => 'require|length:5,11',
            'password'  => 'require|length:6,30',
            'email'     => 'require|email',
            'mobile'    => 'regex:/^1\d{10}$/',
            'captcha'   => 'require|captcha',
        ];
        $msg = [
            'username.require' => 'Username can not be empty',
            'username.length'  => 'Username must be 3 to 30 characters',
            'qq.require' => '请正确输入QQ号码',
            'qq.length'  => '请正确输入QQ号码',
            'password.require' => 'Password can not be empty',
            'password.length'  => 'Password must be 6 to 30 characters',
            'captcha.require'  => 'Captcha can not be empty',
            'captcha.captcha'  => 'Captcha is incorrect',
            'email'            => 'Email is incorrect',
            'mobile'           => 'Mobile is incorrect',
        ];
        $data = [
            'username'  => $username,
            'password'  => $password,
            'email'     => $email,
            'qq'    => $qq,
            'mobile'    => $mobile,
            'captcha'   => $captcha,
        ];
        $validate = new Validate($rule, $msg);
        $result = $validate->check($data);
        if (!$result) {
            $this->error(__($validate->getError()), null, ['token' => $this->request->token()]);
        }
        $a = db('user')->where(['username'=>$username])->find();
        if ($a) $this->error('用户名已存在');
        $b = db('user')->where(['mobile'=>$mobile])->find();
        if ($b) $this->error('手机号已存在');
        $c = db('user')->where(['email'=>$email])->find();
        if ($c) $this->error('邮箱已存在');
        $extends['withdraw'] = 0;
        $api = get_api_info();
        $extends['api_id'] = $api['api_id'];
        $extends['api_key'] = $api['api_key'];
        $extends['pid'] = $user['id'];
        $extends['agent'] = 0;
        if ($this->auth->register($username, $password, $email, $mobile,$extends)) {
            $this->success(__('添加成功'));
        } else {
            $this->error($this->auth->getError());
        }
    }

    public function back()
    {
        $user = $this->auth->getUser();
        $id = $this->request->post('id');
        $desc = $this->request->post('desc');
        $money = $this->request->post('money');
        $order = model('PayOrder')->where(['uid'=>$user['id'],'id'=>$id,'status'=>1,'type'=>'wxpay'])->find();
        if (!$order || !$order->way($id)) $this->error('订单不存在');
        $refund = Refund($order['id'],$desc,$money);
        if ($refund['code']) {
            $this->success('退款成功');
        }else{
            $refund['msg'] = (strpos($refund['msg'],'官方信息') !== false ? '退款失败！' : $refund['msg']);
            $this->error($refund['msg']);
        }
    }

    /**
     * 会员中心
     */
    public function index()
    {
        $this->success('', ['welcome' => $this->auth->nickname]);
    }

    /**
     */
    public function charge()
    {
        $user = $this->auth->getUser();
        $charge = $this->request->post('charge');
        $charge = $charge.'';
        if ($charge !== '1' && $charge !== '0') $this->error('滚边拉去');
        if ($user['charge'].'' == $charge) $this->error('当前已是' .($charge == '0'?'余额扣费':'订单加费'). '模式');
        $user->charge = $charge;
        $user->save();
        $this->success('修改成功！');
    }

    /**
     * 会员登录
     * 
     * @param string $account 账号
     * @param string $password 密码
     */
    public function login()
    {
        $account = $this->request->request('account');
        $password = $this->request->request('password');
        if (!$account || !$password)
        {
            $this->error(__('Invalid parameters'));
        }
        $ret = $this->auth->login($account, $password);
        if ($ret)
        {
            $data = ['userinfo' => $this->auth->getUserinfo()];
            $this->success(__('Logged in successful'), $data);
        }
        else
        {
            $this->error($this->auth->getError());
        }
    }

    /**
     * 手机验证码登录
     * 
     * @param string $mobile 手机号
     * @param string $captcha 验证码
     */
    public function mobilelogin()
    {
        $mobile = $this->request->request('mobile');
        $captcha = $this->request->request('captcha');
        if (!$mobile || !$captcha)
        {
            $this->error(__('Invalid parameters'));
        }
        if (!Validate::regex($mobile, "^1\d{10}$"))
        {
            $this->error(__('Mobile is incorrect'));
        }
        if (!Sms::check($mobile, $captcha, 'mobilelogin'))
        {
            $this->error(__('Captcha is incorrect'));
        }
        $user = \app\common\model\User::getByMobile($mobile);
        if ($user)
        {
            //如果已经有账号则直接登录
            $ret = $this->auth->direct($user->id);
        }
        else
        {
            $ret = $this->auth->register($mobile, Random::alnum(), '', $mobile, []);
        }
        if ($ret)
        {
            Sms::flush($mobile, 'mobilelogin');
            $data = ['userinfo' => $this->auth->getUserinfo()];
            $this->success(__('Logged in successful'), $data);
        }
        else
        {
            $this->error($this->auth->getError());
        }
    }

    /**
     * 注册会员
     * 
     * @param string $username 用户名
     * @param string $password 密码
     * @param string $email 邮箱
     * @param string $mobile 手机号
     */
    public function register()
    {
        $username = $this->request->request('username');
        $password = $this->request->request('password');
        $email = $this->request->request('email');
        $mobile = $this->request->request('mobile');
        if (!$username || !$password)
        {
            $this->error(__('Invalid parameters'));
        }
        if ($email && !Validate::is($email, "email"))
        {
            $this->error(__('Email is incorrect'));
        }
        if ($mobile && !Validate::regex($mobile, "^1\d{10}$"))
        {
            $this->error(__('Mobile is incorrect'));
        }
        $ret = $this->auth->register($username, $password, $email, $mobile, []);
        if ($ret)
        {
            $data = ['userinfo' => $this->auth->getUserinfo()];
            $this->success(__('Sign up successful'), $data);
        }
        else
        {
            $this->error($this->auth->getError());
        }
    }

    /**
     * 注销登录
     */
    public function logout()
    {
        $this->auth->logout();
        $this->success(__('Logout successful'));
    }

    /**
     * 修改会员个人信息
     * 
     * @param string $avatar 头像地址
     * @param string $username 用户名
     * @param string $nickname 昵称
     * @param string $bio 个人简介
     */
    public function profile()
    {
        $user = $this->auth->getUser();
        $qq = $this->request->request('qq');
        if (!preg_match("/^[1-9][0-9]*$/",$qq)) $this->error('QQ号码格式错误');
        if (strlen($qq)<5 || strlen($qq)>11) $this->error('QQ号码格式错误');
        $username = $this->request->request('username');
        $nickname = $this->request->request('nickname');
        $bio = $this->request->request('bio');
        $withdraw_type = $this->request->request('withdraw_type');
        $withdraw_name = $this->request->request('withdraw_name');
        $withdraw_account = $this->request->request('withdraw_account');
        $sitename = $this->request->request('sitename');
        $siteurl = $this->request->request('siteurl');
        if ($user['withdraw_account'] !== $withdraw_account || $user['withdraw_name'] !== $withdraw_name) {
            $captcha = $this->request->request('captcha');
            $result = Sms::check($user['mobile'], $captcha, 'withdraw');
            if (!$result){
                $this->error(__('Captcha is incorrect'));
            }
        }
        if ($withdraw_type!=='QQ钱包' && $withdraw_type!=='微信' && $withdraw_type!=='支付宝' && $withdraw_type!=='银行卡') $this->error('提现方式有误');
        if ($withdraw_type == 'QQ钱包') {
            if (config('site.qqwithdraw').'' !== '1') $this->error('提现方式有误');
        }
        if ($withdraw_type == '微信') {
            if (config('site.wxwithdraw').'' !== '1') $this->error('提现方式有误');
        }
        if ($withdraw_type == '支付宝') {
            if (config('site.aliwithdraw').'' !== '1') $this->error('提现方式有误');
        }
        if ($withdraw_type == '银行卡') {
            if (config('site.yhwithdraw').'' !== '1') $this->error('提现方式有误');
        }
      $durl = config('site.danger_url').'search?key='.$withdraw_account;
      $a = json_decode(getCurl(['url'=>$durl]),true);
      if (isset($a['code']) && $a['code']) {
        $user->status = 'hidden';
        $user->save();
      	$this->error('你已被拉黑！原因：'.(isset($a['data'])&&$a['data']?$a['data']:'未知'));
      }
      $durl = config('site.danger_url').'search?key='.$withdraw_name;
      $a = json_decode(getCurl(['url'=>$durl]),true);
      if (isset($a['code']) && $a['code']) {
        $user->status = 'hidden';
        $user->save();
      	$this->error('你已被拉黑！原因：'.(isset($a['data'])&&$a['data']?$a['data']:'未知'));
      }

        $exists = \app\common\model\User::where('username', $username)->where('id', '<>', $this->auth->id)->find();
        if ($exists) {
            $this->error(__('Username already exists'));
        }
        $user->qq = $qq;
        $user->withdraw_type = $withdraw_type;
        $user->withdraw_name = $withdraw_name;
        $user->withdraw_account = $withdraw_account;
        if ($withdraw_type == '银行卡') {
            $withdraw_yh = $this->request->request('withdraw_yh');
            $withdraw_h = $this->request->request('withdraw_h');
            $withdraw_sf = $this->request->request('withdraw_sf');
            $withdraw_s = $this->request->request('withdraw_s');
            if (!$withdraw_yh || !$withdraw_h || !$withdraw_sf || !$withdraw_s) $this->error('请将银行信息填写完整');
            $user->withdraw_yh = $withdraw_yh;
            $user->withdraw_h = $withdraw_h;
            $user->withdraw_s = $withdraw_s;
            $user->withdraw_sf = $withdraw_sf;
        }
        $user->save();
        $this->success();
    }

    /**
     * 修改邮箱
     * 
     * @param string $email 邮箱
     * @param string $captcha 验证码
     */
    public function changeemail()
    {
        $user = $this->auth->getUser();
        $email = $this->request->post('email');
        $captcha = $this->request->request('captcha');
        if (!$email || !$captcha)
        {
            $this->error(__('Invalid parameters'));
        }
        if (!Validate::is($email, "email"))
        {
            $this->error(__('Email is incorrect'));
        }
        if (\app\common\model\User::where('email', $email)->where('id', '<>', $user->id)->find())
        {
            $this->error(__('Email already exists'));
        }
        $result = Ems::check($email, $captcha, 'changeemail');
        if (!$result)
        {
            $this->error(__('Captcha is incorrect'));
        }
        $verification = $user->verification;
        $verification->email = 1;
        $user->verification = $verification;
        $user->email = $email;
        $user->save();

        Ems::flush($email, 'changeemail');
        $this->success();
    }

    /**
     * 修改手机号
     * 
     * @param string $email 手机号
     * @param string $captcha 验证码
     */
    public function changemobile()
    {
        $user = $this->auth->getUser();
        $mobile = $this->request->request('new_mobile');
        $captcha = $this->request->request('new_captcha');
        $oldcaptcha = $this->request->request('old_captcha');
        if (!$mobile || !$captcha || !$oldcaptcha)
        {
            $this->error(__('Invalid parameters'));
        }
        if (!Validate::regex($mobile, "^1\d{10}$"))
        {
            $this->error(__('Mobile is incorrect'));
        }
        if (\app\common\model\User::where('mobile', $mobile)->where('id', '<>', $user->id)->find())
        {
            $this->error(__('Mobile already exists'));
        }
        $result = Sms::check($mobile, $captcha, 'changemobile');
        if (!$result)
        {
            $this->error(__('新手机验证码错误'));
        }
        $oldresult = Sms::check($user['mobile'], $oldcaptcha, 'old');
        if (!$oldresult)
        {
            $this->error(__('旧手机验证码错误'));
        }
        $verification = $user->verification;
        $verification->mobile = 1;
        $user->verification = $verification;
        $user->mobile = $mobile;
        $user->save();

        Sms::flush($mobile, 'changemobile');
        $this->success();
    }

    /**
     * 更换密钥
     */
    public function replaceapi()
    {
        $user = $this->auth->getUser();
        if (cache(md5('replaceapi'.$user->id))) $this->error('您今天已经更换过密钥！请明天再试');
        $get_api_info = get_api_info();
        $user->api_id = $get_api_info['api_id'];
        $user->api_key = $get_api_info['api_key'];
        $user->save();
        cache(md5('replaceapi'.$user->id),true,86400);
        return json(['code'=>1,'msg'=>'更换成功！','data'=>['api_id'=>$get_api_info['api_id'] ,'api_key'=>$get_api_info['api_key'] ]]);
    }

    /**
     * 第三方登录
     * 
     * @param string $platform 平台名称
     * @param string $code Code码
     */
    public function third()
    {
        $url = url('user/index');
        $platform = $this->request->request("platform");
        $code = $this->request->request("code");
        $config = get_addon_config('third');
        if (!$config || !isset($config[$platform]))
        {
            $this->error(__('Invalid parameters'));
        }
        $app = new \addons\third\library\Application($config);
        //通过code换access_token和绑定会员
        $result = $app->{$platform}->getUserInfo(['code' => $code]);
        if ($result)
        {
            $loginret = \addons\third\library\Service::connect($platform, $result);
            if ($loginret)
            {
                $data = [
                    'userinfo'  => $this->auth->getUserinfo(),
                    'thirdinfo' => $result
                ];
                $this->success(__('Logged in successful'), $data);
            }
        }
        $this->error(__('Operation failed'), $url);
    }

    /**
     * 重置密码
     * 
     * @param string $mobile 手机号
     * @param string $newpassword 新密码
     * @param string $captcha 验证码
     */
    public function resetpwd()
    {
        $type = $this->request->request("type");
        $mobile = $this->request->request("mobile");
        $email = $this->request->request("email");
        $newpassword = $this->request->request("newpassword");
        $captcha = $this->request->request("captcha");
        if (!$newpassword || !$captcha)
        {
            $this->error(__('Invalid parameters'));
        }
        if ($type == 'mobile')
        {
            if (!Validate::regex($mobile, "^1\d{10}$"))
            {
                $this->error(__('Mobile is incorrect'));
            }
            $user = \app\common\model\User::getByMobile($mobile);
            if (!$user)
            {
                $this->error(__('User not found'));
            }
            $ret = Sms::check($mobile, $captcha, 'resetpwd');
            if (!$ret)
            {
                $this->error(__('Captcha is incorrect'));
            }
            Sms::flush($mobile, 'resetpwd');
        }
        else
        {
            if (!Validate::is($email, "email"))
            {
                $this->error(__('Email is incorrect'));
            }
            $user = \app\common\model\User::getByEmail($email);
            if (!$user)
            {
                $this->error(__('User not found'));
            }
            $ret = Ems::check($email, $captcha, 'resetpwd');
            if (!$ret)
            {
                $this->error(__('Captcha is incorrect'));
            }
            Ems::flush($email, 'resetpwd');
        }
        //模拟一次登录
        $this->auth->direct($user->id);
        $ret = $this->auth->changepwd($newpassword, '', true);
        if ($ret)
        {
            $this->success(__('Reset password successful'));
        }
        else
        {
            $this->error($this->auth->getError());
        }
    }

}
