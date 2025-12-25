<script>
	export default {
		onLaunch: function() {
			console.log('App Launch')
		},
		onShow: function() {
			if (uni.getStorageSync('lang')) {
				this.$i18n.locale = uni.getStorageSync('lang')
			} else {
				this.$i18n.locale = 'vn'
				uni.setStorageSync('lang', this.$i18n.locale)
			}
			var aoe = uni.getStorageSync('token')
			var pages = []
			if (aoe == '') {
				setTimeout(() => {
					pages = getCurrentPages();
					const currentPage = pages[pages.length - 1].route;
					console.log('currentPage',currentPage);
					if (currentPage != 'pages/login/register') {
						uni.navigateTo({
							url: '/pages/login/login'
						})
					}
				}, 500)

			}
		},
		onHide: function() {
			console.log('App Hide')
		},
	}
</script>

<style>
	.container {
		padding: 15px;
	}

	button {
		margin-bottom: 15px;
	}
</style>