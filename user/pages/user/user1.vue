<template>
	<view class="user">
		<view class="header">
			<view class="top">
				<view class="name">我的</view>
				<view class="back">退出登录</view>
			</view>
			<view class="header_left" @click="infoclick">
				<image src="/static/user/head.png"></image>
				<view class="desc">
					<view class="name">Run Tu</view>
					<view class="id">ID:6262545223</view>
				</view>
			</view>
		</view>
		<view class="money_info">
			<view class="one">
				<view>
					<view class="info">余额</view>
					<view class="nums"><span>$</span>61,313.19</view>
				</view>
				<view class="wrck">
					<view class="wrbtn" @click="rechargeindex">充值</view>
					<view class="wrbtn" @click="withdraw">提现</view>
				</view>
			</view>
			<view class="two">
				<view class="t_left">
					<view class="info">提现</view>
					<view class="nums"><span>$</span>866.00</view>
				</view>
				<view class="t_left">
					<view class="info">已冻结</view>
					<view class="nums"><span>$</span>486.00</view>
				</view>
			</view>
		</view>
		<view class="cont_block">
			<view class="blocks">
				<view class="tit">邀请好友</view>
				<view>邀请有礼</view>
			</view>
			<view class="blockx">
				<view class="tit">邀请奖励</view>
				<view>邀好友领奖励</view>
			</view>
		</view>
		<view class="boxs">
			<view class="top">
				<view class="name">我的服务</view>
				<view class="goright">
					<view>查看全部</view>
					<uni-icons type="forward" size="16"></uni-icons>
				</view>
			</view>
			<view class="listx">
				<view class="userlist" v-for="(item,index) in userList" :key="index" @click="routerClick(item.Url)">
					<image class="list_img" :src="item.Img"></image>
					<view class="title">{{item.title}}</view>
				</view>
			</view>
		</view>
		<tabmar :page = "5"></tabmar>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				userList: [
					{title: '余额宝' ,Url: '/pages/user/yuebao', Img: '/static/img/yue.png'},
					{title: '充值记录' ,Url: '/pages/index/index', Img: '/static/img/chongzhi.png'},
					{title: '提现记录' ,Url: '/pages/index/index', Img: '/static/img/tixian.png'},
					{title: '银行卡绑定' ,Url: '/pages/index/index', Img: '/static/img/yinhang.png'},
					{title: 'USDT绑定' ,Url: '/pages/index/index', Img: '/static/img/USDT.png'},
					{title: '修改密码' ,Url: '/pages/index/index', Img: '/static/img/gaimi.png'},
					{title: '修改资金密码' ,Url: '/pages/index/index', Img: '/static/img/xiugaizi.png'},
					{title: '服务条款' ,Url: '/pages/index/index', Img: '/static/img/tiaokuan.png'},
					{title: '切换语言' ,Url: '/pages/index/index', Img: '/static/img/lang.png'}
				]
			}
		},
		methods: {
			routerClick(res) {
				uni.navigateTo({
					url: res
				})
			},
			infoclick() {
				uni.navigateTo({
					url: '/pages/user/setinfo'
				})
			},
			rechargeindex() {
				uni.navigateTo({
					url: '/pages/recharge/index'
				})
			},
			withdraw() {
				uni.navigateTo({
					url: '/pages/withdraw/withdraw'
				})
			}
		}
	}
</script>

