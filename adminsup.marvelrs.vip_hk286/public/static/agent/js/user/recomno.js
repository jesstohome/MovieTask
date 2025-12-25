define(["jquery", "easy-admin", "miniTab"], function ($, ea, miniTab) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'user.recomno/index',
        edit_url: 'user.recomno/edit',
        delete_url: 'user.recomno/delete',
        detail_url: 'user.recomno/detail',
        share_url: 'user.recomno/share',
        modify_url: 'user.recomon/modify'
    };

    var Controller = {

        index: function () {
            if (Config.user_pid) {
                searchWhere.filter = JSON.stringify({user_pid: Config.user_pid});
                searchWhere.op = JSON.stringify({user_pid: '='});
            }
            ea.table.render({
                init: init,
                modifyReload: true,
                where: searchWhere,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'agent.name', title: '代理'},
                    {field: 'username', title: '用户账户'},
                    // {field: 'nickname', title: '昵称'},
                    // {field: 'avatar', title: '头像', search: false, templet: ea.table.image},
                    {field: 'mobile', title: '手机号',width: 150},
                    {field: 'recomno', title: '邀请码'},
                    {field: 'recomno_status',title: '状态',width: 85,selectList: {1: '正常', 0: '关闭'}, templet: ea.table.switch},
                    {field: 'recom_nums', title: '当前注册人数', search: false, templet: function (data) {
                        return data.recom_nums + '人 <a href="javascript:;" class="layui-btn layui-btn-xs layui-btn-success" layuimini-content-href="'+ea.url('user.user/index')+'?user_pid='+data.id+'" data-title="'+data.nickname+'的下级会员" data-icon="fa fa-gears"> 查看</span></a>';
                    }},
                    {field: 'jointime', title: '创建时间', search: 'range'},
                    {field: 'memo', title: '备注',search: false},
                    {width: 220, title: '操作', templet: ea.table.tool, operat: [
                        [{
                            text: '分享',
                            url: init.share_url,
                            method: 'open',
                            auth: 'detail',
                            class: 'layui-btn layui-btn-xs layui-btn-normal',
                        }]
                        ]},
                ]],
            });

            ea.listen();
            miniTab.listen();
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
        share: function () {
            ea.listen();
        },
    };
    return Controller;
});