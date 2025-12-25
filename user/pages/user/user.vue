<template>
	<view class="user">
		<view class="header">
			<view class="header_left">
				<image src="/static/user/head.png"></image>
				<view class="desc">
					<view class="tel">{{userInfo.username}}</view>
					<view class="id">ID:{{userInfo.id}}</view>
					<view class="id">{{$t('xinyong')}}:{{userInfo.xinyong}}</view>
				</view>
			</view>
			<image src="/static/user/rightxs.png" @click="infoclick(userInfo.username, userInfo.id)"></image>
		</view>
		<view class="money_info">
			<view class="one">
				<view class="info">{{$t('balance')}}</view>
				<view class="nums">{{userInfo.money}}₫</view>
			</view>
			<view class="two">
				<view class="t_left">
					<view class="info">{{$t('Withdrawal')}}</view>
					<view class="nums">{{userInfo.valid_money}}₫</view>
				</view>
				<view class="t_left">
					<view class="info">{{$t('Frozen')}}</view>
					<view class="nums">{{userInfo.freeze_money}}₫</view>
				</view>
			</view>
			<view class="three">
				<view class="btna" @click="rechargeindex">{{$t('Recharge')}}</view>
				<view class="btnb" @click="withdraw">{{$t('Withdrawal')}}</view>
			</view>
		</view>
		<!-- <view class="cont_block">
			<view class="blocks" @click="invite">{{$t('Invite.friends')}}</view>
			<view class="blockx" @click="award">{{$t('Commission.Rules')}}</view>
		</view> -->
		<view class="boxs">
			<view class="userlist" v-for="(item,index) in userList" :key="index" @click="routerClick(item.Url)">
				<view class="title">{{item.title}}</view>
				<image src="/static/user/rightxs.png"></image>
			</view>
		</view>
		<view class="boxs">
			<view class="userlist" @click="award">
				<view class="title">{{$t('Commission.Rules')}}</view>
				<image src="/static/user/rightxs.png"></image>
			</view>
			<view class="userlist" @click="invite">
				<view class="title">{{$t('Invite.friends')}}</view>
				<image src="/static/user/rightxs.png"></image>
			</view>
			<view class="userlist" v-for="(item,index) in userList1" :key="index" @click="routerClick1(item)">
				<view class="title">{{item.title}}</view>
				<image src="/static/user/rightxs.png"></image>
			</view>
		</view>
		<view class="btnt" @click="Quit">{{$t('quit')}}</view>
		<tabmar :page="5"></tabmar>
	</view>
</template>

