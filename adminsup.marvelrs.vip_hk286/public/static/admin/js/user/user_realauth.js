define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'user.user_realauth/index',
        add_url: 'user.user_realauth/add',
        edit_url: 'user.user_realauth/edit',
        delete_url: 'user.user_realauth/delete',
        export_url: 'user.user_realauth/export',
        modify_url: 'user.user_realauth/modify',
        detail_url: 'user.user_realauth/detail',
    };

    var Controller = {

        index: function () {
            ea.table.render({
                init: init,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'user.nickname', title: '用户会员'},
                    {field: 'name', title: '姓名'},
                    {field: 'idcard', title: '身份证号'},
                    {field: 'front_image', title: '身份证正面', templet: ea.table.image, search: false},
                    {field: 'back_image', title: '身份证背面', templet: ea.table.image, search: false},
                    {field: 'admin_name', title: '审核人员', hide: true},
                    {field: 'status', title: '状态', selectList: Config.statusList},
                    {field: 'create_time', title: '添加时间', search: 'range'},
                    {width: 80, title: '操作', templet: ea.table.tool, operat: [
                        [{
                            text: '详情',
                            url: init.detail_url,
                            method: 'open',
                            auth: 'detail',
                            class: 'layui-btn layui-btn-xs layui-btn-normal',
                        }]]}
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
        detail: function () {
            ea.listen();
        },
    };
    return Controller;
});