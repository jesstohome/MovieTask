define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'user.order_earn_log/index',
        add_url: 'user.order_earn_log/add',
        edit_url: 'user.order_earn_log/edit',
        delete_url: 'user.order_earn_log/delete',
        export_url: 'user.order_earn_log/export',
        modify_url: 'user.order_earn_log/modify',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'user.nickname', title: '会员用户'},
                    {field: 'puser.nickname', title: '邀请人'},
                    {field: 'order_sn', title: '订单号'},
                    {field: 'adddate', title: '添加日期', search: 'range'},
                    {field: 'money', title: '收益金额', search: false},
                    {field: 'status', title: '状态', selectList: Config.statusList},
                    {field: 'memo', title: '备注信息', hide: true},
                    {field: 'create_time', title: '添加时间', search: 'range'},
                    // {width: 250, title: '操作', templet: ea.table.tool},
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