<template>
	<view class="order">
		<view class="header">
			<view class="title">{{$t('Task')}}</view>
			<view class="tab">
				<view class="tab_list" :class="{'cur': curId == 0}" @click="changep(0)">{{$t('whole')}} <view class="botms"></view></view>
				<view class="tab_list" :class="{'cur': curId == 1}" @click="changep(1)">{{$t('Incomplete')}} <view class="botms"></view></view>
				<view class="tab_list" :class="{'cur': curId == 2}" @click="changep(2)">{{$t('complete')}} <view class="botms"></view></view>
				<view class="tab_list" :class="{'cur': curId == 3}" @click="changep(3)">{{$t('freeze')}} <view class="botms"></view></view>
			</view>
		</view>
		<view class="orderlist">
			<view v-if="prodList.length > 0">
				<view class="orderbox" v-for="(item,index) in prodList" :key="index">
					<view class="box_top">
						<view class="time">{{item.create_time}}</view>
						<view class="type" v-if="item.status == 2">{{$t('Completed')}}</view>
						<view class="type1" v-if="item.status == 1">{{$t('Incomplete')}}</view>
						<view class="type3" v-if="item.status == 3">{{$t('freeze')}}</view>
					</view>
					<view class="product">
						<view class="prod_img">
							<image :src="item.image"></image>
						</view>
						<view class="prod_right">
							<view class="desc">{{item.Desc}}</view>
							<view class="btnq">
								<view class="btn">{{$t('Order.amount')}}</view>
								<view class="num">{{item.price}}₫</view>
								
							</view>
							<view class="nums">
								<view class="btn">{{$t('Order.revenue')}}</view>
								<view class="num">{{item.shouyi}}₫</view>
							</view>
							<button class="wanbt" :disabled="anniu" v-if="item.status == 1" @click="doorder(item.order_id)">{{$t('complete')}}</button>
						</view>
					</view>
					<view class="Por_desc">{{item.name}}</view>
				</view>
			</view>
			<view class="nothave" v-else>
				<image class="have_img" src="../../static/img/nothave.png"></image>
				<view class="have_p">{{$t('no.data')}}</view>
			</view>
		</view>
		<zero-loading v-if="loading"></zero-loading>
		<tabmar :page = "2"></tabmar>
		
	</view>
</template>

