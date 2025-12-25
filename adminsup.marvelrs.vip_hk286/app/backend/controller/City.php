<?php

namespace app\backend\controller;

use app\common\controller\AdminController;
use EasyAdmin\annotation\ControllerAnnotation;
use EasyAdmin\annotation\NodeAnotation;
use think\App;
use think\facade\Db;

/**
 * @ControllerAnnotation(title="城市管理")
 */
class City extends AdminController
{

    use \app\admin\traits\Curd;

    protected $sort = [
        'pid' => 'asc',
        'id'   => 'asc',
    ];

    public function __construct(App $app)
    {
        parent::__construct($app);

        $this->model = new \app\backend\model\City();
        
    }


    /**
     * @NodeAnotation(title="更新APP端城市数据文件")
     */
    public function updateAppData()
    {
        $province = $this->model->where('pid', 1)->field('id,name as label, code as value')->order('code asc')->select();
        $provinces = [];
        foreach ($province as $v) {
            $city = $this->model->where('pid', $v['id'])->field('id,name as label, code as value')->order('code asc')->select();
            $citys = [];
            foreach ($city as $vv) {
                $vv['children'] = $this->model->where('pid', $vv['id'])->field('name as label, code as value')->order('code asc')->select();
                unset($vv['id']);
                $citys[] = $vv;
            }
            $v['children'] = $citys;
            unset($v['id']);
            $provinces[] = $v;
        }

        file_put_contents(ROOT_PATH.'public/ccodedata.json', json_encode(['cityjson'=>$provinces], JSON_UNESCAPED_UNICODE));

        $this->success('更新成功');
    }


    /**
     * @NodeAnotation(title="获取城市列表")
     */
    public function get_city($code, $level=1)
    {
        $city = $this->model->where('code', $code)->where('level', $level)->find();
        $list = Db::name('city')->where('pid', $city['id'])->field("id,name,code as value")->order('code asc')->select()->toArray();

        return json($list);
    }
}