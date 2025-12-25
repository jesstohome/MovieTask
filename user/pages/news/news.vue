<template>
	<view class="serve">
		<view class="servebox">
			<view class="servelist" v-for="(item,index) in servelist" :key="index" @click="details(item.title, item.cont)">
				<view class="title">{{item.title}}</view>
				<image src="/static/user/rightxs.png"></image>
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
					title: this.$t('Term.of.service')
				},
				servelist: [
					{title: '测试数据中文', cont: 'sa5sa5f1sa31f5safaf1sa31f5safa/pages/yuebao/yuebao'},
					{title: '代理合作测试', cont: 'sa5f1sa5f1sa31f5safasa31f5safa/pages/recharge/Rechargerecord'},
					{title: '测试公司简介测试', cont: 'sa5f1ssa5f1sa31f5safaa31f5safa/pages/withdraw/Withdrawrecord'},
				],
			}
		},
		methods: {
			details(title, cont){
				uni.navigateTo({
					url: "/pages/news/newsdetails?title="+ title + '&cont=' + cont
					// url: "/pages/my/newsdetails?id="+id + '&title=' + title + '&content=' +content
				})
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
		.servelist{
			border-radius: 18rpx;
			background-color: #202020;
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding: 32rpx;
			margin-bottom: 26rpx;
			box-sizing: border-box;
			.title{}
			image{
				width: 46rpx;
				height: 46rpx;
			}
		}
	}
}
</style>
