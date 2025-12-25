define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'common.banner/index',
        add_url: 'common.banner/add',
        edit_url: 'common.banner/edit',
        delete_url: 'common.banner/delete',
        export_url: 'common.banner/export',
        modify_url: 'common.banner/modify',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh', 'add'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'lang', title: '语言', selectList: Config.languageList},
                    {field: 'kind', title: '位置', selectList: Config.kindList},
                    {field: 'title', title: '标题名称'},
                    {field: 'image', title: '图片', templet: ea.table.image, search: false},
                    {field: 'url', title: '链接', hide: true},
                    {field: 'sort', title: '排序', edit: 'text', search: false},
                    {field: 'status', title: '状态', selectList: Config.statusList},
                    {field: 'create_time', title: '创建时间', search: 'range'},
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