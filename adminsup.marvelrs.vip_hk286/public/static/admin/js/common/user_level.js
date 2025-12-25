define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'common.user_level/index',
        add_url: 'common.user_level/add',
        edit_url: 'common.user_level/edit',
        delete_url: 'common.user_level/delete',
        export_url: 'common.user_level/export',
        modify_url: 'common.user_level/modify',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID'},
                    {field: 'level', title: '等级'},
                    {field: 'title', title: '名称'},
                    {field: 'icon', title: '图标', templet: ea.table.image},
                    {field: 'image', title: '图片', templet: ea.table.image},
                    {field: 'min_amount', title: '最低余额'},
                    {field: 'earn_rate', title: '佣金比例'},
                    {field: 'order_num', title: '订单数量'},
                    {field: 'upgrade_money', title: '升级余额'},
                    {field: 'sort', title: '排序', edit: 'text'},
                    {field: 'create_time', title: '创建时间', hide: true},
                    // {field: 'min_withdraw', title: '最低提现限制'},
                    // {field: 'max_withdraw', title: '最大提现限制'},
                    {width: 150, title: '操作', templet: ea.table.tool},
                ]],
            });

            ea.listen();
        },
        add: function () {
            ea.listen();
        },
        edit: function () {
            ea.listen();
        },
    };
    return Controller;
});