define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'task.task_user_task/index',
        add_url: 'task.task_user_task/add',
        edit_url: 'task.taskedit/index',
        delete_url: 'task.task_user_task/delete',
        export_url: 'task.task_user_task/export',
        modify_url: 'task.task_user_task/modify',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh','add'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'id', search: false},
                    {field: 'sn', title: '订单号'},
                    {field: 'user.username', title: '用户名'},
                    // {field: 'task.name', title: '策略ID'},
                    {field: 'name', title: '任务名称'},
                    {field: 'proportion', title: '佣金比例', search: false},
                    {field: 'status', title: '状态', selectList: {1:'未开启',2:'进行中',3:'已完成',4:'冻结',5:'已取消'}},
                    {field: 'total_num', title: '策略总数', search: false},
                    {field: 'done_num', title: '已完成数量', search: false},
                    {field: 'done_price', title: '已成交', search: false},
                    {field: 'create_time', title: '创建时间', search: 'range'},
                    // {width: 250, title: '操作', templet: ea.table.tool},
                    {width:150,title:'操作',templet:ea.table.tool,operat: [
                        // [
                        //     {
                        //     text: '编辑',
                        //     extra:'name',
                        //     url: function (data) {
                        //         return init.edit_url + '?task_id=' + data.id + '&user_id=' + data.user_id;
                        //     },
                        //     method: 'open',
                        //     auth: 'edit',
                        //     class: 'layui-btn layui-btn-xs layui-btn-success',
                        //     extend: 'data-full="true"',
                        // }],
                            "delete"
                        ]
                    }
                ]],
            });

            ea.listen();
        },
        add: function () {
            ea.listen();

            xmSelect.render({
                el: '#user',
                toolbar: { show: true },
                filterable: true,
                radio: true,
                remoteSearch: true,
                name: 'user_id',
                prop: {
                    name: 'username',
                    value: 'id',
                },
                paging: true,
                pageSize: 10,
                remoteMethod: function(val, cb, show){
                    //这里如果val为空, 则不触发搜索

                    $.ajax({
                        url: ea.url('user.user/index'),
                        type: "POST",
                        data: {
                            keyword: val,
                            selectFields: 'id,username'
                        },
                        dataType: "json",
                        success: function (res) {
                            cb(res.data)
                        }
                    })
                },
            })

            xmSelect.render({
                el: '#task',
                toolbar: { show: true },
                filterable: true,
                radio: true,
                remoteSearch: true,
                name: 'task_id',
                prop: {
                    name: 'name',
                    value: 'id',
                },
                paging: true,
                pageSize: 10,
                remoteMethod: function(val, cb, show){
                    //这里如果val为空, 则不触发搜索

                    $.ajax({
                        url: ea.url('task.task_task/index'),
                        type: "POST",
                        data: {
                            keyword: val,
                            selectFields: 'id,name'
                        },
                        dataType: "json",
                        success: function (res) {
                            cb(res.data)
                        }
                    })
                },
            })
        },
        edit: function () {
            ea.listen();
        },
    };
    return Controller;
});