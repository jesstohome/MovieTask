<template>
	<view class="viplevel">
		<view v-for="(item, index) in dzlist" :key="index">
			<view class="vipx">
				<view class="bakx" :style="[{'backgroundImage': 'url('+item.image+')'}]" @click="viplevel">
					<view>{{$t('Commission')}}：{{ item.earn_rate }}% | {{ item.order_num }} {{$t('Order')}}</view>
				</view>
			</view>
		</view>
		<!-- <view class="vipx">
			<view class="bakx" @click="viplevel">
				<view>{{$t('need')}} $1,000.00 {{$t('Upgradable')}}</view>
				<view>{{$t('Commission')}}：1.20% | 26 {{$t('Order')}}</view>
			</view>
		</view>
		<view class="vipx">
			<view class="bakx" @click="viplevel">
				<view>{{$t('need')}} $2,000.00 {{$t('Upgradable')}}</view>
				<view>{{$t('Commission')}}：8.00% | 36 {{$t('Order')}}</view>
			</view>
		</view> -->
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	import { indexhome } from '@/api/home.js'
	export default {
		data() {
			return {
				navmar: '',
				// dzlist: [
				// 	{imgUrl: '/static/img/numone.png', info: '钢铁侠', price: '50.00', bckimg: '../../static/img/bckone.jpg'},
				// 	{imgUrl: '/static/img/numtwo.png', info: '翻斗花园', price: '50.00', bckimg: '../../static/img/bcktwo.jpg'},
				// 	{imgUrl: '/static/img/numthree.png', info: '米奇妙妙屋', price: '50.00', bckimg: '../../static/img/bckthree.jpg'}
				// ],
				dzlist: [],
				likes: false
			}
		},
		onShow() {
			this.getindexhome()
		},
		methods: {
			getindexhome() {
				const getDatax = {
					token: uni.getStorage('token')
				}
				indexhome(getDatax).then(res => {
					this.dzlist = res.data.user_level
				})
			},
			like() {
				this.likes = !this.likes
			},
			viplevel() {
				
			}
		}
	}
</script>

<style lang="scss" scoped>
@font-face {
	font-family: 'MyFont';
	src: url('/static/mt-fotx.ttf') format('truetype');
}
.viplevel{
	width: 100%;
	background-color: #151515;
	// height: 100vh;
	padding: 80rpx 0rpx 160rpx;
	box-sizing: border-box;
	color: #fff;
	font-size:28rpx;
	//font-family: 'MyFont', sans-serif;
	.vipx{
		width: 100%;
		padding: 30rpx 26rpx 0rpx;
		box-sizing: border-box;
		.bakx{
			height: 300rpx;
			// background-image: url('/static/img/vip1.c6221477.png');
			background-size: 100% 100%;
			padding: 112rpx 0 0 50rpx;
			box-sizing: border-box;
			font-size: 24rpx;
			line-height: 60rpx;
			border-radius: 24rpx;
		}
		// &:nth-child(2){
		// 	.bakx{
		// 		background-image: url('/static/img/vip2.2fe82b1d.png');
		// 		background-size: 100% 100%;
		// 	}
		// }
		// &:nth-child(3){
		// 	.bakx{
		// 		background-image: url('/static/img/vip3.f312d637.png');
		// 		background-size: 100% 100%;
		// 	}
		// }
	}
}
</style>
