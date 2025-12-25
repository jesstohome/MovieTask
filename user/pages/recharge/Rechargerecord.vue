<template>
	<view class="Rechargerecord">
		<view class="rcordbox" v-if="rcordList.length > 0">
			<view class="rcordlist" v-for="(item,index) in rcordList" :key="index">
				<view class="list_t">
					<view v-if="item.status == 'payed'">{{$t('yizhifu')}}</view>
					<view v-else-if="item.status == 'nopay'">{{$t('weizhifu')}}</view>
					<view v-else>{{$t('yiquxiao')}}</view>
					<view>+{{item.order_price}}₫</view>
				</view>
				<view class="list_b">{{item.create_time}}</view>
			</view>
			<view class="bots">{{$t('No.further.data.available.at.the.moment')}}</view>
		</view>
		<view class="nothave" v-else>
			<image class="have_img" src="../../static/img/nothave.png"></image>
			<view class="have_p">{{$t('no.data')}}</view>
		</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	import { topup_order } from '@/api/home.js'
	export default {
		data() {
			return {
				navmar: {
					title: this.$t('Recharge.Record')
				},
				rcordList: [
					{type: '待充值', num: '300.00', time: '2023-07-14 21:27:02'},
					{type: '待充值', num: '300.00', time: '2023-07-14 21:27:02'},
					{type: '充值成功', num: '300.00', time: '2023-07-14 21:27:02'},
					{type: '待充值', num: '300.00', time: '2023-07-14 21:27:02'},
					{type: '待充值', num: '300.00', time: '2023-07-14 21:27:02'},
					{type: '待充值', num: '300.00', time: '2023-07-14 21:27:02'}
				]
			}
		},
		onShow() {
			this.getorder()
		},
		methods: {
			getorder(){
				let getData = {
				}
				topup_order(getData).then(res => {
					this.rcordList = res.data.data
					console.log(res.data.data)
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
.Rechargerecord{
	background: #151515;
	min-height: 100vh;
	padding: 120rpx 28rpx 160rpx;
	box-sizing: border-box;
	color: #fff;
	font-size:28rpx;
	//font-family: 'MyFont', sans-serif;
	.rcordbox{
		.rcordlist{
			width: 100%;
			margin: 20rpx auto;
			padding: 15px;
			border-radius: 6px;
			background-color: #202020;
			box-sizing: border-box;
			.list_t{
				display: flex;
				justify-content: space-between;
				align-items: center;
			}
			.list_b{
				color: #999;
				margin-top: 20rpx;
			}
		}
		.bots{
			color: #999;
			text-align: center;
			span{
				letter-spacing: -6rpx;
				margin: 0 16rpx;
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
</style>
