<template>
	<view class="award">
		<view class="header">
			<view class="headx">
				<view>{{$t('Total.number.of.people')}}</view>
				<view class="nums">{{awardInfo.num}}</view>
			</view>
			<view class="headx">
				<view>{{$t('Team.commission')}}</view>
				<view class="numx">{{awardInfo.total}}</view>
			</view>
		</view>
		<view class="title">{{$t('Invitation.Record')}}</view>
		<view class="cont" v-if="awardInfo.list.length > 0">
			<view class="center" v-for="(item,index) in awardInfo.list" :key="index">
				<view class="one">
					<view>{{item.num}}</view>
					<view class="id">ID:{{item.id}}</view>
				</view>
				<view class="numl">₫{{item.price}}</view>
				<view class="btnl">
					<button class="mini-btn" type="warn" size="mini" v-if="item.type == 1">{{$t('receive')}}</button>
					<button class="mini-btnx" type="warn" size="mini" v-else>{{$t('Received')}}</button>
				</view>
			</view>
			<view class="bots"><span>——————</span>{{$t('No.further.data.available.at.the.moment')}}<span>——————</span></view>
		</view>
		<view class="nothave" v-else>
			<image class="have_img" src="../../static/img/nothave.png"></image>
			<view class="have_p">{{$t('no.data')}}</view>
		</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	import { invitereward } from '@/api/home.js'
	export default {
		data() {
			return {
				navmar: {
					title: this.$t('Invitation.rewards')
				},
				awardList: [
					{num: '147369', id: '70' ,price: '1.00', type: 1},
					{num: '147369', id: '70' ,price: '1.00', type: 1},
					{num: '147369', id: '70' ,price: '1.00', type: 0},
					{num: '147369', id: '70' ,price: '1.00', type: 1}
				],
				awardInfo: []
			}
		},
		onShow() {
			this.awardInfo = {
				'num' :  1,
				'total' :  1,
				'list' : this.awardList
			}
			// this.getinvitereward()
		},
		methods: {
			getinvitereward(){
				const getData = {
					token: uni.getStorageSync('token'),
					page: 1,
					limit: 20
				}
				invitereward(getData).then(res => {
					this.awardInfo = res.data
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
.award{
	width: 100%;
	background-color: #151515;
	height: 100%;
	padding: 120rpx 22rpx 60rpx;
	box-sizing: border-box;
	color: #fff;
	font-size:28rpx;
	//font-family: 'MyFont', sans-serif;
	.header{
		background-image: url('/static/img/bgs.b3f6ab5b.png');
		background-size: 100% 100%;
		height: 330rpx;
		padding: 28rpx;
		box-sizing: border-box;
		color: #999;
		.nums{
			color: #fff;
			font-size: 58rpx;
			margin: 10rpx 0 50rpx;
		}
		.numx{
			color: #fff;
			font-size: 40rpx;
			margin: 10rpx 0 0rpx;
		}
	}
	.title{
		margin: 28rpx 0;
	}
	.cont{
		background: #202020;
		padding: 30rpx;
		box-sizing: border-box;
		border-radius: 12rpx;
		height: 60vh;
		.center{
			display: flex;
			justify-content: space-between;
			margin-bottom: 20rpx;
			.one{
				width: 33.3%;
				text-align: left;
				.id{
					font-size: 20rpx;
					color: #999;
				}
			}
			.numl{
				width: 33.3%;
				text-align: center;
			}
			.btnl{
				width: 33.3%;
				text-align: right;
				.mini-btn{
					width: 140rpx;
					background-color: #ffa10d;
				}
				.mini-btnx{
					padding: 0 10rpx;
					width: 140rpx;
					background-color: #cccccc;
					color: #151515;
				}
			}
		}
		.bots{
			margin-top: 40rpx;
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
		height: 60vh;
		.have_img{
			width: 180rpx;
			height: 180rpx;
		}
	}
}
</style>
