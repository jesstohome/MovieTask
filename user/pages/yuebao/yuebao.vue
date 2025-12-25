<template>
	<view class="yuebao">
		<view class="header">
			<view class="header_t">
				<view class="tit">{{$t('total')}}</view>
				<view class="num">$0</view>
			</view>
			<view class="header_b">
				<view class="botx">
					<view class="tit">{{$t('Today.is.earnings')}}</view>
					<view class="num">$0</view>
				</view>
				<view class="botx">
					<view class="tit">{{$t('Accumulated.income')}}</view>
					<view class="num">$0</view>
				</view>
			</view>
		</view>
		<view class="btnz" @click="transferin">{{$t('Transfer.in')}}</view>
		<view class="contbox">
			<view class="title">{{$t('Transfer.to.record')}}</view>
			<view class="boxl" v-if="changeList.length > 0">
				<view class="titx">
					<view class="titxlist">{{$t('time')}}</view>
					<view class="titxlist">{{$t('user.name')}}</view>
					<view class="titxlist">{{$t('state')}}</view>
				</view>
				<view class="boxlist" v-for="(item,index) in changeList" :key="index">
					<view class="listdesc">{{item.time}}</view>
					<view class="listdesc">{{item.name}}</view>
					<view class="listdesc">{{item.type}}</view>
				</view>
			</view>
			<view class="nothave" v-else>
				<image class="have_img" src="../../static/img/nothave.png"></image>
				<view class="have_p">{{$t('no.data')}}</view>
			</view>
		</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				navmar: {
					title: this.$t('Yu.Ebao'),
				},
				changeList: [
					// {time: '2023-07-16 17:54:12', name: '4asfsa4', type: 'chenggong'}
				]
			}
		},
		methods: {
			transferin() {
				uni.navigateTo({
					url: '/pages/yuebao/transferin'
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
.yuebao{
	background: #151515;
	height: 100vh;
	padding: 100rpx 28rpx 160rpx;
	box-sizing: border-box;
	color: #fff;
	//font-family: 'MyFont', sans-serif;
	.header{
		background-image: url('/static/img/bgs.b3f6ab5b.png');
		background-size: 100% 100%;
		padding: 30rpx;
		box-sizing: border-box;
		.tit{
			color: #999;
		}
		.header_t{
			.num{
				font-size: 54rpx;
				margin: 16rpx 0 46rpx;
			}
		}
		.header_b{
			display: flex;
			// justify-content: space-between;
			align-items: center;
			.botx{
				width: 50%;
				.num{
					margin-top: 14rpx;
					font-size: 40rpx;
				}
			}
		}
	}
	.btnz{
		margin-top: 30rpx;
		width:100%;
		height: 88rpx;
		line-height: 88rpx;
		background-image: url('/static/img/loginBtn.96bdc5ce.png');
		background-size: 100% 100%;
		text-align: center;
	}
	.contbox{
		margin-top: 80rpx;
		.boxl{
			.titx{
				margin: 26rpx 0;
				display: flex;
				justify-content: space-between;
				text-align: center;
				.titxlist{
					&:nth-child(1){
						width: 30%;
					}
					&:nth-child(2){
						width: 30%;
					}
					&:nth-child(3){
						width: 20%;
					}
				}
			}
			.boxlist{
				display: flex;
				justify-content: space-between;
				.listdesc{
					font-size: 24rpx;
					&:nth-child(1){
						width: 40%;
					}
					&:nth-child(2){
						width: 25%;
					}
					&:nth-child(3){
						width: 20%;
					}
				}
			}
		}
		.nothave{
			padding-top: 260rpx;
			text-align: center;
			.have_img{
				width: 180rpx;
				height: 180rpx;
			}
		}
	}
}
</style>
