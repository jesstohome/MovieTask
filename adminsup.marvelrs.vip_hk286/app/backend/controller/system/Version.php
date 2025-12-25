<?php

namespace app\backend\controller\system;

use app\common\controller\AdminController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use EasyAdmin\tool\CommonTool;
use jianyan\excel\Excel;
use think\App;
use think\facade\Db;

/**
 * @ControllerAnnotation(title="系统版本")
 */
class Version extends AdminController
{

    use \app\admin\traits\Curd;

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\backend\model\SystemVersion();

        $statusList = $this->model->getStatusList();
        $this->assign('statusList', $statusList);
        $this->assignconfig('statusList', $statusList);
    }


    /**
     * @NodeAnotation(title="导出")
     */
    public function export()
    {
        list($page, $limit, $where) = $this->buildTableParames();
        $header = [
            [
                0 => '版本号',
                1 => 'version'
            ],
            [
                0 => '版本标题',
                1 => 'title'
            ],
            [
                0 => '更新内容',
                1 => 'content'
            ],
            [
                0 => '版本图片',
                1 => 'images'
            ],
            [
                0 => '状态',
                1 => 'status_text'
            ],
            [
                0 => '添加时间',
                1 => 'create_time'
            ],
        ];
        $list = $this->model
            ->where($where)
            ->limit(100000)
            ->order('sort desc, id desc')
            ->select()->append(['status_text'])->toArray();
        foreach ($list as $key => $item) {
            $list[$key]['content'] = htmlspecialchars_decode($item['content']);
        }
        return Excel::exportData($list, $header, '版本记录', 'xlsx');
    }
}