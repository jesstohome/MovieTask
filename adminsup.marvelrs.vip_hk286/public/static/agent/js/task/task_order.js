define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'task.task_order/index',
        add_url: 'task.task_order/add',
        edit_url: 'task.task_order/edit',
        delete_url: 'task.task_order/delete',
        export_url: 'task.task_order/export',
        modify_url: 'task.task_order/modify',
    };

    var Controller = {

        index: function () {
            if (Config.user_id && Config.u_task_id) {
                searchWhere.filter = JSON.stringify({user_id: Config.user_id,u_task_id: Config.u_task_id});
                searchWhere.op = JSON.stringify({user_id: '=',u_task_id: '='});
            }
            ea.table.render({
                init: init,
                where: searchWhere,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'id', search: false},
                    // {field: 'user.nickname', title: '用户'},
                    // {field: 'usertask.name', title: '任务名称'},
                    {field: 'image', title: '商品图片', search: false, templet: ea.table.image},
                    {field: 'name', title: '商品名'},
                    // {field: 'from', title: '来自'},
                    {field: 'sort', title: '排序', edit: 'text', search: false},
                    {field: 'price', title: '价格', search: false},
                    {field: 'number', title: '数量', search: false},
                    {field: 'status', title: '状态', selectList: {1:'未付款',2:'已付款',3:'冻结'}},
                    {field: 'create_time', title: '创建时间', search: 'range'},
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