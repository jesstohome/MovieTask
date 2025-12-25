<template>
	<view class="rechargeUsdt">
		<view class="title">{{$t('Recharge.amount')}}</view>
		<view class="iptx">
			<input v-model="nums">
			<view>$</view>
		</view>
		<!-- <view class="desc">{{$t('Conversion.rate')}} 10.56</view> -->
		<view class="tits">{{$t('Quick.selection')}}</view>
		<view class="numx">
			<view class="num_list" v-for="(item,index) in numList" :key="index" :class="{'cur':curId == item.id}" @click="numclick(item)">₫{{item.num}}</view>
		</view>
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
		<view class="addressx">
			<view class="titx">{{$t('address')}}</view>
			<view class="address">
				<view>{{trc}}</view>
				<image src="../../static/img/copys.png" @click="copy({trc})"></image>
			</view>
		</view>
		<view class="Upload">
			<view class="tits">{{$t('Payment.screenshot')}}</view>
			<!-- <image src="../../static/img/doload.27ed2b20.png"></image> -->
			<view class="bck" @click="clickbkc">
				<image v-if="imgUrl" :src="imgUrl"></image>
				<image v-else src="@/static/img/doload.27ed2b20.png"></image>
			</view>
		</view>
		<view class="btni" @click="dorecharge()">{{$t('Recharge')}}</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	import { recharge,getaddress } from '@/api/home.js'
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
				trc: ''
			}
		},
		onShow() {
			this.address()
		},
		methods: {
			address() {
				getaddress().then(res => {
					if(res.code == 0){
						uni.showToast({
							title: res.msg,
							icon: 'none'
						})
					}else if(res.code == 1){
						this.trc = res.data
						// console.log(res.data,'ppppppp')
					}
				})
			},
			copy(info) {
				let that = this
				// console.log(info.trc)
				uni.setClipboardData({
				  data: info.trc,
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
			dorecharge()
			{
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
					const getData = {
						price: this.nums,
						image: this.imgUrl,
					}
					recharge(getData).then(res => {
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
	src: url('/static/mt-fotx.ttf') format('truetype');
}
.rechargeUsdt{
	//font-family: 'MyFont', sans-serif;
	background: #151515;
	height: 100%;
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
	.tits{
		color: #999;
		margin-top: 60rpx;
	}
	.numx{
		width: 100%;
		flex-wrap: wrap;
		display: flex;
		justify-content: space-between;
		padding: 30rpx 0rpx;
		box-sizing: border-box;
		.num_list{
			background: #202020;
			width: 23%;
			line-height: 160rpx;
			text-align: center;
			font-size: 30rpx;
			border-radius: 32rpx;
			margin-bottom: 20rpx;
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
	.addressx{
		.titx{
			margin-bottom: 30rpx;
		}
		.address{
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
