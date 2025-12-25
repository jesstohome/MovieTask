<template>
	<view class="password">
		<uni-forms>
			<view class="nametit">{{$t('Old.password')}}</view>
			<uni-forms-item>
				<input v-model="customFormData.passwprd" :placeholder="this.$t('Please.enter')" autocomplete="off"/>
			</uni-forms-item>
			<view class="nametit">{{$t('New.password')}}</view>
			<uni-forms-item>
				<input v-model="customFormData.passwprd1" :placeholder="this.$t('Please.enter')" autocomplete="off"/>
			</uni-forms-item>
			<view class="nametit">{{$t('Confirm.Password')}}</view>
			<uni-forms-item>
				<input v-model="customFormData.passwprd2" :placeholder="this.$t('Please.enter')" autocomplete="off"/>
			</uni-forms-item>
		</uni-forms>
		<view class="btnb" @click="clickbtn">{{$t('preserve')}}</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	import { setpwd } from '@/api/home.js'
	export default {
		data() {
			return {
				navmar: {
					title: this.$t('Change.login.password')
				},
				array: ['TRC-20', 'ERC-20'],
				index: 0,
				customFormData: {
					passwprd: '',
					passwprd1: '',
					passwprd2: ''
				}
			}
		},
		methods: {
			clickbtn() {
				if(this.customFormData.passwprd == '' || this.customFormData.passwprd1 == '' || this.customFormData.passwprd2 == ''){
					uni.showToast({
						title: this.$t('Please.enter.valid.information'),
						icon: 'none'
					})
				}else if(this.customFormData.passwprd.length<6 || this.customFormData.passwprd1.length<6 ||this.customFormData.passwprd2.length<6) {
					uni.showToast({
						title: this.$t('Password.must.be.no.less.than.6.characters'),
						icon: 'none'
					})
				}else if(this.customFormData.passwprd1 != this.customFormData.passwprd2) {
					uni.showToast({
						title: this.$t('Entered.passwords.differ!'),
						icon: 'none'
					})
				}else{
					const getData = {
						token: uni.getStorageSync('token'),
						old_password: this.customFormData.passwprd,
						password: this.customFormData.passwprd1,
						repassword: this.customFormData.passwprd1
					}
					setpwd(getData).then(res => {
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
								uni.navigateTo({
									url:'/pages/user/user'
								})
							},1000)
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
.password{
	background: #151515;
	height: 100vh;
	padding: 140rpx 28rpx 160rpx;
	box-sizing: border-box;
	color: #fff;
	font-size:28rpx;
	//font-family: 'MyFont', sans-serif;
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
	.btnb{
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