<script>
	import { taskList,finishorder } from '@/api/home.js'
	export default {
		data() {
			return {				
				curId: 0,
				prodList: [
					
					// {time: '2023-07-10 03:45:44', type: 1, Img: '../../static/img/5f3f3300a2e440259e7cdbaf0bc020f5_file.jpg', Desc: 'Takeda Co., Ltd. [leggings, seat, chair] ~ a seat that is good for the waist, ゴブラン 54×45×45 A8-YZ45A2H', price: '980.00', price1: '78.40'},
					// {time: '2023-07-10 03:45:44', type: 1, Img: '../../static/img/5f3f3300a2e440259e7cdbaf0bc020f5_file.jpg', Desc: 'Takeda Co., Ltd. [leggings, seat, chair] ~ a seat that is good for the waist, ゴブラン 54×45×45 A8-YZ45A2H', price: '980.00', price1: '78.40'},
					// {time: '2023-07-10 03:45:44', type: 1, Img: '../../static/img/5f3f3300a2e440259e7cdbaf0bc020f5_file.jpg', Desc: 'Takeda Co., Ltd. [leggings, seat, chair] ~ a seat that is good for the waist, ゴブラン 54×45×45 A8-YZ45A2H', price: '980.00', price1: '78.40'},
					// {time: '2023-07-10 03:45:44', type: 1, Img: '../../static/img/5f3f3300a2e440259e7cdbaf0bc020f5_file.jpg', Desc: 'Takeda Co., Ltd. [leggings, seat, chair] ~ a seat that is good for the waist, ゴブラン 54×45×45 A8-YZ45A2H', price: '980.00', price1: '78.40'},
					// {time: '2023-07-10 03:45:44', type: 1, Img: '../../static/img/5f3f3300a2e440259e7cdbaf0bc020f5_file.jpg', Desc: 'Takeda Co., Ltd. [leggings, seat, chair] ~ a seat that is good for the waist, ゴブラン 54×45×45 A8-YZ45A2H', price: '980.00', price1: '78.40'}
				],
				prodList1:[],
				prodList2:[],
				prodList3:[],
				loading: false,
				anniu:false
			}
		},
		onShow() {
			this.getInfo()
		},
		methods: {
			changep(e)
			{
				this.curId = e
				this.getInfo()
			},
			doorder(e){				
				this.loading = true
				this.anniu = true
				let getData = {
					id: e
				}
				let that = this
				setTimeout(function() {
					finishorder(getData).then(res => {
						that.loading = false
						if(res.code == 1){
							uni.showToast({
								title: res.msg,
								icon: 'none'
							})
							
							setTimeout(()=>{
								uni.navigateTo({
									url: '/pages/order/order'
								})
							},1200)
						}else{
							uni.showToast({
								title: res.msg,
								icon: 'none'
							})
						}
						that.anniu = false
					})
				}, 2000);
				
			},
			getInfo() {
				let getData = {
					status: this.curId
				}
				taskList(getData).then(res => {
					this.prodList = res.data
					console.log(res.data)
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

.order{
	background: #151515;
	color: #fff;
	//font-family: 'MyFont', sans-serif;
	padding: 260rpx 0 160rpx;
	font-size: 28rpx;
	height: 100%;
	.header{
		z-index: 1;
		padding: 26rpx 26rpx 0rpx;
		box-sizing: border-box;
		background: #151515;
		position: fixed;
		top: 0;
		left: 0;
		right: 0;
		.title{
			font-size: 46rpx;
		}
		.tab{
			padding: 60rpx 40rpx 50rpx;
			display:flex;
			align-items: center;
			justify-content: space-around;
			.tab_list{
				color: #999;
				.botms{
					height: 6rpx;
					width: 45rpx;
					margin: 8rpx auto;
					// background:#fff;
				}
			}
			.cur{
				color: #fff;
				.botms{
					height: 6rpx;
					width: 45rpx;
					margin: 10rpx auto;
					background:#e6242a;
				}
				// border-bottom: 10rpx solid #e6242a;
			}
		}
	}
	.orderlist{
		width: 100%;
		min-height: 100vh;
		padding: 0 32rpx 60rpx;
		box-sizing: border-box;
		.orderbox{
			border-radius: 20rpx;
			background: #202020;
			margin-bottom: 26rpx;
			.box_top{
				display: flex;
				align-items: center;
				justify-content: space-between;
				padding: 22rpx;
				box-sizing: border-box;
				padding-bottom: 24rpx;
				border-bottom: 1rpx solid #666;
				.time{}
				.type{
					color: green;
				}
				.type1{
					color: yellow;
				}
				.type2{
					color: red;
				}
				
			}
			.product{
				padding: 22rpx;
				box-sizing: border-box;
				display: flex;
				.prod_img{
					width: 190rpx;
					height: 280rpx !important;
					image{
						width: 100%;
						height: 100%;
					}
				}
				.prod_right{
					flex: 1;
					margin-left: 30rpx;
					.desc{}
					.btnq{
						display: flex;
						justify-content: space-between;
						flex-direction: column;
						margin: 36rpx 0 26rpx;
						.btn{
							width: 50%;
						}
						.num{
							font-size: 42rpx;
							color: #e6242a;
							width: 50%;
						}
					}
					.nums{
						display: flex;
						justify-content: space-between;
						flex-direction: column;
						.num{
							font-size: 42rpx;
							color: #e6242a;
							width: 50%;
						}
					}
					.wanbt{
						height: 60rpx;
						width: 140rpx;
						border-radius: 10rpx;
						background-color: #008364;
						font-size: 20rpx;
						text-align: center;
						line-height: 60rpx;
						float: right;
						margin-top: 60rpx;
						margin-right: 20rpx;
						padding: 0;
						color: #fff;
					}
				}
			}
			.Por_desc{
				padding: 22rpx;
				color: #999;
				box-sizing: border-box;
			}
		}
		.nothave{
			padding-top: 260rpx;
			text-align: center;
			height: 100vh;
			.have_img{
				width: 180rpx;
				height: 180rpx;
			}
		}
	}
}
</style>
