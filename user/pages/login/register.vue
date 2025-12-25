<template>
	<view class="m_login">
		<view class="title">{{$t('Register.account')}}</view>
		<uni-forms>
			<!-- <uni-forms-item>
				<input v-model="customFormData.username" :placeholder="this.$t('user.name')" autocomplete="off"/>
			</uni-forms-item> -->
			<uni-forms-item>
				<uni-label style="height: 64px; width: 40px; color: red;font-size: 14px;line-height: 64px;" slot="label">
					<picker @change="quhaorange" :range="quhao">
						<view class="uni-input">+{{quhaos}}</view>
					</picker>
				</uni-label>
				
				<input v-model="customFormData.phone" type="number" :placeholder="this.$t('Mobile.phone.number')" autocomplete="off"/>
			</uni-forms-item>
			<uni-forms-item>
				<input style="margin-right: 5px;margin-bottom: 14px;" v-model="customFormData.code" type="number" :placeholder="this.$t('Mã xác nhận')" autocomplete="off"/>
				<span style="padding: 8px 15px;
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;" class="sms-button" @click="sendSms" :disabled="smsDisabled">{{$t('Gửi')}}</span>
			</uni-forms-item>
			<uni-forms-item>
				<input v-model="customFormData.password" :placeholder="this.$t('password')" autocomplete="off" type="password"/>
			</uni-forms-item>
			<uni-forms-item>
				<input v-model="customFormData.password1" :placeholder="this.$t('Confirm.Password')" autocomplete="off" type="password"/>
			</uni-forms-item>
			<uni-forms-item>
				<input v-model="customFormData.tranpassword" :placeholder="this.$t('Fund.password')" autocomplete="off" type="password"/>
			</uni-forms-item>
			<uni-forms-item>
				<input v-model="customFormData.idcode" :placeholder="this.$t('Invitation.Code')" autocomplete="off"/>
			</uni-forms-item>
		</uni-forms>
		<view class="botton" @click="Register">{{$t('Register')}}</view>
		<view class="register" @click="login">{{$t('Log.in.immediately')}}</view>
	</view>
</template>

<script>
	import { doregister, doSendSms } from '@/api/home.js'
	export default {
		data() {
			return {
				quhao:[
					84,1,886,81,82,61,95,33,852,91,62,972,81,855,856,853
				],
				quhaos:84,
				customFormData: {
					// username: '',
					phone:'',
					password: '',
					password1: '',
					tranpassword: '',
					idcode: ''
				},
				paraString: '',
				disabled: true,
				smsDisabled: false
			}
		},
		onLoad() {
			this.paraString = window.location.href
			this.customFormData.idcode = this.getQueryVariable('invite_code')
		},
		methods: {
			quhaorange(e){
				this.quhaos = this.quhao[e.detail.value];
			},
			getQueryVariable(variable) {
				var query = this.paraString
				var rooms = query.split('?')
				for (var i = 0; i < rooms.length; i++) {
					var pair = rooms[i].split('=')
					if (pair[0] == variable) {
						return pair[1].split('&')[0]
					}
				}
				//或者拼接&后面的值
				var vars = query.split('&')
				for (var i = 0; i < vars.length; i++) {
					var pair = vars[i].split('=')
					if (pair[0] == variable) {
						return pair[1]
					}
				}
			},
			login() {
				uni.navigateTo({
					url: '/pages/login/login'
				})
			},
			sendSms() {
				if (this.smsDisabled) return;
				this.smsDisabled = true;
				if(this.customFormData.phone.length< 9){
					this.smsDisabled = false;
					uni.showToast({
						title: this.$t('The.phone.number.should.not.be.less.than.9.characters'),
						icon: 'none'
					})
					return;
				}
				
				const getData = {
					mobile: this.quhaos + this.customFormData.phone,
				}
				doSendSms(getData).then(res => {
					this.smsDisabled = false;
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
					}
				})
				
			},
			Register() {
				//this.customFormData.username === '' || 
				// else if(this.customFormData.username.length< 5 ){
				// 	uni.showToast({
				// 		title: this.$t('User.name.must.not.be.less.than.5.characters'),
				// 		icon: 'none'
				// 	})
				// }
				if(this.customFormData.password === '' || this.customFormData.password1 === '' || this.customFormData.tranpassword === '' || this.customFormData.idcode === ''){
					uni.showToast({
						title: this.$t('Please.enter.valid.information'),
						icon: 'none'
					})
				}else if(this.customFormData.phone.length< 9 ){
					uni.showToast({
						title: this.$t('The.phone.number.should.not.be.less.than.9.characters'),
						icon: 'none'
					})
				}else if(this.customFormData.password.length<6 || this.customFormData.password1.length<6 || this.customFormData.tranpassword.length<6){
					uni.showToast({
						title: this.$t('Password.must.be.no.less.than.6.characters'),
						icon: 'none'
					})
				}else if(this.customFormData.password != this.customFormData.password1){
					uni.showToast({
						title: this.$t('Entered.passwords.differ!'),
						icon: 'none'
					})
				}else if(!this.customFormData.code){
					uni.showToast({
						title: this.$t('code error!'),
						icon: 'none'
					})
				}else{
					const getData = {
						mobile: this.quhaos + this.customFormData.phone,
						// username: this.customFormData.username,
						password: this.customFormData.password,
						repassword: this.customFormData.password,
						pay_password: this.customFormData.tranpassword,
						recomno: this.customFormData.idcode,
						code: this.customFormData.code
					}
					doregister(getData).then(res => {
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
							setTimeout(function() {
								uni.navigateTo({
									url: '/pages/login/login'
								})
							}, 2000);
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
	.m_login{
		background-image: url('/static/img/bloginBG.jpg');
		background-size: cover;
		background-position: center 0;
		height: 100%;
		width: 100%;
		font-size: 30px;
		color: #fff;
		//font-family: 'MyFont', sans-serif;
		padding: 210rpx 30rpx 20rpx;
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
			background-image: url('/static/img/loginBtn.96bdc5ce.png');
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
		.label-new .uni-forms-item__label {
			width: 64px;
		}
		
	}
</style>
