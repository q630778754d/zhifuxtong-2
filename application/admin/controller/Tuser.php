<?php

namespace app\admin\controller;

use app\common\controller\Backend;

/**
 * 会员管理
 *
 * @icon fa fa-user
 */
class Tuser extends Backend
{

    /**
     * @var \app\admin\model\User
     */
    protected $model = null;

    public function _initialize()
    {
        parent::_initialize();
        $this->model = db('user');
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
            list($where, $sort, $order, $offset, $limit) = $this->buildparams();
            $total = $this->model
                    ->where($where)
                    ->order($sort, $order)
                    ->field('id,status,money,withdraw,api_id,qq,mobile,email')
                    ->count();
            $list = $this->model
                    ->where($where)
                    ->order($sort, $order)
                    ->limit($offset, $limit)
                    ->field('id,status,money,withdraw,api_id,qq,mobile,email')
                    ->select();

            $result = array("total" => $total, "rows" => $list);

            return json($result);
        }
        return $this->view->fetch();
    }
	
  public function status()
    {
        if ($this->request->isPost()) {
            $id = input('post.ids');
            $res = $this->model->where(['id'=>$id])->find();
            if (!$res) $this->error('选项不存在！');
            $status = $res['status'] == 'normal' ? 'hidden' : 'normal';
            $this->model->where(['id'=>$id])->update(['status'=>$status]);
            $this->success();
        }
    }
  
  public function withdraw()
    {
        if ($this->request->isPost()) {
            $id = input('post.ids');
            $res = $this->model->where(['id'=>$id])->find();
            if (!$res) $this->error('选项不存在！');
            $status = $res['withdraw'] == 1 ? 0 : 1;
            $this->model->where(['id'=>$id])->update(['withdraw'=>$status]);
            $this->success();
        }
    }
}
