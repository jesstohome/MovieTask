<template>
	<view class="news_details">
		<view class="navmar">
			<view class="backIcon" @click="leftClick">
				<uni-icons type="back" size="25"></uni-icons>
			</view>
			<view class="navTitle">
				<text>{{this.Info.title}}</text>
			</view>
		</view>
		<view class="cont">
			<rich-text :nodes="this.Info.content"></rich-text>
		</view>
	</view>
</template>

<script>
	import {newsdetial} from '@/api/home.js'
	export default {
		data() {
			return {
				Info: '',
				contx: '',
				type: ''
			}
		},
		onLoad(option) {
			console.log('option----' + option.title)
			this.info = option.title;
			this.contx = option.cont
			this.type = option.type
		},
		onShow() {
			this.getnewsdetial()
		},
		methods: {
			leftClick() {
				uni.navigateBack({
					delta: 1
				})
			},
			getnewsdetial() {
				const getDatax = {
					type: this.type
				}
				newsdetial(getDatax).then(res => {
					this.Info = res.data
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
.news_details{
	width: 100%;
	background: #151515;
	height: 100vh;
	padding: 120rpx 12rpx 160rpx;
	box-sizing: border-box;
	color: #fff;
	font-size:28rpx;
	//font-family: 'MyFont', sans-serif;
	.navmar {
		height: 100rpx;
		position: fixed;
		top: 0;
		left: 0;
		right: 0;
		padding: 0 36rpx;
		box-sizing: border-box;
		width: 100%;
		display: flex;
		align-items: center;
		justify-content: space-between;
		.backIcon {
			display: flex;
			align-items: center;
		}
		.navTitle {
			position: absolute;
			left: 0;
			right: 0;
			font-size: 32rpx;
			width: 100%;
			text-align: center;
		}
	}
	.cont{
		display: block;
		font-size: 28rpx;
		width: 95%;
		margin: 0 auto;
		border-radius: 12rpx;
		height: 90vh;
		overflow: scroll;
		background-color: #202020;
		padding: 20rpx 30rpx;
		color: #999;
		line-height: 46rpx;
		box-sizing: border-box;
		word-wrap: break-word;
	}
}
</style>
<style>
/deep/.uni-icons{
	color: #fff !important;
	z-index: 99;
}
</style>
