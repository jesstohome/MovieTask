define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'agent.system_admin/index',
        add_url: 'agent.system_admin/add',
        edit_url: 'agent.system_admin/edit',
        delete_url: 'agent.system_admin/delete',
        export_url: 'agent.system_admin/export',
        modify_url: 'agent.system_admin/modify',
        password_url: 'agent.system_admin/password',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'id', search: false},
                    {field: 'username', title: '用户登录名'},
                    {field: 'head_img', title: '头像', search: false, templet: ea.table.image},
                    {field: 'name', title: '姓名'},
                    {field: 'phone_text', title: '联系手机号'},
                    {field: 'login_num', title: '登录次数', search: false},
                    {field: 'invite_code', title: '邀请码'},
                    {field: 'sort', title: '排序', edit: 'text', search: false},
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
                            'delete'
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
    };
    return Controller;
});