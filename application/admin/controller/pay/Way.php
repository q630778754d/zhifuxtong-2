<?php

namespace app\admin\controller\pay;

use app\common\controller\Backend;

class Way extends Backend
{
    
    protected $model = null;

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new \app\common\model\PayWay;
        $this->view->assign("statusList", $this->model->getStatusList());
        $this->view->assign("typeList", $this->model->getTypeList());
    }

    /**
     * 查看
     */
    public function index()
    {
        //设置过滤方法
        $this->request->filter(['strip_tags']);
        $config = $this->request->get('config');
        $config = $config == '1' ? true : false;
        if ($this->request->isAjax()) {
            //如果发送的来源是Selectpage，则转发到Selectpage
            if ($this->request->request('keyField')) {
                return $this->selectpage();
            }
            list($where, $sort, $order, $offset, $limit) = $this->buildparams();
            $total = $this->model
                ->where($where)
                ->order($sort, $order)
                ->count();

            $list = $this->model
                ->where($where)
                ->order($sort, $order)
                ->limit($offset, $limit)
                ->select();

            $list = collection($list)->toArray();
            foreach ($list as $k => &$v) {
            	$v['config'] = json_decode($v['config'],true);
            	$text = '';
            	foreach ($v['config'] as $a => $b) {
            		$a = camelize($a);
            		$a = ucfirst($a);
            		if ($a == 'H5') {
            			$b = $b=='1'?'开启':'关闭';
            		}
                    if ($a == 'Type') {
                        if ($b == 'easy') $b = '易支付';
                        if ($b == 'auth') $b = '官方';
                        if ($b == 'mayi') $b = '讯飞支付';
                        if ($b == 'hz') $b = '互众支付';
                        if ($b == 'yc') $b = '优畅支付';
                      	if ($b == 'qqdo') $b = '钱包D0';
                    }
            		$text.=$a.'（'.$b.'） - ';
            	}
            	$text = trim($text);
            	$text = trim($text,'-');
            	$text = trim($text);
            	$v['config'] = $text;

                if (!$config) { // 显示数据
                    $v['today_money'] = db('pay_order')->where(['status'=>1,'way'=>$v['id']])->whereTime('createtime', 'today')->sum('money').' 元';
                    $v['today_realmoney'] = db('pay_order')->where(['status'=>1,'way'=>$v['id']])->whereTime('createtime', 'today')->sum('realmoney').' 元';
                    $v['today_count'] = db('pay_order')->where(['status'=>1,'way'=>$v['id']])->whereTime('createtime', 'today')->count();

                    $v['today_count_b'] = db('pay_order')->where(['way'=>$v['id']])->whereTime('createtime', 'today')->count();
                    if ($v['today_count_b'] == 0) {
                        $v['today_b'] = '0 %';
                    }else{
                        $v['today_b'] = round($v['today_count']/$v['today_count_b']*100,2).' %';
                    }
                    $v['today_count'] = $v['today_count'].' 条';

                }
            }
            $result = array("total" => $total, "rows" => $list);

            return json($result);
        }
        $this->assignconfig('C',$config);
        $this->assignconfig('M',$config?false:true);
        $this->assign('C',$config);
        return $this->view->fetch();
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
                    $params['config'] = json_encode($params['config'], JSON_UNESCAPED_UNICODE);
                    $params['sort'] = 50;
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

    /**
     * 编辑
     */
    public function edit($ids = NULL)
    {
        $row = $this->model->get($ids);
        if (!$row)
            $this->error(__('No Results were found'));
        $adminIds = $this->getDataLimitAdminIds();
        if (is_array($adminIds)) {
            if (!in_array($row[$this->dataLimitField], $adminIds)) {
                $this->error(__('You have no permission'));
            }
        }
        if ($this->request->isPost()) {
            $params = $this->request->post("row/a");
            if ($params) {
                try {
                    //是否采用模型验证
                    if ($this->modelValidate) {
                        $name = str_replace("\\model\\", "\\validate\\", get_class($this->model));
                        $validate = is_bool($this->modelValidate) ? ($this->modelSceneValidate ? $name . '.edit' : $name) : $this->modelValidate;
                        $row->validate($validate);
                    }
                    $params['config'] = json_encode($params['config'], JSON_UNESCAPED_UNICODE);
                    $result = $row->allowField(true)->save($params);
                    if ($result !== false) {
                        $this->success();
                    } else {
                        $this->error($row->getError());
                    }
                } catch (\think\exception\PDOException $e) {
                    $this->error($e->getMessage());
                } catch (\think\Exception $e) {
                    $this->error($e->getMessage());
                }
            }
            $this->error(__('Parameter %s can not be empty', ''));
        }
        $this->view->assign("row", $row);
        $config = json_decode($row['config'],true);
        foreach ($config as $k => $v) {
        	$this->assignconfig($k, $v);
        }
        $this->view->assign("type", $config['type']);
        $this->view->assign("way_config", $config);
        $this->assignconfig('type', $row['type']);
        return $this->view->fetch();
    }

}
