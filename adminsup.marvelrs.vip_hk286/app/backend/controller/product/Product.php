<?php

namespace app\backend\controller\product;

use app\common\controller\AdminController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;

/**
 * @ControllerAnnotation(title="产品管理")
 */
class Product extends AdminController
{

    use \app\admin\traits\Curd;

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\backend\model\product\Product();

        $settleTypeList = $this->model->getSettleTypeList();
        $statusList = $this->model->getStatusList();

        $this->assign('settleTypeList', $settleTypeList);
        $this->assign('statusList', $statusList);
        $this->assignconfig('settleTypeList', $settleTypeList);
        $this->assignconfig('statusList', $statusList);
    }


    /**
     * @NodeAnotation(title="活动设置")
     */
    public function activity($id)
    {
        $row = $this->model->find($id);
        $activity = \app\backend\model\product\ProductActivity::where('product_id', $row->id)->order('id desc')->find();
        if ($this->request->isPost()) {
            $post = $this->request->post();
            $rule = [
                'status|状态' => 'require|in:0,1',
            ];
            $this->validate($post, $rule);

            try {
                if ($activity) {
                    $post['id'] = $activity->id;
                    $save = $activity->save($post);
                } else {
                    $post['product_id'] = $row->id;
                    $save = \app\backend\model\product\ProductActivity::create($post);
                }

            } catch (\Exception $e) {
                $this->error('保存失败:'.$e->getMessage());
            }
            $save ? $this->success('保存成功') : $this->error('保存失败');
        }

        $this->assign('row', $row);
        $this->assign('activity', $activity);
        return $this->fetch();
    }
}