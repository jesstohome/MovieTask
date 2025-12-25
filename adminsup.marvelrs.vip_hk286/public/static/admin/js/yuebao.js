define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'yuebao/index',
        add_url: 'yuebao/add',
        edit_url: 'yuebao/edit',
        delete_url: 'yuebao/delete',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                defaultToolbar: ['search'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'num', title: '周期(天)'},
                    {field: 'bili', title: '佣金比例(%)'},
                    {field: 'min_money', title: '最小存入额度'},
                    {field: 'max_money', title: '最大存入额度'},
                    {field: 'add_time', title: '添加时间', search: false},
                    {width: 120, title: '操作', templet: ea.table.tool},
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