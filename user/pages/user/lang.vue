<template>
	<view class="serve">
		<view class="servebox">
			<view class="servelist" v-for="(item,index) in langList" @click="langclick(item.lang)">
				<view class="title">{{item.name}}</view>
				<image src="/static/img/selectx.png" v-if="select === item.lang"></image>
			</view>
		</view>
		<navmar :navmar="navmar"></navmar>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				navmar: {
					title: this.$t('switch.language')
				},
				langList: [
					{name: 'English', lang: 'en', id: '0'},
					{name: 'Việt Nam', lang: 'vn', id: '5'},
					{name: '中文', lang: 'zh', id: '1'},
					// {name: 'हिंदी', lang: 'ar', id: '2'},
					{name: 'Русский язык', lang: 'ru', id: '3'},
					{name: '日语', lang: 'ja', id: '4'},
				],
				select: ''
			}
		},
		onShow() {
			this.select = uni.getStorageSync('lang')
			//进入页面从缓存获取lang值，点击选择时也将lang值更换↓
			// uni.showLoading({
			// 	title: '加载中'
			// });
			// setTimeout(function () {
			// 	uni.hideLoading();
			// }, 1000);
		},
		methods: {
			langclick(rel) {
				// localStorage.setItem('select', res);
				// uni.setLocale(res, rel);
				this.$i18n.locale = rel; // 将res设置为代表语言
				uni.setStorageSync('lang', rel); // 将健lang的值res存储到本地缓存中
				location.reload(); // 刷新显示新的语言
				setTimeout(()=>{
					this.select = res
				},100)
			}
		}
	}
</script>

<style lang="scss" scoped>
@font-face {
	font-family: 'MyFont';
	src: url('/static/mt-fotx.ttf') format('truetype');
}
.serve{
	background: #151515;
	height: 100vh;
	padding: 140rpx 28rpx 160rpx;
	box-sizing: border-box;
	color: #fff;
	font-size:28rpx;
	//font-family: 'MyFont', sans-serif;
	.servebox{
		border-radius: 18rpx;
		background-color: #202020;
		padding: 10rpx 0;
		box-sizing: border-box;
		.servelist{
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding: 30rpx 32rpx;
			margin-bottom: 26rpx;
			box-sizing: border-box;
			.title{
				height: 36rpx;
			}
			image{
				width: 36rpx;
				height: 36rpx;
			}
		}
	}
}
</style>