<script>
	import {
		teamindex
	} from '@/api/home.js'
	import {
		userlogout,
		customerService
	} from '@/api/home.js'
	export default {
		data() {
			return {
				userInfo: [],
				userList: [
					// {
					// 	title: this.$t('Yu.Ebao'),
					// 	Url: '/pages/yuebao/yuebao'
					// },
					{
						title: this.$t('Recharge.Record'),
						Url: '/pages/recharge/Rechargerecord'
					},
					{
						title: this.$t('Withdrawal.records'),
						Url: '/pages/withdraw/Withdrawrecord'
					},
					 {title: this.$t('Bank.card.binding') ,Url: '/pages/bank/bank'},
					//{
						//title: this.$t('USDT.binding'),
						//Url: '/pages/usdt/usdt'
					//}
				],
				userList1: [{
						title: this.$t('Change.password'),
						Url: '/pages/user/password'
					},
					{
						title: this.$t('Change.fund.password'),
						Url: '/pages/user/pay_password'
					},
					{
						title: this.$t('User.about us'),
						Url: '/pages/news/newsdetails?type=2',
					},
					{
						title: this.$t('Customer.Service'),
						Url: '',
						id: 1
					},
					{
						title: this.$t('switch.language'),
						Url: '/pages/user/lang'
					},
				]
			}
		},
		onShow() {
			this.getteamindex();
			this.getCustomerService()
			uni.showLoading({
				title: ''
			});
			setTimeout(function() {
				uni.hideLoading();
			}, 500);
		},
		methods: {
			getteamindex() {
				let getData = {
					token: uni.getStorageSync('token')
				}
				teamindex(getData).then(res => {
					this.userInfo = res.data.userinfo
				}).catch(err => {})
			},
			// service
			getCustomerService() {
				let getData = {
					token: uni.getStorageSync('token')
				}
				customerService(getData).then(res => {
					if (res.code == 1) {
						let url = res.data
						this.userList1.map(x => {
							if (x.id) {
								x.Url = url
							}
						})
					}
				}).catch(err => {})
			},
			routerClick(res) {
				uni.navigateTo({
					url: res
				})
			},
			routerClick1(res) {
				if (res.id) {
					window.location.href = res.Url
				} else {
					uni.navigateTo({
						url: res.Url
					})
				}
			},
			infoclick(username, id) {
				uni.navigateTo({
					url: '/pages/user/setinfo?username=' + username + '&id=' + id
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
			},
			invite() {
				uni.navigateTo({
					url: '/pages/invite/invite'
				})
			},
			award() {
				uni.navigateTo({
					url: '/pages/news/newsdetails?type=4',
				})
			},
			Quit() {
				uni.showModal({
					content: this.$t('Are.you.sure.to.exit?'),
					cancelText: this.$t('Cancel'),
					confirmText: this.$t('Confirm'),
					success: function(res) {
						if (res.confirm) {
							userlogout().then(() => {
								uni.showToast({
									title: this.$t('Logged.out'),
									icon: 'none'
								})
							})
							// uni.removeStorageSync('token'); // 清除指定
							// uni.removeStorageSync('userInfo'); // 清除指定
							uni.clearStorageSync() // 清除所有
							uni.navigateTo({
								url: '/pages/login/login'
							})
							return
						}
					}
				});
			}
		}
	}
</script>

<style lang="scss" scoped>
	@font-face {
		font-family: 'MyFont';
		src: url('/static/mt-fotx.ttf') format('truetype');
	}

	.user {
		background: #151515;
		// height: 100vh;
		padding-bottom: 180rpx;
		font-size: 28rpx;
		color: #fff;
		//font-family: 'MyFont', sans-serif;

		.header {
			display: flex;
			align-items: center;
			justify-content: space-between;
			width: 100%;
			height: 380rpx;
			background-image: url('/static/user/minebg.9d1082ae.png');
			background-size: 100% 100%;
			overflow: hidden;
			padding: 140rpx 26rpx;
			box-sizing: border-box;

			.header_left {
				display: flex;
				align-items: center;

				.desc {
					display: flex;
					flex-direction: column;
					margin-left: 20rpx;
					line-height: 40rpx;

					.id {
						color: #a1a1b0;
					}
				}
			}

			image {
				width: 80rpx;
				height: 80rpx;
			}
		}

		.money_info {
			width: 95%;
			// height: 258px;
			margin: -106rpx auto 0;
			background-image: linear-gradient(270deg, #773c40, #181616);
			border-radius: 6px;
			padding: 36rpx 30rpx;
			box-sizing: border-box;

			.one {
				.info {}

				.nums {
					font-size: 54rpx;
					color: #fff;
					margin-top: 11px;
				}
			}

			.two {
				margin-top: 80rpx;
				display: flex;
				align-items: center;
				justify-content: space-between;
				.t_left {
					//width: 50%;

					.info {}

					.nums {
						font-size: 32rpx;
						color: #fff;
						margin-top: 11px;
					}
				}
			}

			.three {
				margin-top: 50rpx;
				display: flex;
				justify-content: space-between;
				align-items: center;

				.btna {
					width: 47%;
					height: 90rpx;
					line-height: 90rpx;
					text-align: center;
					background-image: url('/static/user/btns.png');
					background-size: 100% 100%;
				}

				.btnb {
					color: #151515;
					width: 47%;
					height: 90rpx;
					line-height: 90rpx;
					text-align: center;
					background-image: url('/static/user/btnsx.png');
					background-size: 100% 100%;
				}
			}
		}

		.cont_block {
			display: flex;
			align-items: center;
			justify-content: space-between;
			margin: 26rpx 20rpx;
			height: 160rpx;

			.blocks {
				padding: 28rpx;
				box-sizing: border-box;
				width: 47%;
				height: 100%;
				background-image: url('../../static/img/cenbg3.png');
				background-size: 100% 100%;
			}

			.blockx {
				padding: 28rpx;
				box-sizing: border-box;
				width: 47%;
				height: 100%;
				background-image: url('../../static/img/cenbg2.png');
				background-size: 100% 100%;
			}
		}

		.boxs {
			margin: 26rpx 20rpx;
			box-sizing: border-box;
			border-radius: 24rpx;
			background-color: #202020;

			.userlist {
				display: flex;
				justify-content: space-between;
				align-items: center;
				padding: 32rpx;
				box-sizing: border-box;

				.title {}

				image {
					width: 46rpx;
					height: 46rpx;
				}
			}
		}

		.btnt {
			margin: 0 28rpx;
			height: 88rpx;
			line-height: 88rpx;
			background-image: url('/static/img/loginBtn.96bdc5ce.png');
			background-size: 100% 100%;
			text-align: center;
		}
	}
</style>