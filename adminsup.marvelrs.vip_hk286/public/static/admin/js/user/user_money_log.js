define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'user.user_money_log/index',
        add_url: 'user.user_money_log/add',
        edit_url: 'user.user_money_log/edit',
        delete_url: 'user.user_money_log/delete',
        export_url: 'user.user_money_log/export',
        modify_url: 'user.user_money_log/modify',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'user.username', title: '会员用户'},
                    {field: 'user.mobile', title: '手机号'},
                    {field: 'kind', title: '资金类型', selectList: Config.kindList},
                    {field: 'before_money', title: '变动前金额', search: false},
                    {field: 'money', title: '变动金额', search: false},
                    {field: 'after_money', title: '变动后金额', search: false},
                    {field: 'memo', title: '备注信息', hide: true},
                    // {field: 'order_id', title: '订单ID'},
                    // {field: 'extend', title: '扩展信息'},
                    {field: 'is_system', title: '系统操作', selectList: {0: '否', 1: '是'}},
                    {field: 'admin_name', title: '操作管理员', hide: true},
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