define(["jquery", "easy-admin", "miniTab"], function ($, ea, miniTab) {

    var init = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'user.user/index',
        add_url: 'user.user/add',
        edit_url: 'user.user/edit',
        delete_url: 'user.user/delete',
        user_card_url: 'store.user_card/index',
        export_url: 'user.user/export',
        modify_url: 'user.user/modify',
        detail_url: 'user.user/detail',
        income_url: 'user.user/income',
        task_url: 'user.user/task',
        ledger_url: 'user.user/ledger',
        yu_url: 'order.user_ask/yuorder',
    };

    var initLed = {
        table_elem: '#currentTable',
        table_render_id: 'currentTableRenderId',
        index_url: 'user.user_money_log/index',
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
                toolbar: ['refresh','add'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID'},
                    {field: 'agent.name', title: '代理'},
                    {field: 'username', title: '用户账户'},
                    // {field: 'nickname', title: '昵称'},
                    // {field: 'avatar', title: '头像', search: false, templet: ea.table.image},
                    {field: 'memo', title: '备注',width: 130},
                    {field: 'mobile', title: '手机号',width: 150},
                    {field: 'recomno', title: '邀请码'},
                    {field: 'money', title: '余额', search: false},
                    {field: 'yongjin', title: '佣金', search: false},
                    // {field: 'valid_money', title: '可提现余额', search: false},
                    // {field: 'yongjin', title: '佣金', search: false},
                    {field: 'topup_money', title: '总充值', search: false},
                    {field: 'cash_money', title: '总提现', search: false},
                    // {field: 'score', title: '积分', search: false, hide: true},
                    {field: 'puser.nickname', title: '邀请人', search: false},
                    {field: 'recom_nums', title: '下级数量', search: false, templet: function (data) {
                        return data.recom_nums + '人 <a href="javascript:;" class="layui-btn layui-btn-xs layui-btn-success" layuimini-content-href="'+ea.url('user.user/index')+'?user_pid='+data.id+'" data-title="'+data.nickname+'的下级会员" data-icon="fa fa-gears"> 查看</span></a>';
                    }},
                    {field: 'ask_status', title: '抢单方式', selectList: {'0': '手动', '1': '自动'}},
                    // {field: 'task_order', title: '任务订单', search: false},
                    // {field: 'tasking', title: '进行中策略', search: false},
                    {field: 'status', title: '状态', width: 85, selectList: {'normal': '正常', 'hidden': '禁用'}},
                    {field: 'jointime', title: '注册时间', search: 'range'},
                    {field: 'joinip', title: '注册IP'},
                    {field: 'logintime', title: '登录时间', search: 'range'},
                    {field: 'loginip', title: '登录IP', hide: true},
                    {width: 120, title: '操作', templet: ea.table.tool, operat: [
                        [{
                            text: '详情资料',
                            url: init.detail_url,
                            method: 'open',
                            auth: 'detail',
                            class: 'layui-btn layui-btn-xs layui-btn-normal',
                        },
                        {
                            text: '资金调整',
                            url: init.income_url,
                            method: 'open',
                            auth: 'income',
                            class: 'layui-btn layui-btn-xs layui-btn-danger',
                        },
                        // {
                        //     text: '派发任务',
                        //     url: init.task_url,
                        //     method: 'open',
                        //     auth: 'task',
                        //     class: 'layui-btn layui-btn-xs layui-btn-normal',
                        // },
                        {
                            text: '预派单',
                            url: init.yu_url,
                            method: 'open',
                            auth: 'task',
                            class: 'layui-btn layui-btn-xs layui-btn-normal',
                        },
                        {
                            text: '账本',
                            url: init.ledger_url,
                            method: 'open',
                            auth: 'ledger',
                            class: 'layui-btn layui-btn-xs layui-btn-normal',
                        }],
                            'edit',
                            'delete'
                        ]},
                ]],
                parseData: function(res){ //将原始数据解析成 table 组件所规定的数据
                    $("#user-money").text(res.money);
                }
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
        income: function () {
            ea.listen();
        },
        task: function () {
            ea.listen();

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
        ledger: function () {
            if (Config.user_id) {
                searchWhere.filter = JSON.stringify({user_id: Config.user_id});
                searchWhere.op = JSON.stringify({user_id: '='});
            }
            ea.table.render({
                init: initLed,
                where: searchWhere,
                toolbar: ['refresh'],
                cols: [[
                    {type: 'checkbox'},
                    {field: 'id', title: 'ID', search: false},
                    {field: 'user.username', title: '会员用户'},
                    {field: 'user.mobile', title: '手机号'},
                    {field: 'kind', title: '资金类型', selectList: Config.kindList},
                    {field: 'before_money', title: '变动前金额', search: false},
                    {field: 'money', title: '变动金额', search: false},
                    {field: 'after_money', title: '变动后金额', search: false},
                    {field: 'memo', title: '备注信息', hide: true},
                    // {field: 'order_id', title: '订单ID'},
                    // {field: 'extend', title: '扩展信息'},
                    {field: 'is_system', title: '系统操作', selectList: {0: '否', 1: '是'}},
                    {field: 'admin_name', title: '操作管理员', hide: true},
                    {field: 'create_time', title: '添加时间', search: 'range'},
                    // {width: 250, title: '操作', templet: ea.table.tool},
                ]],
            });
            ea.listen();
        }
    };
    return Controller;
});