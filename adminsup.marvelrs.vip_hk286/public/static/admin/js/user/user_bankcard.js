define(["jquery", "easy-admin"], function ($, ea) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'user.user_bankcard/index',
        add_url: 'user.user_bankcard/add',
        edit_url: 'user.user_bankcard/edit',
        delete_url: 'user.user_bankcard/delete',
        export_url: 'user.user_bankcard/export',
        modify_url: 'user.user_bankcard/modify',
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
                    {field: 'kind', title: '账户类型', selectList: Config.kindList},
                    {field: 'name', title: '姓名'},
                    {field: 'bank', title: '开户行'},
                    {field: 'account', title: '银行卡号'},
                    {field: 'mobile', title: '手机号'},
                    {field: 'cityinfo', title: '开户城市', hide: true},
                    {field: 'address', title: '支行名称', hide: true},
                    {field: 'create_time', title: '添加时间', search: 'range'},
                    {field: 'update_time', title: '更新时间', search: 'range'},
                    {width: 150, title: '操作', templet: ea.table.tool},
                ]],
            });

            ea.listen();
        },
        add: function () {
            ea.listen();


            var userlist = xmSelect.render({
                el: '#userId',
                autoRow: true,
                toolbar: { show: false },
                filterable: true,
                remoteSearch: true,
                name: 'user_id',
                paging: true,
                pageSize: 8,
                remoteMethod: function(val, cb, show){
                    //这里如果val为空, 则不触发搜索
                    if(!val){
                        return cb([]);
                    }
                    //这里引入了一个第三方插件axios, 相当于$.ajax
                    $.ajax({
                        method: 'get',
                        url: ea.url('user.user/index'),
                        params: {
                            keyword: val,
                        }
                    }).then(response => {
                        var res = response.data;
                        cb(res.data)
                    }).catch(err => {
                        cb([]);
                    });
                },
            });
        },
        edit: function () {
            ea.listen();
        },
    };
    return Controller;
});