<template>
	<view class="navmar">
		<view class="backIcon" @click="leftClick">
			<uni-icons type="back" size="25"></uni-icons>
		</view>
		<view class="navTitle">
			<text>{{navmar.title}}</text>
		</view>
	</view>
</template>

<script>
	export default {
		props: {
			navmar: {}
		},
		data() {
			return {

			}
		},
		methods: {
			// leftClick() {
			// 	uni.navigateBack({
			// 		delta: 1
			// 	})
			// }
			leftClick() {
				let canNavBack = getCurrentPages()
				if (canNavBack && canNavBack.length > 1) {
					uni.navigateBack(1)
				} else {
					history.back();
				}
			},
		}
	}
</script>

<style lang="scss" scoped>
	.navmar {
		height: 100rpx;
		position: fixed;
		top: 0;
		left: 0;
		right: 0;
		padding: 0 36rpx;
		box-sizing: border-box;
		width: 100%;
		display: flex;
		align-items: center;
		justify-content: space-between;

		.backIcon {
			display: flex;
			align-items: center;
		}

		.navTitle {
			position: absolute;
			left: 0;
			right: 0;
			font-size: 32rpx;
			width: 100%;
			text-align: center;
		}
	}
</style>
<style>
	/deep/.uni-icons {
		color: #fff !important;
		z-index: 99;
	}
</style>