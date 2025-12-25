<template>
	<view class="m_login">
		<view class="title">{{$t('Login.please')}}</view>
		<uni-forms>
			<uni-forms-item>
				<uni-label style="height: 64px; width: 40px; color: red;font-size: 14px;line-height: 64px;" slot="label">
					<picker @change="quhaorange" :range="quhao">
						<view class="uni-input">+{{quhaos}}</view>
					</picker>
				</uni-label>
				<input v-model="customFormData.username" :placeholder="$t('Mobile.phone.number')" autocomplete="off"/>
			</uni-forms-item>
			<uni-forms-item>
				<input v-model="customFormData.password" :placeholder="$t('password')" autocomplete="off" type="password"/>
			</uni-forms-item>
		</uni-forms>
		<view class="botton" @click="login">{{$t('Log.in')}}</view>
		<view class="register" @click="register">{{$t('Register.account')}}</view>
		<view class="register" style="color: #faed00;" @click="tokefu">{{$t('Customer.Service')}}</view>
	</view>
</template>

<script>
	import { userlogin , customerService } from '@/api/home.js'
	export default {
		data() {
			return {
				customFormData: {
					username: '',
					password: ''
				},
				kefuurl:'',
				quhao:[
					84,1,886,81,82,61,95,33,852,91,62,972,81,855,856,853
				],
				quhaos:84,
			}
		},
		onLoad() {
			// var defaultLanguage = navigator.language;
			this.getCustomerService()
		},
		methods: {
			quhaorange(e){
				this.quhaos = this.quhao[e.detail.value];
			},
			login() {
				let getData = {
					mobile: this.quhaos + this.customFormData.username,
					password: this.customFormData.password
				}
				userlogin(getData).then(res => {
					if(res.code == 1){
						uni.showToast({
							title: res.msg,
							icon: 'none'
						})
						uni.setStorageSync("token", res.data.userinfo.token);
						setTimeout(()=>{
							window.location.href='/'
							// uni.navigateTo({
							// 	url: '/pages/index/index'
							// })
						},1200)
						
					}else{
						uni.showToast({
							title: res.msg,
							icon: 'none'
						})
					}
				})
			},
			tokefu(){
				window.location.href = this.kefuurl
			},
			getCustomerService() {
				
				customerService().then(res => {
					if (res.code == 1) {
						this.kefuurl = res.data
					}
				}).catch(err => {})
			},
			register() {
				uni.navigateTo({
					url: '/pages/login/register'
				})
			}
		}
	}
</script>

<style lang="scss" scoped>
	@font-face {
	  font-family: 'MyFont';
	  src: url('@/static/mt-fotx.ttf') format('truetype');
	}
	.m_login{
		// background-image: url('/static/img/loginBG.01973b5d.png');
		background-image: url('@/static/img/bloginBG.jpg');
		background-size: cover;
		background-position: center 0;
		height: 100vh;
		width: 100%;
		font-size: 30px;
		color: #fff;
		//font-family: 'MyFont', sans-serif;
		padding: 210rpx 30rpx 0;
		box-sizing: border-box;
		.title{
			font-size: 48rpx;
			color: #fff;
			font-weight: 700;
			margin-bottom: 48rpx;
		}
		input{
			background: #fff;
			height: 110rpx;
			line-height: 110rpx;
			border-radius: 12rpx;
			margin: 3px 0;
			padding: 0 18rpx;
			color: #333;
		}
		.botton{
			width: 100%;
			height: 90rpx;
			background-image: url('@/static/img/loginBtn.96bdc5ce.png');
			background-size: cover;
			background-position: center;
			font-size: 32rpx;
			line-height: 90rpx;
			text-align: center;
		}
		.register{
			margin: 54rpx 0;
			text-align: center;
			font-size: 28rpx;
			color: #e6242a;
			font-weight: 500;
		}
	}
</style>
