<?php

namespace app\admin\controller\order;

use app\common\controller\AdminController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;

/**
 * @ControllerAnnotation(title="提现订单")
 */
class OrderCash extends AdminController
{

    use \app\admin\traits\Curd;

    protected $relationSearch = true;

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\admin\model\order\OrderCash();

        $this->assignconfig('paytypeList', $this->model->getPaytypeList());
        $this->assignconfig('statusList', $this->model->getStatusList());

    }


    /**
     * @NodeAnotation(title="列表")
     */
    public function index()
    {
        if ($this->request->isAjax()) {
            if (input('selectFields')) {
                return $this->selectList();
            }
            list($page, $limit, $where) = $this->buildTableParames();
            $count = $this->model
                ->withJoin(['user', 'puser'], 'LEFT')
                ->where($where)
                ->count();
            $list = $this->model
                ->withJoin(['user'=>['id', 'nickname', 'username'], 'puser'=>['id', 'nickname', 'username']], 'LEFT')
                ->where($where)
                ->page($page, $limit)
                ->order($this->sort)
                ->select();
            $data = [
                'code'  => 0,
                'msg'   => '',
                'count' => $count,
                'data'  => $list,
            ];
            return json($data);
        }
        return $this->fetch();
    }


    /**
     * @NodeAnotation(title="详情")
     */
    public function detail($id)
    {
        $row = $this->model->find($id);
        empty($row) && $this->error('数据不存在');
        if ($this->request->isPost()) {
            $state = $this->request->post('state/s');
            $reason = $this->request->post('reason/s');
            $trans_type = $this->request->post('trans_type/s');
            $adminName = (session('admin.name') ? session('admin.name') : session('admin.username')).'(ID:'.session('admin.id').')';

            $file = fopen(__DIR__.'/cashlock.txt','w+');
            //加锁
            if(flock($file,LOCK_EX))
            {
                $OrderCash = new \app\common\model\OrderCash();
                try {
                    $result = $OrderCash->cashAudit($id, $state, $reason, ['admin_name'=>$adminName, 'trans_type'=>$trans_type]);
                } catch (\Exception $e) {
                    flock($file,LOCK_UN);//解锁
                    //关闭文件
                    fclose($file);
                    $this->error('提交失败1:'.$e->getMessage());
                }

                flock($file,LOCK_UN);//解锁
            }
            //关闭文件
            fclose($file);

            $result ? $this->success('提交成功') : $this->error('提交失败:'.$OrderCash->getError());
        }
        $this->assign('row', $row);
        return $this->fetch();
    }


    /**
     * @NodeAnotation(title="转账查询")
     */
    public function query($id)
    {
        $row = $this->model->find($id);
        empty($row) && $this->error('数据不存在');

        if ($row->trans_type == 'sep') {
            $pay = new \app\common\service\PayBxService('', 'cash');
        } elseif ($row->trans_type == 'qe') {
            $pay = new \app\common\service\PayQeService('', 'cash');
        } elseif ($row->trans_type == 'entpay') {
            $pay = new \app\common\service\PayEntService('', 'cash');
        } elseif ($row->trans_type == 'glpay') {
            $pay = new \app\common\service\PayGlService('', 'cash');
        }

        $result = $pay->cashQuery($row);

        $this->success('查询成功'.$result);
    }
}