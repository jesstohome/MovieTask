<template>
	<view class="usdt">
		<view class="boxbank" v-if="usdtList.length > 0">
			<view class="banklist" v-for="(item,index) in usdtList" :key="index">
				<view class="listx">
					<image class="x_img" src="../../static/img/trc.c9fdc294.png"></image>
					<view class="name">{{item.name}}</view>
				</view>
				<view class="numx">{{item.number}}</view>
			</view>
			<view class="banklist1" v-for="(item,index) in usdtList1" :key="index">
				<view class="listx">
					<image class="x_img" src="../../static/img/erc.f1dbf231.png"></image>
					<view class="name">{{item.name}}</view>
				</view>
				<view class="numx">{{item.number}}</view>
			</view>
		</view>
		<view class="nothave" v-else>
			<image class="have_img" src="../../static/img/nothave.png"></image>
			<view class="have_p">{{$t('no.data')}}</view>
		</view>
		<view class="btnt" @click="addusdt">{{$t('Add.USDT')}}</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				navmar: {
					title: 'USDT'
				},
				usdtList: [
					{name: 'CAJA POP MEXICA', number: '1231564612'}
				],
				usdtList1: [
					{name: 'BBVA POP MEXICA', number: '1231564612'}
				]
			}
		},
		methods: {
			addusdt() {
				uni.navigateTo({
					url: '/pages/usdt/addusdt'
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
.usdt{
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
		background-image: url('/static/img/trcbg.a8a68bfa.png');
		background-size: 100% 100%;
		padding: 38rpx 28rpx;
		.listx{
			display: flex;
			align-items: center;
			.numx{
				margin-top: 50rpx;
				font-size: 44rpx;
			}
			.x_img{
				width: 60rpx;
				height: 60rpx;
				margin-right: 32rpx;
			}
		}
		.numx{
			margin-top: 50rpx;
			font-size: 44rpx;
		}
	}
	.banklist1{
		width: 100%;
		height: 270rpx;
		margin-bottom: 28rpx;
		box-sizing: border-box;
		background-image: url('/static/img/ercbg.a270d569.png');
		background-size: 100% 100%;
		padding: 38rpx 28rpx;
		.listx{
			display: flex;
			align-items: center;
			.numx{
				margin-top: 50rpx;
				font-size: 44rpx;
			}
			.x_img{
				width: 60rpx;
				height: 60rpx;
				margin-right: 32rpx;
			}
		}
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
