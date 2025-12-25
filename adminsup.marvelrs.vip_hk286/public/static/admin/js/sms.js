define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'sms/index',
        add_url: 'sms/add',
        edit_url: 'sms/edit',
        delete_url: 'sms/delete',
        export_url: 'sms/export',
        modify_url: 'sms/modify',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'event', title: '事件', selectList: Config.eventList},
                    {field: 'mobile', title: '手机号'},
                    {field: 'code', title: '验证码'},
                    {field: 'times', title: '验证次数', search: false},
                    {field: 'ip', title: 'IP'},
                    {field: 'createtime', title: '创建时间', search: 'range', templet: ea.table.date},
                    {width: 100, title: '操作', templet: ea.table.tool, operat: ['delete']}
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