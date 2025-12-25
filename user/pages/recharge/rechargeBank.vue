<template>
	<view class="rechargeBank">
		<view class="title">{{$t('Recharge.amount')}}</view>
		<view class="iptx">
			<input v-model="nums" type="number">
			<view>₫</view>
		</view>
		<!-- <view class="tits">{{$t('Quick.selection')}}</view>
		<view class="numx">
			<view class="num_list" v-for="(item,index) in numList" :key="index" :class="{'cur':curId == item.id}" @click="numclick(item)">₫{{item.num}}</view>
		</view> -->
		<!-- <view class="way">
			<view class="titx">{{$t('Recharge.method')}}</view>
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
		<!-- <view class="bank">
			<view class="titx">{{$t('bank_name')}}</view>
			<view class="bank_name">
				<view>{{bank_name}}</view>
				<image src="@/static/img/copys.png" @click="copy(1)"></image>
			</view>
			<view class="titx">{{$t('account_name')}}</view>
			<view class="account_name">
				<view>{{account_name}}</view>
				<image src="@/static/img/copys.png" @click="copy(2)"></image>
			</view>
			<view class="titx">{{$t('bank_account')}}</view>
			<view class="bank_account">
				<view>{{bank_account}}</view>
				<image src="@/static/img/copys.png" @click="copy(3)"></image>
			</view>
		</view> -->
		<view class="Upload">
			<view class="tits">{{$t('Payment.screenshot')}}</view>
			<!-- <image src="../../static/img/doload.27ed2b20.png"></image> -->
			<view class="bck" @click="clickbkc">
				<image v-if="imgUrl" :src="imgUrl"></image>
				<image v-else src="../../static/img/doload.27ed2b20.png"></image>
			</view>
		</view>
		
		<button class="btni" :disabled="anniu" @click="dorecharge()">{{$t('Recharge')}}</button>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	import { recharge,getbankinfo } from '@/api/home.js'
	import apiConfig from '@/api/config.js'
	export default {
		data() {
			return {
				navmar: {
					title: this.$t('Recharge'),
				},
				numList: [
					{num: '10', id: 0},{num: '50', id: 1},{num: '100', id: 2},{num: '300', id: 3},{num: '500', id: 4},{num: '1000', id: 5},{num: '2000', id: 6},{num: '5000', id: 7}
				],
				curId: -1,
				nums: '',
				array: ['QePay', 'JyPay'],
				index: 0,
				imgUrl: '',
				bank_name: '',
				account_name: '',
				bank_account: '',
				anniu:false
			}
		},
		onShow() {
			this.getbankinfo()
		},
		// watch:{
		// 	nums:function(val){
		// 		let value = val.replace(/,/g, '')
		// 		//this.nums = value.replace(/\B(?=(\d{3})+(?!\d))/g, ",")				
		// 		this.nums = Number(value).toLocaleString();
		// 	}
		// },
		methods: {
			getbankinfo() {
				getbankinfo().then(res => {
					if(res.code == 0){
						uni.showToast({
							title: res.msg,
							icon: 'none'
						})
					}else if(res.code == 1){
						this.bank_name = res.data.bank_name
						this.account_name = res.data.account_name
						this.bank_account = res.data.bank_account
						console.log(this.bank_name)
					}
				})
			},
			copy(info) {
				let that = this
				let str = ''
				console.log(info)
				if(info == 1) str = this.bank_name
				if(info == 2) str = this.account_name
				if(info == 3) str = this.bank_account
				uni.setClipboardData({
				  data: str,//info.bank_account,
				  success() {
					  uni.showToast({
					  	title: that.$t('Successfully.copied')
					  })
				  },
				  fail(e) {
					  console.log(e,'ssssss')
				  }
				})
			},
			numclick(res) {
				this.curId = res.id,
				this.nums = res.num
			},
			bindPickerChange: function(e) {
				console.log('picker发送选择改变，携带值为', e.detail.value)
				this.index = e.detail.value
			},
			dorecharge(){
				
				if(this.nums == ''){
					uni.showToast({
						title: this.$t('Please.enter.the.amount'),
						icon: 'none'
					})
				}else if(this.imgUrl == '') {
					uni.showToast({
						title: this.$t('Upload.payment.voucher'),
						icon: 'none'
					})
				}else{
					this.anniu = true
					const getData = {
						paytype: 'bank',
						// price: this.nums.replace(/,/g, ''),
						price: this.nums,
						image: this.imgUrl,
					}
					recharge(getData).then(res => {
						if(res.code == 0){
							uni.showToast({
								title: res.msg,
								icon: 'none'
							})
							this.anniu = false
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
			},
			clickbkc(){
				let that = this
				uni.chooseImage({
					success: (chooseImageRes) => {
						const tempFilePaths = chooseImageRes.tempFilePaths;
						uni.uploadFile({
							url: apiConfig + '/api/common/upload', 
							filePath: tempFilePaths[0],
							header: {
								token: uni.getStorageSync('token')
							},
							name: 'file',
							formData: {
								'user': 'test'
							},
							success: (uploadFileRes) => {
								
								let res = JSON.parse(uploadFileRes.data)
								console.log(res,'sssssss')
								if(res.code == 1){
									that.imgUrl = res.data.url
									
								}else {
									uni.showToast({
										title: res.msg,
										icon: 'none'
									})
								}
							}
						});
					}
				});
			}
		}
	}
</script>

<style lang="scss" scoped>
@font-face {
	font-family: 'MyFont';
	src: url('@/static/mt-fotx.ttf') format('truetype');
}
.rechargeBank{
	//font-family: 'MyFont', sans-serif;
	background: #151515;
	height: 125vh;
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
	.tits{
		color: #999;
		margin-top: 60rpx;
	}
	.numx{
		width: 100%;
		flex-wrap: wrap;
		display: flex;
		justify-content: flex-start;
		padding: 30rpx 0rpx;
		box-sizing: border-box;
		.num_list{
			background: #202020;
			width: 30%;
			line-height: 200rpx;
			text-align: center;
			font-size: 40rpx;
			margin: 12rpx;
			border-radius: 32rpx;
		}
		.cur{
			background: #ff3e2e;
		}
	}
	.way{
		margin: 30rpx 0rpx;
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
	.btni{
		margin-top: 60rpx;
		width:100%;
		height: 88rpx;
		line-height: 88rpx;
		background-image: url('@/static/img/loginBtn.96bdc5ce.png');
		background-size: 100% 100%;
		text-align: center;
		color: #fff;
		background-color: #00000000;
	}
	.bank{
		.titx{
			margin-bottom: 30rpx;
		}
		.bank_name{
			background: #202020;
			height: 92rpx;
			padding: 0 30rpx;
			border-radius: 12rpx;
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding
			.titx{}
			image{
				width: 44rpx;
				height: 44rpx;
			}
		}
		.account_name{
			background: #202020;
			height: 92rpx;
			padding: 0 30rpx;
			border-radius: 12rpx;
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding
			.titx{}
			image{
				width: 44rpx;
				height: 44rpx;
			}
		}
		.bank_account{
			background: #202020;
			height: 92rpx;
			padding: 0 30rpx;
			border-radius: 12rpx;
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding
			.titx{}
			image{
				width: 44rpx;
				height: 44rpx;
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
}
</style>
