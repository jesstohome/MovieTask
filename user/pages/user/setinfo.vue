<template>
	<view class="setinfo">
		<view class="logo">
			<image src="../../static/user/head.png"></image>
		</view>
		<view class="info">
			<view class="infox">
				<view class="tit" style="min-width: 130px;text-align: left;">{{$t('nickname')}}</view><input v-model="userinfo.name" autocomplete="off"/>
			</view>
			<view class="infox">
				<view class="tit">ID</view><input v-model="userinfo.id" autocomplete="off" disabled="disabled"/>
			</view>
		</view>
		<view class="btnk" @click="clickbtnk">{{$t('preserve')}}</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	import { setusername } from '@/api/home.js'
	export default {
		data() {
			return {
				userinfo: {
					name: '',
					id: ''
				},
				navmar:{
					title: this.$t('personal.information')
				},
			}
		},
		onLoad(ren) {
			this.userinfo.name = ren.username,
			this.userinfo.id = ren.id
		},
		methods: {
			clickbtnk() {
				const getData = {
					token: uni.getStorageSync('token'),
					username: this.userinfo.name
				}
				setusername(getData).then(res => {
					if(res.status == 1){
						uni.showToast({
							title: res.info,
							icon: 'none'
						})
					}else if(res.status == 0){
						uni.showToast({
							title: res.info,
							icon: 'none'
						})
						setTimeout(()=> {
							uni.navigateTo({
								url: '/pages/user/user'
							})
						},1000)
					}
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
.setinfo{
	background: #151515;
	height: 100vh;
	padding: 100rpx 26rpx 160rpx;
	box-sizing: border-box;
	color: #fff;
	//font-family: 'MyFont', sans-serif;
	.logo{
		width: 180rpx;
		height: 180rpx;
		margin: 40rpx auto;
		image{
			width:100%;
			height: 100%;
		}
	}
	.info{
		background: #202020;
		padding: 40rpx 28rpx;
		box-sizing: border-box;
		border-radius: 16rpx;
		.infox{
			display: flex;
			align-items: center;
			justify-content: space-between;
			text-align: right;
			margin-bottom: 60rpx;
			&:nth-child(2) {
				margin-bottom: 0rpx;
			}
		}
	}
	.btnk{
		margin-top: 70rpx;
		height: 80rpx;
		line-height: 80rpx;
		background-image: url('/static/img/loginBtn.96bdc5ce.png');
		background-size: 100% 100%;
		text-align: center;
	}
}
</style>
