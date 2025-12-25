<template>
	<view class="recharge">
		 <view class="boxs" @click="rechargebank">
			<view class="userlist">
				<view class="title">{{$t('Bank.card.recharge')}}</view>
				<image src="/static/user/rightxs.png"></image>
			</view>
		</view> 
		<!--<view class="boxs" @click="rechargeUsdt">
			<view class="userlist">
				<view class="title">{{$t('USDT.recharge')}}</view>
				<image src="/static/user/rightxs.png"></image>
			</view>
		</view>-->
		<view class="boxs" @click="Service">
			<view class="userlist">
				<view class="title">{{$t('Customer.Service')}}</view>
				<image src="/static/user/rightxs.png"></image>
			</view>
		</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	import { customerService } from '@/api/home.js'
	export default {
		data() {
			return {
				navmar: {
					title: this.$t('Recharge')
				},
				url: ''
			}
		},
		onShow() {
			this.getCustomerService()
		},
		methods: {
			rechargebank() {
				uni.navigateTo({
					url: '/pages/recharge/rechargeBank'
				})
			},
			rechargeUsdt() {
				uni.navigateTo({
					url: '/pages/recharge/rechargeUsdt'
				})
			},
			getCustomerService() {
				let getData = {
					token:uni.getStorageSync('token')
				}
				customerService(getData).then(res=> {
					if (res.code == 1) {
						this.url  = res.data
					}
				}).catch(err=>{
				})
			},
			Service() {
				window.location.href = this.url
			}
		}
	}
</script>

<style lang="scss" scoped>
@font-face {
	font-family: 'MyFont';
	src: url('/static/mt-fotx.ttf') format('truetype');
}
.recharge{
	//font-family: 'MyFont', sans-serif;
	background: #151515;
	height: 100vh;
	color: #fff;
	padding-top: 100rpx;
	.boxs{
		margin: 26rpx 20rpx;
		box-sizing: border-box;
		border-radius: 24rpx;
		background-color: #202020;
		.userlist{
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding: 32rpx;
			box-sizing: border-box;
			.title{}
			image{
				width: 46rpx;
				height: 46rpx;
			}
		}
	}
}
</style>
