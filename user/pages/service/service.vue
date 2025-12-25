<template>
	<view class="service">
		<view class="header">
			<view class="title">{{$t('Online.Service')}}</view>
			<image class="header_img" src="/static/img/service.5773149d.png"></image>
		</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				navmar: '',
			}
		},
		methods: {
			
		}
	}
</script>

<style lang="scss" scoped>
@font-face {
	font-family: 'MyFont';
	src: url('/static/mt-fotx.ttf') format('truetype');
}
.service{
	width: 100%;
	background-image: url('/static/img/kfbg.8b9aa1f8.png');
	background-size: 100%;
	background-repeat: no-repeat;
	background-color: #151515;
	height: 100vh;
	padding: 40rpx 0rpx 160rpx;
	box-sizing: border-box;
	color: #fff;
	font-size:28rpx;
	//font-family: 'MyFont', sans-serif;
	.header{
		width: 100%;
		display: flex;
		justify-content: space-between;
		position: relative;
		.title{
			font-size: 48rpx;
			margin: 200rpx 0 0 30rpx;
		}
		.header_img{
			// position: absolute;
			// right: 0;
			// top: 0;
			width: 300rpx;
			// height: 0;
		}
	}
}
</style>
