<template>
	<view class="bank">
		<view class="boxbank" v-if="bankList.length > 0">
			<view class="banklist" v-for="(item,index) in bankList" :key="index">
				<view class="name">{{item.name}}</view>
				<view class="numx">{{item.account.substring(0, 4) +'****'+ item.account.slice(-4)}}</view>
			</view>
		</view>
		<view class="nothave" v-else>
			<image class="have_img" src="../../static/img/nothave.png"></image>
			<view class="have_p">{{$t('no.data')}}</view>
		</view>
		<view class="btnt" @click="addbank">{{$t('Add.Bank.Card')}}</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	import { getbanklist } from '@/api/home.js'
	export default {
		data() {
			return {
				navmar: {
					title: this.$t('Bank.Card')
				},
				bankList: [
					{name: 'CAJA POP MEXICA', number: '1231564612'}
				]
			}
		},
		onShow() {
			this.getteamindex()
		},
		methods: {
			addbank() {
				uni.navigateTo({
					url: '/pages/bank/addbank'
				})
			},
			getteamindex() {
				let getData = {
					token:uni.getStorageSync('token')
				}
				getbanklist(getData).then(res=>{
					this.bankList = res.data
				}).catch(err=>{
				})
			},
		}
	}
</script>

<style lang="scss" scoped>
@font-face {
	font-family: 'MyFont';
	src: url('/static/mt-fotx.ttf') format('truetype');
}
.bank{
	background: #151515;
	height: 100vh;
	padding: 120rpx 28rpx 160rpx;
	box-sizing: border-box;
	color: #fff;
	font-size:28rpx;
	height: 100vh;
	//font-family: 'MyFont', sans-serif;
	.nothave{
		padding-top: 260rpx;
		text-align: center;
		.have_img{
			width: 180rpx;
			height: 180rpx;
		}
	}
	.banklist{
		width: 100%;
		height: 270rpx;
		margin-bottom: 28rpx;
		box-sizing: border-box;
		background-image: url('/static/img/bankBg.652883d1.png');
		background-size: 100% 100%;
		padding: 38rpx 28rpx;
		.numx{
			margin-top: 50rpx;
			font-size: 44rpx;
		}
	}
	.btnt{
		position: fixed;
		bottom: 50rpx;
		left: 0rpx;
		right: 0rpx;
		margin: 0 auto;
		width:96%;
		height: 88rpx;
		line-height: 88rpx;
		background-image: url('/static/img/loginBtn.96bdc5ce.png');
		background-size: 100% 100%;
		text-align: center;
	}
}
</style>
