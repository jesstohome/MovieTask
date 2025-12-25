<template>
	<view class="transferin">
		<!-- <view class="way">
			<view class="titx">{{$t('Bank.Name')}}</view>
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
		<uni-forms>
			<view class="nametit">{{$t('Bank.Name')}}</view>
			<uni-forms-item>
				<input v-model="customFormData.bank" :placeholder="this.$t('Please.enter')" autocomplete="off"/>
			</uni-forms-item>
			<view class="nametit">{{$t('title.of.account')}}</view>
			<uni-forms-item>
				<input v-model="customFormData.name" :placeholder="this.$t('Please.enter')" autocomplete="off"/>
			</uni-forms-item>
			<view class="nametit">{{$t('IFSC.code')}}</view>
			<uni-forms-item>
				<input v-model="customFormData.account" :placeholder="this.$t('Please.enter')" autocomplete="off"/>
			</uni-forms-item>
			<view class="nametit">{{$t('Mobile.phone.number')}}</view>
			<uni-forms-item>
				<input v-model="customFormData.mobile" :placeholder="this.$t('Please.enter')" autocomplete="off"/>
			</uni-forms-item>
			<view class="nametit">{{$t('Account.password')}}</view>
			<uni-forms-item>
				<input v-model="customFormData.password" :placeholder="this.$t('Please.enter')" autocomplete="off"/>
			</uni-forms-item>
		</uni-forms>
		<view class="btnq" @click="doaddbank()">{{$t('confirm')}}</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	import { addbank,addbankcard } from '@/api/home.js'
	export default {
		data() {
			return {
				navmar: {
					title: this.$t('Add.Bank.Card')
				},
				array: ['STP', 'CLS', 'GBM', 'HSBC', 'ICBC'],
				index: 0,
				customFormData: {
					bank:'',
					name: '',
					password: '',
					account: '',
					mobile: '',
				}
			}
		},
		methods: {
			doaddbank(){	
				const getData = {
					kind: 'bank',
					bank: this.nums,
					name: this.imgUrl,
				}
				addbankcard(this.customFormData).then(res => {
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
			},
		}
	}
</script>

<style lang="scss" scoped>
@font-face {
	font-family: 'MyFont';
	src: url('/static/mt-fotx.ttf') format('truetype');
}
.transferin{
	background: #151515;
	height: 100vh;
	padding: 100rpx 28rpx 160rpx;
	box-sizing: border-box;
	color: #fff;
	font-size:28rpx;
	//font-family: 'MyFont', sans-serif;
	.way{
		margin: 30rpx 0rpx 38rpx;
		box-sizing: border-box;
		.titx{
			margin-bottom: 18rpx;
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
	.uni-forms-item.is-direction-left{
		background: #202020;
		line-height: 92rpx;
		border-radius: 6px;
		padding: 0 16px;
		display: flex;
		justify-content: space-between;
	}
	.nametit{
		margin-bottom: 18rpx;
	}
	.btnq{
		margin-top: 50rpx;
		width:100%;
		height: 88rpx;
		line-height: 88rpx;
		background-image: url('/static/img/loginBtn.96bdc5ce.png');
		background-size: 100% 100%;
		text-align: center;
	}
}
</style>
<style>
/deep/uni-input{
	line-height: 92rpx !important;
	height: 92rpx !important;
}
</style>
