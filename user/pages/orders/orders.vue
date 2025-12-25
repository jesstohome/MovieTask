<template>
	<view class="orders">
		<view class="title">{{$t('Obtain')}}</view>
		<view :class="'header'+Info.level_info.level">
			<view>{{$t('need')}} {{Info.level_info.min_amount-Info.commission.money>0?Info.level_info.min_amount-Info.commission.money:0}}₫ {{$t('Upgradable')}}</view>
			<view>{{$t('Commission')}}：{{Info.level_info.earn_rate}}% | {{Info.level_info.order_num}} {{$t('Order')}}</view>
		</view>
		<view class="newlist">
			<view class="newbox"></view>
			<view class="newlists">
				<image src="../../static/img/notice.png"></image>
				<view style="width: 580rpx;height: 100%;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;" v-if="Info">{{Info.notice[0].desc}}</view>
			</view>
		</view>
		<view class="details">
			<view class="title">{{$t('Commission.details')}}</view>
			<view class="details_box">
				<view class="one">
					<view class="info">{{$t('balance')}}</view>
					<view class="nums" v-if="Info.commission">{{Info.commission.money}}₫</view>
				</view>
				<view class="two">
					<view class="t_left">
						<view class="info">{{$t('Personal.commission')}}</view>
						<view class="nums" v-if="Info">{{Info.commission.mine_earn}}₫</view>
					</view>
					<view class="t_left">
						<view class="info">{{$t('Team.commission')}}</view>
						<view class="nums" v-if="Info">{{Info.commission.group_earn}}₫</view>
					</view>
				</view>
				<button class="btny" :disabled="anniu" @click="dotask()">{{$t('Get.Task')}}</button>
			</view>
		</view>
		<view class="orderslist">
			<view class="lilist">
				<view class="tit">{{$t('Completed.orders')}}</view>
				<view class="num" v-if="Info">{{Info.orderinfo.finishOrder}}</view>
			</view>
			<view class="lilist">
				<view class="tit">{{$t('weiwanchengdingdan')}}</view>
				<view class="num" v-if="Info">{{Info.orderinfo.yesterday_earn}}</view>
			</view>
			<view class="lilist">
				<view class="tit">{{$t('Today.is.commission')}}</view>
				<view class="num" v-if="Info">{{Info.orderinfo.today_earn}}₫</view>
			</view>
			<view class="lilist">
				<view class="tit">{{$t('Total.income')}}</view>
				<view class="num" v-if="Info">{{Info.commission.total_earn}}₫</view>
			</view>
		</view>
		<tabmar :page = "3"></tabmar>
		<zero-loading v-if="loading"></zero-loading>
		<view class="divtoast" v-if="toastvi">
			<view class="divtoastitem">
				{{toastvalue}}
			</view>
		</view>
		<view class="tanchuanga" v-if="tanchuang">
			<view class="tanchuangb">
				<view class="tanchuangc" style="text-align: center;font-size: 16px;">
					
					<view style="font-size: 20px;overflow: hidden;margin-top: 24rpx;line-height: 42rpx;max-height: 84rpx;">{{tanchuangdata.name}}</view>
					
					<image style="width: 200rpx;height: 260rpx;" :src="tanchuangdata.image" mode=""></image>
					<view class="" style="display: flex;flex-direction: column;height: 340rpx;justify-content: space-between;">
						<view class="">
							{{$t('dingdannum')}}: {{tanchuangdata.number}}
						</view>
						<view class="">
							{{$t('Order.amount')}}: {{tanchuangdata.price}}
						</view>
						<view class="">
							{{$t('Order.revenue')}}: {{tanchuangdata.shouyi}}
						</view>
						<view style="font-size: 14px;">{{$t('dingdanhao')}}: {{tanchuangdata.sn_id}}</view>
						<button style="" size="mini" :disabled="anniu" @click="doorderb(tanchuangdata.order_id)">{{$t('confirm')}}</button>
					</view>
					
				</view>
			</view>			
			<view class="" style="margin-top: 40rpx;">
				<image style="width: 80rpx;height: 80rpx;" src="../../static/img/guanbi.png" @click="tanchuang=false" mode=""></image>
			</view>
		</view>
	</view>
</template>

