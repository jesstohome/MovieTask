define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'system.version/index',
        add_url: 'system.version/add',
        edit_url: 'system.version/edit',
        delete_url: 'system.version/delete',
        export_url: 'system.version/export',
        modify_url: 'system.version/modify',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                modifyReload: true,
                toolbar: ['refresh', 'add', 'export'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'title', title: '版本标题'},
                    {field: 'version', title: '版本号'},
                    {field: 'images', title: '图片(多张)', search: false, hide: true, templet: ea.table.image},
                    {field: 'sort', title: '排序', edit: 'text', search: false},
                    {field: 'status', title: '状态', selectList: Config.statusList, templet: ea.table.select},
                    {field: 'create_time', title: '添加时间', search: 'range'},
                    {width: 250, title: '操作', templet: ea.table.tool},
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