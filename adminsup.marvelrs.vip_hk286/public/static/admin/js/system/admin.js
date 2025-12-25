define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'system.admin/index',
        add_url: 'system.admin/add',
        edit_url: 'system.admin/edit',
        delete_url: 'system.admin/delete',
        modify_url: 'system.admin/modify',
        export_url: 'system.admin/export',
        password_url: 'system.admin/password',
        disagent_url: 'system.admin/disagent',
    };

    var Controller = {

        index: function () {

            ea.table.render({
                init: init,
                cols: [[
                    {type: "checkbox"},
                    {field: 'id', width: 80, title: 'ID'},
                    {field: 'sort', width: 80, title: '排序', edit: 'text'},
                    {field: 'username', minWidth: 80, title: '登录账户'},
                    {field: 'name', minWidth: 80, title: '管理员姓名'},
                    {field: 'head_img', minWidth: 80, title: '头像', search: false, templet: ea.table.image},
                    {field: 'phone_text', minWidth: 80, title: '手机'},
                    {field: 'login_num', minWidth: 80, title: '登录次数'},
                    {field: 'remark', minWidth: 80, title: '备注信息'},
                    {field: 'status', title: '状态', width: 85, search: 'select', selectList: {0: '禁用', 1: '启用'}, templet: ea.table.switch},
                    {field: 'create_time', minWidth: 80, title: '创建时间', search: 'range'},
                    {
                        width: 250,
                        title: '操作',
                        templet: ea.table.tool,
                        operat: [
                            'edit',
                            [{
                                text: '设置密码',
                                url: init.password_url,
                                method: 'open',
                                auth: 'password',
                                class: 'layui-btn layui-btn-normal layui-btn-xs',
                            }],
                            'delete',
                            // [{
                            //     text: '分配代理',
                            //     url: init.disagent_url,
                            //     hidden: function (data) {
                            //         if (data.auth_ids == 14) {
                            //             return false;
                            //         }
                            //         return true;
                            //     },
                            //     method: 'open',
                            //     auth: 'disagent',
                            //     class: 'layui-btn layui-btn-normal layui-btn-xs',
                            // }]
                        ]
                    }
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
        password: function () {
            ea.listen();
        },
        // disagent: function () {
        //     ea.listen();
        //     xmSelect.render({
        //         el: '#agent',
        //         toolbar: { show: true },
        //         filterable: true,
        //         // radio: true,
        //         remoteSearch: true,
        //         name: 'agent_ids',
        //         prop: {
        //             name: 'name',
        //             value: 'id',
        //         },
        //         initValue: Config.agentList != '[]' ?eval("("+Config.agentList+")") : null,
        //         paging: true,
        //         pageSize: 10,
        //         remoteMethod: function(val, cb, show){
        //             //这里如果val为空, 则不触发搜索
        //
        //             $.ajax({
        //                 url: ea.url('agent.systemAdmin/index'),
        //                 type: "POST",
        //                 data: {
        //                     keyword: val,
        //                     selectFields: 'id,name'
        //                 },
        //                 dataType: "json",
        //                 success: function (res) {
        //                     cb(res.data)
        //                 }
        //             })
        //         },
        //     })
        // }
    };
    return Controller;
});