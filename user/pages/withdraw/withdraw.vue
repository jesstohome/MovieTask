<template>
	<view class="withdraw">
		<view class="title">{{$t('Withdrawal.amount')}}</view>
		<view class="iptx">
			<input v-model="nums" type="number">
			<view>₫</view>
		</view>
		<view class="desc">{{$t('Withdrawable.amount')}}{{userInfo.money}}₫</view>
		<!-- <view class="way">
			<view class="titx">{{$t('Withdrawal.to')}}</view>
			<view class="uni-list">
				<view class="uni-list-cell">
					<view class="uni-list-cell-db">
						<picker @change="bindPickerChange" :value="index" :range="array">
							<view class="uni-input">{{array[index]}}</view>
						</picker>
					</view>
				</view>
				<uni-icons type="forward" size="20"></uni-icons>
			</view>
		</view> -->
		<!-- <view class="user">
			<view class="userlist">
				<view class="name">{{$t('title.of.account')}}</view>
				<view class="number">123131313132123</view>
			</view>
			<view class="userlist">
				<view class="name">{{$t('Bank.Name')}}</view>
				<view class="number">CAJA POP MEXICA</view>
			</view>
			<view class="userlist">
				<view class="name">{{$t('Account.password')}}</view>
				<view class="number">123123132</view>
			</view>
			<view class="userlist">
				<view class="name">{{$t('IFSC.code')}}</view>
				<view class="number">123123132</view>
			</view>
			<view class="userlist">
				<view class="name">{{$t('Mobile.phone.number')}}</view>
				<view class="number">123131313132123</view>
			</view>
		</view> -->
		<view class="pasd">
			<view class="tits">{{$t('Payment.password')}}</view>
			<view class="iptx">
				<input :placeholder="this.$t('Please.enter.the.payment.password')" type="password" v-model="password"/>
			</view>
		</view>
		<view class="btni" @click="dowithdraw()">{{$t('Withdrawal')}}</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	import { teamindex,withdraw } from '@/api/home.js'
	export default {
		data() {
			return {
				navmar: {
					title: this.$t('Withdrawal'),
				},
				numList: [
					{num: '10', id: 0},{num: '50', id: 1},{num: '100', id: 2},{num: '300', id: 3},{num: '500', id: 4},{num: '1000', id: 5},{num: '2000', id: 6},{num: '5000', id: 7}
				],
				curId: -1,
				nums: '',
				password:'',
				array: ['BANK', 'TRC20', 'ERC20'],
				index: 0,
				userInfo: ''
			}
		},
		onShow() {
			this.getteamindex()
		},
		// watch:{
		// 	nums:function(val){
		// 		let value = val.replace(/,/g, '')
		// 		//this.nums = value.replace(/\B(?=(\d{3})+(?!\d))/g, ",")				
		// 		this.nums = Number(value).toLocaleString();
		// 	}
		// },
		methods: {
			numclick(res) {
				this.curId = res.id,
				this.nums = res.num
			},
			bindPickerChange: function(e) {
				console.log('picker发送选择改变，携带值为', e.detail.value)
				this.index = e.detail.value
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
			dowithdraw()
			{
				if(this.nums == ''){
					uni.showToast({
						title: this.$t('Please.enter.the.amount'),
						icon: 'none'
					})
				}else if(this.password == '') {
					uni.showToast({
						title: this.$t('Enter.payment.password'),
						icon: 'none'
					})
				}else{
					const getData = {
						// price: this.nums.replace(/,/g, ''),
						price: this.nums,
						pay_password: this.password,
					}
					withdraw(getData).then(res => {
						if(res.code == 0){
							uni.showToast({
								title: res.msg,
								icon: 'none'
							})
						}else if(res.code == 1){
							uni.showToast({
								title: res.msg,
								icon: 'none'
							})
							setTimeout(() =>{
								uni.navigateBack()
							},2000)
						}
					})
				}
			}
		}
	}
</script>

<style lang="scss" scoped>
@font-face {
	font-family: 'MyFont';
	src: url('/static/mt-fotx.ttf') format('truetype');
}
.withdraw{
	//font-family: 'MyFont', sans-serif;
	background: #151515;
	height: 100vh;
	color: #fff;
	padding: 100rpx 30rpx 160rpx;
	box-sizing: border-box;
	.title{
		margin: 50rpx 0 28rpx 16rpx;
		box-sizing: border-box;
	}
	.iptx{
		background-color: #202020;
		display: flex;
		align-items: center;
		justify-content: space-between;
		height: 120rpx;
		border-radius: 10rpx;
		padding: 0 40rpx;
		box-sizing: border-box;
		input{
			font-size: 50rpx;
		}
	}
	.desc{
		font-size: 26rpx;
		color: #999;
		margin-top: 10rpx;
	}
	.way{
		margin: 40rpx 0rpx;
		box-sizing: border-box;
		.titx{
			margin-bottom: 30rpx;
		}
		.uni-list{
			background: #202020;
			line-height: 92rpx;
			border-radius: 12rpx;
			padding: 0 30rpx;
			display: flex;
			justify-content: space-between;
			.uni-list-cell{
				flex: 1;
			}
		}
	}
	.user{
		background: #202020;
		border-radius: 12rpx;
		padding: 40rpx 26rpx;
		.userlist{
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-top: 60rpx;
			box-sizing: border-box;
			&:nth-child(1) {
				margin-top: 0rpx;
			}
			.name{
				color: #999;
			}
		}
	}
	.pasd{
		.tits{
			margin: 40rpx 0;
		}
		.iptx{
			background: #202020;
			line-height: 92rpx;
			border-radius: 12rpx;
			padding: 0 30rpx;
			width: 100%;
			input{
				width: 100%;
				font-size: 28rpx;
			}
		}
	}
	.Upload{
		display: flex;
		justify-content: space-between;
		background: #202020;
		margin: 26rpx 0;
		padding: 32rpx;
		box-sizing: border-box;
		.tits{
			text-align: left;
			margin: 0;
			color: #acb1b0;
			font-size: 24rpx;
		}
		image{
			width: 160rpx;
			height: 160rpx;
		}
	}
	.btni{
		margin-top: 60rpx;
		width:100%;
		height: 88rpx;
		line-height: 88rpx;
		background-image: url('/static/img/loginBtn.96bdc5ce.png');
		background-size: 100% 100%;
		text-align: center;
	}
}
</style>