<style lang="scss" scoped>
@font-face {
	font-family: 'MyFont';
	src: url('/static/mt-fotx.ttf') format('truetype');
}
.user{
	letter-spacing: 2rpx;
	font-size: 28rpx;
	background: #000000;
	// height: 100vh;
	padding-bottom: 160rpx;
	color: #fff;
	//font-family: 'MyFont', sans-serif;
	background-image: url('/static/img/mwbck.jpg');
	background-size: 100%;
	background-repeat: no-repeat;
	// height: 100vh;
	padding-bottom: 100rpx;
	.header{
		width: 100%;
		overflow: hidden;
		padding: 110rpx 32rpx;
		box-sizing: border-box;
		.top{
			display: flex;
			justify-content: space-between;
			align-items: center;
			.name{
				font-size: 30rpx;
			}
			.back{
				font-size: 26rpx;
				background: #2a3337;
				padding: 18rpx 24rpx;
				border-radius: 40rpx;
			}
		}
		.header_left{
			display: flex;
			align-items: center;
			margin: 40rpx 0;
			.desc{
				display: flex;
				flex-direction: column;
				margin-left: 20rpx;
				line-height: 54rpx;
				.name{
					font-weight: 600;
					font-size: 36rpx;
				}
				.id{
					color: #a1a1b0;
				}
			}
			image{
				width: 130rpx;
				height: 130rpx;
			}
		}
	}
	.money_info{
		width: 95%;
		margin: -106rpx auto 0;
		// background-image: linear-gradient(270deg,#f44a54,#e6242a);
		background: #262626;
		border-radius: 12px;
		padding: 36rpx 30rpx;
		box-sizing: border-box;
		.one{
			display: flex;
			align-items: center;
			justify-content: space-between;
			font-size: 26rpx;
			.wrck{
				.wrbtn{
					font-size: 26rpx;
					background: #5b5b5b;
					padding: 10rpx 28rpx;
					border-radius: 30rpx;
					margin-bottom: 30rpx;
				}
			}
			.info{
			}
			.nums{
				letter-spacing: 0;
				font-size: 62rpx;
				font-weight: 600;
				color: #fff;
				margin-top: 11px;
				span{
					font-size: 48rpx;
					margin-right: 10rpx;
					color: darkgoldenrod;
				}
			}
		}
		.two{
			margin-top: 0rpx;
			display: flex;
			align-items: center;
			.t_left{
				width: 50%;
				.info{}
				.nums{
					font-size: 42rpx;
					font-weight: 600;
					color: #fff;
					margin-top: 11px;
					
				}
			}
		}
	}
	.cont_block{
		display: flex;
		align-items: center;
		justify-content: space-between;
		margin: 30rpx 20rpx;
		height: 160rpx;
		font-size: 24rpx;
		.blocks{
			padding: 28rpx;
			box-sizing: border-box;
			width: 47%;
			height: 100%;
			background-image: url('../../static/img/cenbg3.png');
			background-size: 100% 100%;
			.tit{
				font-size: 30rpx;
				margin: 14rpx 0 18rpx;
				letter-spacing: 4rpx;
			}
		}
		.blockx{
			padding: 28rpx;
			box-sizing: border-box;
			width: 47%;
			height: 100%;
			background-image: url('../../static/img/cenbg2.png');
			background-size: 100% 100%;
			.tit{
				font-size: 30rpx;
				margin: 14rpx 0 18rpx;
				letter-spacing: 4rpx;
			}
		}
	}
	.boxs{
		margin: 26rpx 20rpx;
		box-sizing: border-box;
		border-radius: 24rpx;
		background-color: #202020;
		.top{
			display: flex;
			align-items: center;
			justify-content: space-between;
			padding: 26rpx 26rpx 0rpx;
			box-sizing: border-box;
			.name{
				color: #666;
			}
			.goright{
				display: flex;
				align-items: center;
				font-size: 20rpx;
				color: #999;
			}
		}
		.listx{
			display: flex;
			// justify-content: space-between;
			flex-wrap: wrap;
			align-items: center;
			padding-bottom: 32rpx;
			box-sizing: border-box;
			.userlist{
				width: 20%;
				margin-top: 26rpx;
				.list_img{
					display: block;
					width: 80rpx;
					height: 80rpx;
					margin: 0 auto;
				}
				.title{
					text-align: center;
					font-size: 20rpx;
				}
			}
		}
	}
}
</style>
<style>
/deep/.uniui-forward{
	color: #999 !important;
}
</style>
