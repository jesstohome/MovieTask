define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'common.services/index',
        add_url: 'common.services/add',
        edit_url: 'common.services/edit',
        delete_url: 'common.services/delete',
        export_url: 'common.services/export',
        modify_url: 'common.services/modify',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'kind', title: '客服类型'},
                    {field: 'nickname', title: '昵称'},
                    {field: 'avatar', title: '头像', search: false, templet: ea.table.image},
                    {field: 'linkurl', title: '客服链接'},
                    {field: 'online', title: '在线状态', selectList: {0: '在线', 1: '离线'}, templet: ea.table.switch},
                    {field: 'sort', title: '排序', edit: 'text', search: false},
                    {field: 'status', title: '状态', templet: ea.table.switch},
                    {field: 'create_time', title: '添加时间', search: 'range'},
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