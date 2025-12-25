<template>
	<view class="invite">
		<view class="header">
			<view class="title">{{$t('Invite.friends')}}</view>
			<image class="header_img" src="../../static/img/inv.5b3cc070.png"></image>
		</view>
		<view class="copybox">
			<view class="titx">{{$t('Invitation.Link')}}</view>
			<view class="titb">
				<view class="b_left">{{link + inviteInfo}}</view>
				<image class="b_img" src="../../static/img/copys.png"  @click="copy(link + inviteInfo)"></image>
			</view>
			<view class="titx">{{$t('Invitation.code')}}</view>
			<view class="titb">
				<view class="b_left">{{inviteInfo}}</view>
				<image class="b_img" src="../../static/img/copys.png"  @click="copy(inviteInfo)"></image>
			</view>
		</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	import { teamindex } from '@/api/home.js'
	export default {
		data() {
			return {
				navmar: '',
				link: window.location.protocol + '//' + window.location.host + '/#/pages/login/register' + '?invite_code=',
				inviteInfo: []
			}
		},
		onShow() {
			this.getteamindex();
		},
		methods: {
			getteamindex() {
				let getData = {
					token:uni.getStorageSync('token')
				}
				teamindex(getData).then(res=>{
					this.inviteInfo = res.data.userinfo.recomno
				}).catch(err=>{
				})
			},
			copy(info) {
				let that = this
				uni.setClipboardData({
				  data: info,
				  success() {
					  uni.showToast({
					  	title: that.$t('Successfully.copied')
					  })
				  },
				  fail() {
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
.invite{
	width: 100%;
	background-image: url('/static/img/titbg.25c43654.png');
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
	.copybox{
		padding: 80rpx 28rpx;
		box-sizing: border-box;
		.titx{
			margin: 20rpx 0;
		}
		.titb{
			padding: 24rpx 26rpx;
			display: flex;
			justify-content: space-between;
			background-color: #202020;
			border-radius: 6px;
			align-items: center;
			.b_left{
				width: 91%;
				word-wrap: break-word
			}
			.b_img{
				margin-left: 6rpx;
				width: 50rpx;
				height: 50rpx;
			}
		}
	}
}
</style>
