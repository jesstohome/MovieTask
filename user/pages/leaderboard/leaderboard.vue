<template>
	<view class="leaderboard">
		<view class="header">
			<view class="title">{{$t('Leaderboard')}}</view>
		</view>
		<view class="order">
			<view class="orderlist" v-for="(item,index) in rankinginfo" :key="index">
				<view class="leftnum">
					<!-- <image :src="item.imgUrl"></image> -->
					<view class="numone" v-if="index+1 == 1"></view>
					<view class="numtwo" v-else-if="index+1 == 2"></view>
					<view class="numthree" v-else-if="index+1 == 3"></view>
					<view class="numx" v-else>{{index+1}}</view>
				</view>
				<view class="rightnum">
					<image class="numimg" :src="item.avatar"></image>
					<view class="numtop">
						<view>
							<view class="leve1" @click="like(item.id)" v-if="item.is_help">♡</view>
							<view class="leve" @click="like(item.id)" v-else>♥</view>
						</view>
						<view class="bots">
							<view>{{item.nickname}}</view>
							<view class="price">₫{{item.money}}</view>
						</view>
					</view>
				</view>
			</view>
		</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	import { indexhelp } from '@/api/home.js'
	import { indexhome } from '@/api/home.js'
	export default {
		data() {
			return {
				navmar: '',
				dzlist: [
					{imgUrl: '/static/img/numone.png', info: '钢铁侠', price: '50.00', bckimg: '../../static/img/bckone.jpg'},
					{imgUrl: '/static/img/numtwo.png', info: '翻斗花园', price: '50.00', bckimg: '../../static/img/bcktwo.jpg'},
					{imgUrl: '/static/img/numthree.png', info: '米奇妙妙屋', price: '50.00', bckimg: '../../static/img/bckthree.jpg'}
				],
				rankinginfo: []
			}
		},
		onShow() {
			this.getranking();
		},
		methods: {
			getranking() {
				const getData = {
					token: uni.getStorageSync('token')
				}
				indexhome(getData).then(res => {
					this.rankinginfo = res.data.notice
				})
			},
			like(id) {
				// const getData = {
				// 	token: uni.getStorageSync('token'),
				// 	id: id
				// }
				// indexhelp(getData).then(res => {
				// 	this.getranking();
				// })
			}
		}
	}
</script>

<style lang="scss" scoped>
@font-face {
	font-family: 'MyFont';
	src: url('/static/mt-fotx.ttf') format('truetype');
}
.leaderboard{
	width: 100%;
	background-image: url('/static/img/paihang.0ea23dae.png');
	background-size: 100%;
	background-repeat: no-repeat;
	background-color: #151515;
	height: 100%;
	padding: 40rpx 0rpx 160rpx;
	box-sizing: border-box;
	color: #fff;
	font-size:28rpx;
	//font-family: 'MyFont', sans-serif;
	.header{
		width: 100%;
		.title{
			font-size: 48rpx;
			margin: 200rpx 0 160rpx 30rpx;
		}
	}
	.order{
		width: 100%;
		padding: 32rpx 32rpx 0rpx;
		box-sizing: border-box;
		.orderlist{
			margin-bottom: 40rpx;
			display: flex;
			align-items: center;
			justify-content: space-between;
			.leftnum{
				width:60rpx;
				height: 60rpx;
				margin-right: 40rpx;
				.numx{
					margin-left: 6rpx;
					width: 100%;
					height: 100%;
					background-image: url('../../static/img/numx.png');
					background-size: 100% 100%;
					background-position-x: -6rpx;
					text-align: center;
					line-height: 60rpx;
					color: #0f7777;
				}
				.numone{
					width: 100%;
					height: 100%;
					background-image: url('/static/img/numone.png');
					background-size: 100% 100%;
				}
				.numtwo{
					width: 100%;
					height: 100%;
					background-image: url('/static/img/numtwo.png');
					background-size: 100% 100%;
				}
				.numthree{
					width: 100%;
					height: 100%;
					background-image: url('/static/img/numthree.png');
					background-size: 100% 100%;
				}
			}
			.rightnum{
				// width: 480rpx;
				flex: 1;
				border-radius: 32rpx;
				height: 220rpx;
				background-color: #202020;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				padding: 10rpx 26rpx 30rpx;
				box-sizing: border-box;
				position: relative;
				overflow: hidden;
				.numimg{
					width: 100%;
					// height:100%;
					z-index: 1;
					position: absolute;
					top: -60rpx;
					right: 0;
					bottom: 0;
					left: 0;
				}
				.numimg::before{
					content: '';
					position: absolute;
					top: 0;
					left: 0;
					width: 100%;
					height: 100%;
					background-color: rgba(0, 0, 0, 0.6);
				}
				.numtop{
					// position: absolute;
					width: 100%;
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					height: 100%;
					z-index: 2;
					.leve1{
						color: #fff;
						font-size: 50rpx;
						text-align: right;
					}
					.leve{
						color: #e6242a;
						font-size: 50rpx;
						text-align: right;
					}
					.bots{
						display: flex;
						align-items: center;
						justify-content: space-between;
						.price{
							color: #fff;
							font-weight: 600;
							font-size: 32rpx;
						}
					}
				}
				
			}
		}
	}
}
</style>
