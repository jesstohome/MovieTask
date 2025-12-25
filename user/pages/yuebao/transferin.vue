<template>
	<view class="transferin">
		<view class="way">
			<view class="titx">{{$t('Transfer.method')}}</view>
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
		</view>
		<view class="title">{{$t('Transferred.amount')}}</view>
		<view class="iptx">
			<input v-model="nums">
			<view class="numx">$</view>
		</view>
		<view class="descx">{{$t('Yield')}} 1.00% | {{$t('Expected.revenue')}} $0.00 |{{$t('Validity.period')}} 1 {{$t('day')}}</view>
		<view class="btnz">{{$t('Transfer.in')}}</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				navmar: {
					title: this.$t('Transfer.in')
				},
				array: [this.$t('Due.in.1.day'), this.$t('Due.in.7.days'), this.$t('Due.within.30.days')],
				index: 0,
				nums: ''
			}
		},
		methods: {
			bindPickerChange: function(e) {
				console.log('picker发送选择改变，携带值为', e.detail.value)
				this.index = e.detail.value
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
	.title{
		margin: 70rpx 0 28rpx 16rpx;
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
		.numx{
			font-family: auto;
			color: #666;
			font-size: 38rpx;
		}
	}
	.descx{
		margin-top: 12rpx;
		font-size: 24rpx;
		color: #999;
	}
	.btnz{
		margin-top: 30rpx;
		width:100%;
		height: 88rpx;
		line-height: 88rpx;
		background-image: url('/static/img/loginBtn.96bdc5ce.png');
		background-size: 100% 100%;
		text-align: center;
	}
}
</style>
