<template>
	<view class="team">
		<view class="title">{{$t('Team')}}</view>
		<view class="header">
			<view class="h_top">
				<view class="title">{{$t('Team.commission')}}</view>
				<view class="nums">{{userInfo.recom_money}}₫</view>
			</view>
			<view class="h_bottom">
				<view class="title">{{$t('Total.number.of.people')}}</view>
				<view class="nums">{{userInfo.recom_nums}}</view>
			</view>
		</view>
		<view class="tab">
			<!-- <view class="tab_list" :class="{'cur': curId == 0}" @click="curId = 0">{{$t('whole')}}<view class="botms" /></view> -->
			<!-- <view class="tab_list" :class="{'cur': curId == 1}" @click="curId = 1">{{$t('today')}}<view class="botms" /></view>
			<view class="tab_list" :class="{'cur': curId == 2}" @click="curId = 2">{{$t('yesterday')}}<view class="botms" /></view>
			<view class="tab_list" :class="{'cur': curId == 3}" @click="curId = 3">{{$t('This.month')}}<view class="botms" /></view> -->
		</view>
		<view class="btnbox"  v-if="Team && Team.length > 0">
			<view class="teamx">
				<view class="title">{{$t('First.level.team')}}</view>
				<view class="desc">
					<view class="tit">
						<view class="titx">{{$t('Number.of.team.members')}}</view>
						<view>{{Team[0].num}}</view>
					</view>
					<view class="tit">
						<view class="titx">{{$t('Team.Benefits')}}</view>
						<view>{{Team[0].yongjin}}₫</view>
					</view>
					<view class="tit">
						<view class="titx">{{$t('commission.rate')}}</view>
						<view>{{Team[0].rate}}%</view>
					</view>
				</view>
			</view>
			<view class="teamx">
				<view class="title">{{$t('First.level.team2')}}</view>
				<view class="desc">
					<view class="tit">
						<view class="titx">{{$t('Number.of.team.members')}}</view>
						<view>{{Team[1].num}}</view>
					</view>
					<view class="tit">
						<view class="titx">{{$t('Team.Benefits')}}</view>
						<view>{{Team[1].yongjin}}₫</view>
					</view>
					<view class="tit">
						<view class="titx">{{$t('commission.rate')}}</view>
						<view>{{Team[1].rate}}%</view>
					</view>
				</view>
			</view>
			<view class="teamx">
				<view class="title">{{$t('First.level.team3')}}</view>
				<view class="desc">
					<view class="tit">
						<view class="titx">{{$t('Number.of.team.members')}}</view>
						<view>{{Team[2].num}}</view>
					</view>
					<view class="tit">
						<view class="titx">{{$t('Team.Benefits')}}</view>
						<view>{{Team[2].yongjin}}₫</view>
					</view>
					<view class="tit">
						<view class="titx">{{$t('commission.rate')}}</view>
						<view>{{Team[2].rate}}%</view>
					</view>
				</view>
			</view>
		</view>
		<tabmar :page = "4"></tabmar>
	</view>
</template>

<script>
	import {team, teamindex} from '@/api/home.js'
	export default {
		data() {
			return {
				curId: 0,
				Team: '',
				userInfo:''
			}
		},
		onShow() {
			this.getteam()
			this.getteamindex()
		},
		methods: {
			getteam() {
				let getData = {
					token:uni.getStorageSync('token')
				}
				team(getData).then(res=>{
					this.Team = res.data
				}).catch(err=>{
				})
			},
			getteamindex() {
				let getData = {
					token:uni.getStorageSync('token')
				}
				teamindex(getData).then(res=>{
					this.userInfo = res.data.userinfo
				}).catch(err=>{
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
body{
	height: 100vh;
	background: #151515;
}
.team{
	background: #151515;
	color: #fff;
	//font-family: 'MyFont', sans-serif;
	font-size: 28rpx;
	min-height: 110vh;
	padding: 36rpx 32rpx 180rpx;
	box-sizing: border-box;
	.title{
		font-size: 46rpx;
	}
	.header{
		box-sizing: border-box;
		// width: 100%;
		height: 330rpx;
		margin: 30rpx auto;
		background: url('/static/img/bgs.b3f6ab5b.png');
		background-size: 100% 100%;
		display: flex;
		flex-direction: column;
		justify-content: space-around;
		padding-left: 32rpx;
		.h_top{
			.title{
				font-size: 32rpx;
				color: #999;
			}
			.nums{
				font-size: 50rpx;
			}
		}
		.h_bottom{
			.title{
				font-size: 32rpx;
				color: #999;
			}
			.nums{
				margin-top: 6rpx;
				font-size: 36rpx;
			}
		}
	}
	.tab{
		display: flex;
		justify-content: space-around;
		align-items: center;
		.tab_list{
			color: #999;
			.botms{
				height: 6rpx;
				width: 45rpx;
				margin: 8rpx auto;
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
		}
	}
	.btnbox{
		.teamx{
			background: #202020;
			border-radius: 12rpx;
			margin-bottom: 26rpx;
			.title{
				padding: 26rpx;
				box-sizing: border-box;
				border-bottom: 1rpx solid #444;
				font-size: 28rpx;
			}
			.desc{
				padding: 6rpx 26rpx;
				box-sizing: border-box;
				color: #fff;
				.tit{
					display: flex;
					justify-content: space-between;
					padding: 24rpx 0;
					.titx{
						color: #999;
					}
				}
			}
		}
	}
}
</style>
