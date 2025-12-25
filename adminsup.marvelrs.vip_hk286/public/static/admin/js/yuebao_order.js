define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'yuebao_order/index',
        add_url: 'yuebao_order/add',
        edit_url: 'yuebao_order/edit',
        delete_url: 'yuebao_order/delete',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'uname', title: '用户名'},
                    {field: 'money', title: '金额'},
                    {field: 'lixi', title: '收益'},
                    {field: 'num', title: '周期(天)'},
                    {field: 'bili', title: '佣金比例(%)'},
                    {field: 'status', title: '状态', selectList: {0:'未完成',1:'已完成'}},
                    {field: 'add_time', title: '添加时间'},
                    {field: 'jiesuan_time', title: '结算时间', search: false},
                    // {width: 120, title: '操作', templet: ea.table.tool},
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