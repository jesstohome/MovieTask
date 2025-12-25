define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'city/index',
        add_url: 'city/add',
        edit_url: 'city/edit',
        update_app_url: 'city/updateAppData',
        delete_url: 'city/delete',
        export_url: 'city/export',
        modify_url: 'city/modify',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                defaultToolbar: ['search'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'name', title: '名称'},
                    {field: 'pid', title: '父级ID'},
                    {field: 'code', title: '行政代码'},
                    {field: 'citycode', title: '城市编码'},
                    {field: 'lng', title: '经度', search: false},
                    {field: 'lat', title: '纬度', search: false},
                    {field: 'level', title: '级别', search: false},
                    {field: 'initial', title: '首字母'},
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