<script>
	import { orderindex,gettask,finishorder } from '@/api/home.js'
	export default {
		data() {
			return {
				tanchuang:false,
				tanchuangdata:{},
				Info: '',
				loading: false,
				toastvi:false,
				toastvalue:'',
				anniu:false
			}
		},
		onShow() {
			this.getInfo()
		},
		methods: {
			doorder(e){
				this.tanchuangdata.name = e.name
				this.tanchuangdata.price = e.price
				this.tanchuangdata.shouyi = e.shouyi
				this.tanchuangdata.number = e.number
				this.tanchuangdata.image = e.image
				this.tanchuangdata.order_id = e.id
				this.tanchuangdata.sn_id = e.sn_id
				this.tanchuang = true
			},
			dotask() {
				this.loading = true
				this.anniu = true
				let that = this
				setTimeout(function() {
					
					gettask().then(res => {
						that.loading = false
						if(res.code == 1){
							uni.showToast({
								title: res.msg,
								icon: 'none'
							})
							if(res.data){
								that.doorder(res.data)
							}
							
						}else{
							that.toastvalue = res.msg
							that.toastvi = true
							setTimeout(()=>{
								that.toastvi = false
								that.toastvalue = ''
							},2000)
						}
						that.anniu = false
					})
				}, 2000);
			},
			doorderb(e){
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
							this.tanchuang = false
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
				orderindex().then(res => {
					this.Info = res.data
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
.tanchuanga{
	 position: fixed;
	 top: 1px;
	 z-index: 2;
	 width: 92%;
	 height: 100%;
	 display: flex;
	 justify-content: center;
	 align-items: center;
	 flex-direction: column;
	 .tanchuangb{
		 width: 500rpx;
		 height: 700rpx;
		 border-radius: 10px;
		 background-image: url('/static/img/bitmap.jpg');
		 background-size: 100%;
		 background-repeat: round;
		 position: relative;
		 .tanchuangc{
			 background-color: #00000085;
			 width: 500rpx;
			 height: 700rpx;
			 position: absolute;
			 border-radius: 10px;
		 }
	 }
}
.divtoast{
	position: fixed;
	z-index: 9999;
	height: 100%;
	width: 100%;
	left: 0px;
	top: 0px;
	display: flex;
	align-items: center;
	justify-content: center;
	.divtoastitem{
		width: 300rpx;
		font-family: auto;
		background-color: #0006;
		padding: 15px;
		border-radius: 20px;
		font-size: 14px;
	}
}
.orders{
	background: #151515;
	color: #fff;
	//font-family: 'MyFont', sans-serif;
	padding: 36rpx 32rpx 180rpx;
	font-size: 28rpx;
	position: absolute;
	width: 92%;
	.title{
		font-size: 46rpx;
	}
	.header1{
		margin-top: 40rpx;
		height: 310rpx;
		background-image: url('/static/img/vip1.c6221477.png');
		background-size: 100% 100%;
		padding: 110rpx 0 0 40rpx;
		box-sizing: border-box;
		line-height: 60rpx;
		color: #f5f5f5;
	}
	.header2{
		margin-top: 40rpx;
		height: 310rpx;
		background-image: url('/static/img/vip2.2fe82b1d.png');
		background-size: 100% 100%;
		padding: 110rpx 0 0 40rpx;
		box-sizing: border-box;
		line-height: 60rpx;
		color: #f5f5f5;
	}
	.header3{
		margin-top: 40rpx;
		height: 310rpx;
		background-image: url('/static/img/vip3.f312d637.png');
		background-size: 100% 100%;
		padding: 110rpx 0 0 40rpx;
		box-sizing: border-box;
		line-height: 60rpx;
		color: #f5f5f5;
	}
	.header4{
		margin-top: 40rpx;
		height: 310rpx;
		background-image: url('/static/img/vip4.png');
		background-size: 100% 100%;
		padding: 110rpx 0 0 40rpx;
		box-sizing: border-box;
		line-height: 60rpx;
		color: #f5f5f5;
	}
	.header5{
		margin-top: 40rpx;
		height: 310rpx;
		background-image: url('/static/img/vip5.png');
		background-size: 100% 100%;
		padding: 110rpx 0 0 40rpx;
		box-sizing: border-box;
		line-height: 60rpx;
		color: #f5f5f5;
	}
	.header6{
		margin-top: 40rpx;
		height: 310rpx;
		background-image: url('/static/img/vip6.png');
		background-size: 100% 100%;
		padding: 110rpx 0 0 40rpx;
		box-sizing: border-box;
		line-height: 60rpx;
		color: #f5f5f5;
	}
	.newlist{
		margin: 42rpx 0 20rpx;
		width: 100%;
		padding: 12rpx 26rpx 46rpx;
		box-sizing: border-box;
		display: flex;
		align-items: center;
		position: relative;
		.newbox{
			width: 100%;
			height: 70rpx;
			background-image: linear-gradient(to right, rgba(0, 0, 0, 0), rgba(80, 80, 80, 1));
			border-radius: 50rpx;
			opacity: 0.3;
			position: absolute;
			top: 0;
			left: 0;
		}
		.newlists{
			display: flex;;
			align-items: center;
			image{
				width: 44rpx;
				height: 44rpx;
				margin-right: 30rpx;
			}
		}
	}
	.details{
		.title{
			font-size: 32rpx;
		}
		.details_box{
			margin-top: 30rpx;
			background: #202020;
			border-radius: 6px;
			padding: 36rpx 30rpx;
			box-sizing: border-box;
			.one{
				.info{
					color: #999;
				}
				.nums{
					font-size: 54rpx;
					color: #fff;
					margin-top: 11px;
				}
			}
			.two{
				margin-top: 80rpx;
				display: flex;
				align-items: center;
				.t_left{
					width: 50%;
					.info{
						color: #999;
					}
					.nums{
						font-size: 32rpx;
						color: #fff;
						margin-top: 11px;
					}
				}
			}
			.btny{
				margin-top: 50rpx;
				line-height: 90rpx;
				text-align: center;
				background-image: url('/static/img/loginBtn.96bdc5ce.png');
				background-size: 100% 100%;
				color: #fff;
				background-color: #00000000;
			}
		}
	}
	.orderslist{
		display: flex;
		    flex-direction: row;
		    flex-wrap: wrap;
		    justify-content: space-between;
		.lilist{
			background-image: url('/static/img/img4.16219074.png');
			background-size: 100% 100%;
			margin-top: 26rpx;
			width: 48%;
			.tit{
				padding: 34rpx 34rpx 30rpx;
				color: #999;
				font-size: 28rpx;
			}
			.num{
				padding: 30rpx 34rpx 34rpx;
				color: #fff;
				font-size: 38rpx;
			}
			&:nth-child(2) {
				background-image: url('/static/img/img1.49b57d11.png');
			}
			&:nth-child(3) {
				background-image: url('/static/img/img2.4778a456.png');
			}
			&:nth-child(4) {
				background-image: url('/static/img/img3.2156bb73.png');
			}
		}
	}
}
</style>
