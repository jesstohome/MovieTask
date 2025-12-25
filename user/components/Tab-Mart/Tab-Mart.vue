<template>
	<view class="tabmar">
		<view class="footer-item" @click="home">
			<view class="icon_img">
				<!-- <img src="/static/img/tab1.75e0b332.png"> -->
				<img src="@/static/img/foota.png">
			</view>
			<view  :class="{'cur': page == 1}">{{$t('Home.page')}}</view>
		</view>
		<view class="footer-item" @click="order">
			<view class="icon_img">
				<!-- <img src="/static/img/tab2.a4e03a2d.png"> -->
				<img src="@/static/img/footb.png">
			</view>
			<view :class="{'cur': page == 2}">{{$t('Task')}}</view>
		</view>
		<view class="footer-item" @click="orders">
			<view class="icon_img">
				<!-- <img src="/static/img/tab3.283ff488.png"> -->
				<img src="@/static/img/footc.png">
			</view>
			<view :class="{'cur': page == 3}">{{$t('Obtain')}}</view>
		</view>
		<view class="footer-item" @click="team">
			<view class="icon_img">
				<!-- <img src="/static/img/tab4.871e8dc1.png"> -->
				<img src="@/static/img/footd.png">
			</view>
			<view :class="{'cur': page == 4}">{{$t('Team')}}</view>
		</view>
		<view class="footer-item" @click="user">
			<view class="icon_img">
				<!-- <img src="/static/img/tab5.9659e9a1.png"> -->
				<img src="@/static/img/foote.png">
			</view>
			<view :class="{'cur': page == 5}">{{$t('Mine')}}</view>
		</view>
	</view>
</template>

<script>
	export default {
		props: {
			page: {
				type: Number,
				default: 1
			}
		},
		data() {
			return {
				
			}
		},
		methods: {
			home() {
				uni.navigateTo({
					url: '/pages/index/index'
				})
			},
			order() {
				uni.navigateTo({
					url: '/pages/order/order'
				})
			},
			orders() {
				uni.navigateTo({
					url: '/pages/orders/orders'
				})
			},
			team() {
				uni.navigateTo({
					url: '/pages/team/team'
				})
			},
			user() {
				uni.navigateTo({
					url: '/pages/user/user'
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
.tabmar{
	z-index: 99;
	position: fixed;
	bottom: 0;
	left: 0;
	right: 0;
	height: 170rpx;
	background: url('/static/img/tabbck.png');
	background-size: 100% 100%;
	background-position: center;
	// font-family: 'MyFont', sans-serif;
	// color:#625d5d;
	color: #999;
	// box-shadow: -2rpx -4rpx 4rpx hsla(202deg, 4%, 44%, 0.16);
	display: flex;
	align-items: center;
	justify-content: space-between;
	.footer-item{
		width: 20%;
		text-align: center;
		font-size: 26rpx;
		margin: 32rpx 0 4rpx;
		box-sizing: border-box;
		.icon_img{
			display: block;
			margin: 0 auto;
			width: 60rpx;
			img{
				width: 100%;
			}
		}
		&:nth-child(3) {
			.icon_img{
				display: block;
				margin: -40rpx auto 0rpx;
				width: 80rpx;
				img{
					width: 100%;
				}
			}
		}
	}
	.cur{
		color: #fff;
	}
}
</style>
