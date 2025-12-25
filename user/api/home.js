import request from '@/utils/request.js'
import apiConfig from '@/api/config.js'

/**
 *登录 
 *
 */
export function userlogin(data) {
  return request({
    url: apiConfig + '/api/user/login',
    method: 'POST',
    data
  })
}

/**
 *退出 
 *
 */
export function userlogout(data) {
  return request({
    url: apiConfig + '/api/users/logout',
    method: 'POST',
    data
  })
}

/**
 *注册 
 *
 */
export function doregister(data) {
  return request({
    url: apiConfig + '/api/user/register',
    method: 'POST',
    data
  })
}

/**
 *发短信
 *
 */
export function doSendSms(data) {
  return request({
    url: apiConfig + '/api/user/sendsms',
    method: 'POST',
    data
  })
}

/**
 * 个人中心
 * 
 */
export function teamindex(data) {
  return request({
    url: apiConfig + '/api/user/index',
    method: 'POST',
    data
  })
}

/**
 * 修改登录密码
 * 
 */
export function setpwd(data) {
  return request({
    url: apiConfig + '/api/user/editpwd',
    method: 'POST',
    data
  })
}

/**
 * 修改交易密码
 * 
 */
export function setpwd2(data) {
  return request({
    url: apiConfig + '/api/user/editpaypwd',
    method: 'POST',
    data
  })
}

/**
 * 修改用户名
 * 
 */
export function setusername(data) {
  return request({
    url: apiConfig + '/api/users/set_username',
    method: 'POST',
    data
  })
}

/**
 * 首页
 * 
 */
export function indexhome(data) {
  return request({
    url: apiConfig + '/api/index/index_advs',
    method: 'POST',
    data
  })
}

/**
 * 首页点赞/取消
 * 
 */
export function indexhelp(data) {
  return request({
    url: apiConfig + '/api/index/help',
    method: 'POST',
    data
  })
}

/**
 * 商品排行
 * 
 */
export function ranking(data) {
  return request({
    url: apiConfig + '/api/index/ranking',
    method: 'POST',
    data
  })
}

/**
 * 邀请好友
 * 
 */
export function invite(data) {
  return request({
    url: apiConfig + '/api/index/invite',
    method: 'POST',
    data
  })
}

/**
 * 邀请奖励
 * 
 */
export function invitereward(data) {
  return request({
    url: apiConfig + '/api/index/invite_reward',
    method: 'POST',
    data
  })
}

//抢单首页
export function orderindex(data){
	return request({
		url: apiConfig + '/api/product/order_index',
		method: 'POST',
		data
	})
}

//订单首页
export function taskList(data){
	return request({
		url: apiConfig + '/api/task/taskList',
		method: 'POST',
		data
	})
}

//抢单
export function gettask(data){
	return request({
		url: apiConfig + '/api/task/getTask',
		method: 'POST',
		data
	})
}

//做单
export function finishorder(data){
	return request({
		url: apiConfig + '/api/task/finishorder',
		method: 'POST',
		data
	})
}


/**
 * 修改交易密码
 * 
 */
export function recharge(data) {
  return request({
    url: apiConfig + '/api/order/add_topup',
    method: 'POST',
    data
  })
}

/**
 * 充值列表
 * 
 */
export function topup_order(data) {
  return request({
    url: apiConfig + '/api/money/topup_order',
    method: 'POST',
    data
  })
}

/**
 * 提现
 * 
 */
export function withdraw(data) {
  return request({
    url: apiConfig + '/api/money/withdraw',
    method: 'POST',
    data
  })
}

/**
 * 提现列表
 * 
 */
export function cash_order(data) {
  return request({
    url: apiConfig + '/api/money/cash_order',
    method: 'POST',
    data
  })
}

/**
 * 充值地址
 * 
 */
export function getaddress(data) {
  return request({
    url: apiConfig + '/api/index/getAddress',
    method: 'POST',
    data
  })
}

/**
 * 充值银行卡
 * 
 */
export function getbankinfo(data) {
  return request({
    url: apiConfig + '/api/index/getbankinfo',
    method: 'POST',
    data
  })
}

/**
 * 银行卡列表
 * 
 */
export function getbanklist(data) {
  return request({
    url: apiConfig + '/api/money/bankcard',
    method: 'POST',
    data
  })
}

/**
 * 添加银行卡
 * 
 */
export function addbankcard(data) {
  return request({
    url: apiConfig + '/api/money/add_bankcard',
    method: 'POST',
    data
  })
}

/**
 * 银行卡列表
 * 
 */
export function team(data) {
  return request({
    url: apiConfig + '/api/money/group_data',
    method: 'POST',
    data
  })
}

/**
 * 客服
 * 
 */
export function customerService(data) {
  return request({
    url: apiConfig + '/api/index/getCustomerService',
    method: 'POST',
    data
  })
}

/**
 * 文章详情
 * 
 */
export function newsdetial(data) {
  return request({
    url: apiConfig + '/api/common/pages',
    method: 'POST',
    data
  })
}