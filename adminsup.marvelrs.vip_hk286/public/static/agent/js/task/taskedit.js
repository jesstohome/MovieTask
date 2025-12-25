define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'task.taskedit/index',
        add_url: 'task.taskedit/add',
        edit_url: 'task.taskedit/edit',
        delete_url: 'task.taskedit/delete',
        export_url: 'task.taskedit/export',
        modify_url: 'task.taskedit/modify',
    };

    var Controller = {

        index: function () {
            if (Config.task_id) {
                searchWhere.filter = JSON.stringify({u_task_id: Config.task_id});
                searchWhere.op = JSON.stringify({u_task_id: '='});
            }
            ea.table.render({
                init: init,
                 where: searchWhere,
                 toolbar:['refresh',[{
                     text: '添加',
                     url: init.add_url + '?task_id=' + Config.task_id + '&user_id=' + Config.user_id,
                     method: 'open',
                     class: 'layui-btn layui-btn-normal layui-btn-sm',
                     icon: 'fa fa-plus',
                 }]],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'id',search:false},
                    {field: 'u_task_id', title: '用户绑定策略ID'},
                    {field: 'user_id', title: '用户'},
                    {field: 'image', title: '商品图片', templet: ea.table.image},
                    {field: 'name', title: '商品名'},
                    {field: 'from', title: '来自'},
                    {field: 'sort', title: '排序', edit: 'text'},
                    {field: 'price', title: '价格'},
                    {field: 'number', title: '数量'},
                    {field: 'status', title: '状态', selectList: {1:'未付款',2:'已付款',3:'冻结'}},
                    {field: 'create_time', title: '创建时间'},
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