define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'product.product/index',
        add_url: 'product.product/add',
        edit_url: 'product.product/edit',
        delete_url: 'product.product/delete',
        export_url: 'product.product/export',
        modify_url: 'product.product/modify',
        activity_url: 'product.product/activity',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh', 'add', 'delete'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'title', title: '产品名称'},
                    {field: 'image', title: '图片', templet: ea.table.image, search: false},
                    {field: 'price', title: '价格', search: false},
                    {field: 'level', title: '会员等级', selectList: {1: 'LV1', 2: 'LV2', 3: 'LV3', 4: 'LV4', 5: 'LV5', 6: 'LV6'}},
                    // {field: 'day_earn', title: '日收益', search: false},
                    // {field: 'month_earn', title: '月分红', search: false},
                    // {field: 'days', title: '周期', search: false},
                    // {field: 'stock', title: '库存', search: false},
                    // {field: 'sale_nums', title: '销量', search: false},
                    // {field: 'activity_id', title: '活动设置', search: false, templet: function (data) {
                    //     return !data.activity_id || data.activity_id == 0 ? '未设置' : '已设置';
                    // }},
                    // {field: 'settle_type', title: '结算方式', selectList: Config.settleTypeList},
                    {field: 'sort', title: '排序', edit: 'text', search: false},
                    {field: 'status', title: '状态', selectList: Config.statusList},
                    {field: 'create_time', title: '创建时间', search: 'range'},
                    {width: 150, title: '操作', templet: ea.table.tool},
                    // {width: 180, title: '操作', templet: ea.table.tool, operat: [
                    //     [{
                    //         text: '活动设置',
                    //         url: init.activity_url,
                    //         method: 'open',
                    //         auth: 'activity',
                    //         hide: true,
                    //         class: 'layui-btn layui-btn-xs layui-btn-normal',
                    //     }],
                    //     'edit',
                    //     'delete'
                    // ]},
                ]],
            });

            ea.listen();
        },
        add: function () {
            ea.listen();

            layui.use('laydate', function() {
                var laydate = layui.laydate;
                //日期范围
                laydate.render({
                    elem: '#test6'
                    //设置开始日期、日期日期的 input 选择器
                    //数组格式为 2.6.6 开始新增，之前版本直接配置 true 或任意分割字符即可
                    , range: ['#startDate', '#endDate']
                });
            });
        },
        edit: function () {
            ea.listen();
            
            layui.use('laydate', function() {
                var laydate = layui.laydate;
                //日期范围
                laydate.render({
                    elem: '#test6'
                    //设置开始日期、日期日期的 input 选择器
                    //数组格式为 2.6.6 开始新增，之前版本直接配置 true 或任意分割字符即可
                    , range: ['#startDate', '#endDate']
                });
            });
        },
        activity: function () {
            ea.listen();
        },
    };
    return Controller;
});