define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'pages/index',
        add_url: 'pages/add',
        edit_url: 'pages/edit',
        delete_url: 'pages/delete',
        export_url: 'pages/export',
        modify_url: 'pages/modify',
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
                    {field: 'title', title: '文章标题'},
                    {field: 'kind', title: '文章类型', selectList: Config.kindList},
                    {field: 'image', title: '图片', templet: ea.table.image, search: false},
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