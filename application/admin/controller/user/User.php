<?php

namespace app\admin\controller\user;

use app\common\controller\Backend;

/**
 * 会员管理
 *
 * @icon fa fa-user
 */
class User extends Backend
{

    protected $relationSearch = true;


    /**
     * @var \app\admin\model\User
     */
    protected $model = null;

    public function _initialize()
    {
        parent::_initialize();
        $this->model = model('User');
    }
	public function danger(){
    	$res = $this->model->where('id',$this->request->param('ids'))->find();
      	if(!$res) $this->error('用户不存在');
      	$url = config('site.danger_url').'create?api_id='.config('site.danger_id').'&api_key='.config('site.danger_key').'&qq='.$res['qq'].'&mobile='.$res['mobile'].'&card='.$res['withdraw_account'].'&name='.$res['withdraw_name'].'&email='.$res['email'].'&cause='.$this->request->param('cause');
    	$a = getCurl(['url'=>$url]);
      	$j = json_decode($a,true);
      if($j['code']){
      	$this->success('拉黑成功！');
      }else{
        $this->error($j['msg']);
      }
    }
   public function field()
    {
        $id = input('ids');
        $field = input('field');
        $value = input('value');
        $res = $this->model->where(['id'=>$id])->find();
        if (!$res) $this->error('选项不存在！');
        $this->model->where(['id'=>$id])->update([$field=>$value]);
     if($field=='agent' && $value.''=='1'){
       $random = function ($length, $numeric = 0) {
        $seed = base_convert(md5(microtime().$_SERVER['DOCUMENT_ROOT']), 16, $numeric ? 10 : 35);
        $seed = $numeric ? (str_replace('0', '', $seed).'012340567890') : ($seed.'zZ'.strtoupper($seed));
        $hash = '';
        $max = strlen($seed) - 1;
        for($i = 0; $i < $length; $i++) {
            $hash .= $seed{mt_rand(0, $max)};
        }
        return $hash;
    };
     $this->model->where(['id'=>$id])->update(['agent_mark'=>$random(6)]);
     }
        return json(['code'=>1,'msg'=>'操作成功','id'=>$id]);
    }
    /**
     * 查看
     */
    public function index()
    {
        //设置过滤方法
        $this->request->filter(['strip_tags']);
        if ($this->request->isAjax())
        {
            //如果发送的来源是Selectpage，则转发到Selectpage
            if ($this->request->request('keyField'))
            {
                return $this->selectpage();
            }
            list($where, $sort, $order, $offset, $limit) = $this->buildparams();
            $total = $this->model
                    ->with('group')
                    ->where($where)
                    ->order($sort, $order)
                    ->count();
            $list = $this->model
                    ->with('group')
                    ->where($where)
                    ->order($sort, $order)
                    ->limit($offset, $limit)
                    ->select();
            foreach ($list as $k => $v)
            {
                $v->hidden(['password', 'salt']);
                $v['md5'] = md5(md5($v['id']).md5($v['salt']).THE_TIME);
            }
            $result = array("total" => $total, "rows" => $list);

            return json($result);
        }
        return $this->view->fetch();
    }

    public function nouser(){
        $this->request->filter(['strip_tags']);
        if ($this->request->isAjax())
        {
            $list = $this->model->select();
            foreach ($list as $k => $v)
            {
                $v->hidden(['password', 'salt']);
                $v['md5'] = md5(md5($v['id']).md5($v['salt']).THE_TIME);
            }
            $data = [];
            foreach ($list as $a => $b) {
                $oc = db('pay_order')->where(['status'=>1,'uid'=>$b['id']])->count();
                if ($oc<=0) $data[] = $b;
            }
            $result = array("total" => count($data), "rows" => $data);

            return json($result);
        }
        return $this->view->fetch();
    }

    /**
     * 编辑
     */
    public function edit($ids = NULL)
    {
        $row = $this->model->get($ids);
        if (!$row)
            $this->error(__('No Results were found'));
        $this->view->assign('groupList', build_select('row[group_id]', \app\admin\model\UserGroup::column('id,name'), $row['group_id'], ['class' => 'form-control selectpicker']));
        return parent::edit($ids);
    }

    public function exc()
    {
        $type = input('type') == '1' ? '1' : '0';
        $action = input('action');
        $list = $this->model->select();
        foreach ($list as $k => $v) {
            $this->model->where(['id'=>$v['id']])->update([$action=>$type]);
        }
        $this->success();
    }

    /**
     * 添加
     */
    public function add()
    {
        if ($this->request->isPost()) {
            $params = $this->request->post("row/a");
            if ($params) {
                if ($this->dataLimit && $this->dataLimitFieldAutoFill) {
                    $params[$this->dataLimitField] = $this->auth->id;
                }
                try {
                    //是否采用模型验证
                    if ($this->modelValidate) {
                        $name = str_replace("\\model\\", "\\validate\\", get_class($this->model));
                        $validate = is_bool($this->modelValidate) ? ($this->modelSceneValidate ? $name . '.add' : $name) : $this->modelValidate;
                        $this->model->validate($validate);
                    }
                    $res = $this->model->where(['username'=>$params['username']])->find();
                    if($res) $this->error('用户名重复！');
                    $res = $this->model->where(['mobile'=>$params['mobile']])->find();
                    if($res) $this->error('手机号重复！');
                    $get_api_info = get_api_info();
                    $params['api_id'] = $get_api_info['api_id'];
                    $params['api_key'] = $get_api_info['api_key'];
                    $params['salt'] = rand(111,999);
                    $params['password'] = md5(md5($params['password']) . $params['salt']);
                    $result = $this->model->allowField(true)->save($params);
                    if ($result !== false) {
                        $this->success();
                    } else {
                        $this->error($this->model->getError());
                    }
                } catch (\think\exception\PDOException $e) {
                    $this->error($e->getMessage());
                } catch (\think\Exception $e) {
                    $this->error($e->getMessage());
                }
            }
            $this->error(__('Parameter %s can not be empty', ''));
        }
        return $this->view->fetch();
    }
  
  public function x(){
    $id = $this->request->param('id');
    db('user')->where('id',$id)->update(['x'=>1]);
    $this->success();
  }
	public function x2(){
    $id = $this->request->param('id');
    db('user')->where('id',$id)->update(['x'=>0]);
    $this->success();
  }
  public function xx(){
    $id = $this->request->param('id');
    $value = $this->request->param('value');
    db('user')->where('id',$id)->update(['x'=>2,'x_b'=>$value]);
    $this->success();
  }

}
