<template>
	<view class="content">
		<swiper class="swiper" style="height: 360rpx;" circular :indicator-dots="indicatorDots" :autoplay="autoplay" :interval="interval"
			:duration="duration" v-if="Info.banner">
			<swiper-item v-for="item in Info.banner">
				<image style="width: 100%;height: 100%;" :src="item.image"></image>
			</swiper-item>
		</swiper>
		<view class="header">
			<!-- <view class="title">{{$t('Home.page')}}</view> -->
			<!-- <view class="h_box">
				<view class="box_t">
					<view class="lefts">
						<image src="../../static/img/levelimg.png"></image>
						<view class="lefts_right">
							<view>{{$t('Level')}}VIP</view>
							<view v-if="Info.level_info">VIP{{Info.level_info.level}}</view>
						</view>
					</view>
					<image class="rights" src="../../static/img/teamx.png"></image>
				</view>
				<view class="box_b">
					<view class="box_bs">
						<view class="infos">{{Info.level_info.earn_rate}}%</view>
						<view class="descs">{{$t('Commission')}}</view>
					</view>
					<view class="box_bs">
						<view class="infos" v-if="Info.level_info">{{Info.level_info.order_num}}</view>
						<view class="descs">{{$t('Order')}}</view>
					</view>
				</view>
			</view> -->
			<view class="newlist">
				<view class="newbox"></view>
				<view class="newlists">
					<image src="../../static/img/notice.png"></image>
					<view class="" style="overflow: hidden;width: 100%;white-space: nowrap;box-sizing: border-box;">
						<view class="scroll-text">
							{{Info.gundong}}
						</view>
					</view>
					
				</view>
			</view>
			<view class="icons">
				<view class="icon" v-for="(item,index) in iconlist" :key="index" @click="jump(item.Url,item.type)">
					<image :src="item.imgUrl"></image>
					<view class="desc">{{item.desc}}</view>
				</view>
			</view>
		</view>
		<!--<view class="cont">
			<view class="cont_left" @click="news(1)">
				<view class="title">{{$t('Company.Introduction')}}</view>
				<view class="desc">{{$t('Business.Details')}}</view>
				<view class="btna">{{$t('Go.immediately')}}</view>
			</view>
			<view class="cont_right">
				<view class="con_t" @click="news(5)">
					<view class="title">{{$t('Agency.cooperation')}}</view>
					<view class="desc">{{$t('Quick.response')}}</view>
				</view>
				<view class="con_b" @click="news(4)">
					<view class="title">{{$t('Commission.Rules')}}</view>
					<view class="desc">{{$t('Detailed.Rules')}}</view>
				</view>
			</view>
		</view>-->
		<view class="ranking">
			<view class="ran_top" @click="leaderboard">
				<view class="title">{{$t('Leaderboard')}}</view>
				<uni-icons type="forward" size="18" color="#cfcfcf"></uni-icons>
			</view>
		</view>
		<view class="order">
			<view class="orderlist" v-for="(item,index) in dzlist" :key="index">
				<view class="leftnum">
					<image :src="item.imgUrl"></image>
				</view>
				<view class="rightnum">
					<image class="numimg" :src="item.bckimg"></image>
					<view class="numtop">
						<view>
							<view class="leve" @click="like" v-if="item.is_help">♥</view>
							<view class="leve1" @click="like" v-else>♡</view>
						</view>
						<view class="bots" v-if="Info.user_sort">
							<view>{{Info.user_sort[index].username}}</view>
							<view class="price">{{Info.user_sort[index].money}}₫</view>
						</view>
					</view>
				</view>
			</view>
		</view>
		<!-- <view class="orderx">
			<view>
				<view class="leftnum" v-for="(item,index) in dzlist" :key="index">
					<image :src="item.imgUrl"></image>
				</view>
			</view>
			<view>
				<view class="orderlist" v-for="(item,index) in Info.ranking" :key="index">
					<view class="rightnum">
						<image class="numimg" :src="item.goods_pic"></image>
						<view class="numtop">
							<view>
								<view class="leve" @click="like(item.id)" v-if="item.is_help">♥</view>
								<view class="leve1" @click="like(item.id)" v-else>♡</view>
							</view>
							<view class="bots">
								<view>{{item.goods_info}}</view>
								<view class="price">₫{{item.goods_price}}</view>
							</view>
						</view>
					</view>
				</view>
			</view>
		</view> -->
		<view class="vip">
			<view class="titile">{{$t('Popular.Movies')}}</view>
			<view class="voidx" v-for="(item,index) in Info.hot_product" :key="index">
				<image :src="item.image"></image>
				<view class="vip_right" v-if="Info.hot_product">
					<view class="tit">{{Info.hot_product[index].title}}</view>
					<view class="num">{{Info.hot_product[index].description}}</view>
				</view>
			</view>
		</view>
		<view class="vipx" v-if="Info.level_info">
			<view class="titile">{{$t('Level')}}VIP</view>
			<view class="bakx" :style="[{'backgroundImage': 'url('+Info.level_info.image+')'}]" @click="viplevel">
				<view>{{$t('Commission')}}：{{ Info.level_info.earn_rate }}% |
					{{ Info.level_info.order_num }} {{$t('Order')}}</view>
			</view>
		</view>
		<tabmar :page="1"></tabmar>
	</view>
</template>

<script>
	import {
		teamindex
	} from '@/api/home.js'
	import {
		indexhome
	} from '@/api/home.js'
	import {
		indexhelp
	} from '@/api/home.js'
	import { customerService } from '@/api/home.js'
	export default {
		data() {
			return {
				indicatorDots: true,
				autoplay: true,
				interval: 2000,
				duration: 500,
				userInfo: [],
				iconlist: [{
						imgUrl: '../../static/img/png1.png',
						desc: this.$t('Recharge'),
						Url: '/pages/recharge/index',
						type: 1
					},
					{
						imgUrl: '../../static/img/png2.png',
						desc: this.$t('Withdrawal'),
						Url: '/pages/withdraw/withdraw',
						type: 1
					},
					{
						imgUrl: '../../static/img/png3.png',
						desc: this.$t('Customer.Service'),
						Url: '/pages/service/service',
						type: 2
					},
					{
						imgUrl: '../../static/img/png4.png',
						desc: this.$t('Invitation'),
						Url: '/pages/invite/invite',
						type: 1
					},
					// {imgUrl: '../../static/img/img5.png', desc: this.$t('Rewards'), Url: '/pages/invite/award'}
				],
				likes: '',
				dzlist: [{
						imgUrl: '/static/img/numone.png',
						info: '钢铁侠',
						price: '50.00',
						bckimg: '../../static/img/bcka.gif'
					},
					{
						imgUrl: '/static/img/numtwo.png',
						info: '翻斗花园',
						price: '50.00',
						bckimg: '../../static/img/bckb.gif'
					},
					{
						imgUrl: '/static/img/numthree.png',
						info: '米奇妙妙屋',
						price: '50.00',
						bckimg: '../../static/img/bckc.gif'
					}
				],
				voidlist: [{
						imgUrl: '../../static/img/studios.jpg',
						title: '复仇者联盟',
						price: '400.00'
					},
					{
						imgUrl: '../../static/img/studios.jpg',
						title: '复仇者联盟',
						price: '400.00'
					},
					{
						imgUrl: '../../static/img/studios.jpg',
						title: '复仇者联盟',
						price: '400.00'
					}
				],
				ranking: [],
				Info: {}
			}
		},
		onLoad() {

		},
		onShow() {
			// this.getteamindex();
			this.getindexhome();
			this.getCustomerService();
		},
		methods: {
			getindexhome() {
				const getDatax = {
					token: uni.getStorage('token')
				}
				indexhome(getDatax).then(res => {
					this.Info = res.data
				})
			},
			viplevel() {
				uni.navigateTo({
					url: '/pages/index/vipleve'
				})
			},
			getteamindex() {
				let getData = {
					token: uni.getStorageSync('token')
				}
				console.log('ssssss')
				teamindex(getData).then(res => {

					this.userInfo = res.data.data

				})
			},
			getCustomerService() {
				let getData = {
					token:uni.getStorageSync('token')
				}
				customerService(getData).then(res=> {
					if (res.code == 1) {
						this.iconlist[2].Url  = res.data
					}
				}).catch(err=>{
				})
			},
			like(id) {
				// const getData = {
				// 	token: uni.getStorageSync('token'),
				// 	id: id
				// }
				// indexhelp(getData).then(res => {
				// 	this.getindexhome();
				// })
			},
			jump(res,type) {
					
				if(type == 1){
					uni.navigateTo({
						url: res
					})
				}else{
					window.open(res)
				}
				
			},
			leaderboard() {
				uni.navigateTo({
					url: '/pages/leaderboard/leaderboard'
				})
			},
			news(e) {
				uni.navigateTo({
					url: '/pages/news/newsdetails?type='+e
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
	.scroll-text {
	    display: inline-block;
		padding-left: 100%;
		animation: scroll-left 80s linear infinite;
	  }
	 
	  @keyframes scroll-left {
	    from {
	          transform: translateX(0);
	        }
	        to {
	          transform: translateX(-100%);
	        }
	  }
	.content {
		letter-spacing: 2rpx;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		font-size: 28rpx;
		//font-family: 'MyFont', sans-serif;
		background: #000000;
		color: #fff;
		padding-bottom: 200rpx;

		.header {
			width: 100%;
			//background-image: url('/static/img/bitmap.jpg');
			background-size: 100%;
			background-repeat: no-repeat;
			// background-position: center 0px;
			padding: 20rpx 26rpx 10rpx;
			box-sizing: border-box;

			.title {
				font-size: 32rpx;
			}

			.h_box {
				margin: 46rpx 0 28rpx;
				background-image: url('../../static/img/topbck.png');
				background-size: 100% 100%;
				background-position: center 0px;
				height: 310rpx;
				box-sizing: border-box;

				.box_t {
					display: flex;
					justify-content: space-between;
					align-items: center;
					padding: 30rpx;
					box-sizing: border-box;
					position: relative;

					.rights {
						height: 220rpx;
						width: 290rpx;
						position: absolute;
						right: 18rpx;
						top: -68rpx;
					}

					.lefts {
						display: flex;
						align-items: center;
						justify-content: space-between;

						image {
							width: 100rpx;
							height: 100rpx;
						}

						.lefts_right {
							line-height: 46rpx;
							margin-left: 20rpx;
						}
					}
				}

				.box_b {
					width: 100%;
					display: flex;
					align-items: center;
					justify-content: space-between;
					color: #a14617;
					padding: 48rpx;
					box-sizing: border-box;

					.box_bs {
						width: 50%;

						.infos {
							font-size: 60rpx;
							font-weight: 600;
							line-height: 0;
							letter-spacing: 0rpx;
						}

						.descs {
							font-size: 28rpx;
							margin-top: 46rpx;
						}
					}
				}
			}

			.newlist {
				width: 100%;
				padding: 12rpx 26rpx 46rpx;
				box-sizing: border-box;
				display: flex;
				align-items: center;
				position: relative;

				.newbox {
					width: 100%;
					height: 70rpx;
					background-image: linear-gradient(to right, rgba(0, 0, 0, 0), rgba(255, 255, 255, 1));
					border-radius: 50rpx;
					opacity: 0.3;
					position: absolute;
					top: 0;
					left: 0;
				}

				.newlists {
					width: 100%;
					display: flex;
					;
					align-items: center;
					overflow: hidden;

					image {
						width: 64rpx;
						height: 44rpx;
						margin-right: 30rpx;
					}
				}
			}

			.icons {
				background: #262626;
				width: 100%;
				display: flex;
				align-items: center;
				justify-content: space-between;
				padding: 26rpx 0rpx;
				border-radius: 32rpx;

				.icon {
					width: 20%;
					text-align: center;
					font-size: 26rpx;

					image {
						width: 70rpx;
						height: 70rpx;
						display: block;
						margin: 0 auto 16rpx;
					}

					.desc {
						width: 140rpx;
						overflow: hidden;
						text-overflow: ellipsis;
					}
				}
			}
		}

		.swiper {
			width: 100%;
			height: 34rpx;
			list-style-type: none;

			/deep/.uni-swiper-dots-vertical {
				display: none !important;
			}
		}

		.cont {
			width: 100%;
			height: 420rpx;
			padding: 26rpx;
			box-sizing: border-box;
			display: flex;
			align-items: center;
			justify-content: space-between;
			letter-spacing: 2rpx;

			.cont_left {
				padding: 32rpx 24rpx;
				box-sizing: border-box;
				width: 48%;
				height: 100%;
				background-image: url('../../static/img/cenbg1.png');
				text-align: left;
				background-size: 100% 100%;
				position: relative;

				.title {
					font-size: 32rpx;
					font-weight: 600;
				}

				.desc {
					margin: 32rpx 0rpx 26rpx;
				}

				.btna {
					width: 50%;
					text-align: center;
					padding: 16rpx;
					border-radius: 50rpx;
					background: #323c55;
				}
			}

			.cont_right {
				width: 48%;
				height: 100%;
				display: flex;
				flex-direction: column;
				justify-content: space-between;

				.con_t {
					padding: 32rpx 24rpx;
					box-sizing: border-box;
					width: 100%;
					height: 46%;
					background-image: url('../../static/img/cenbg3.png');
					background-size: 100% 100%;
					overflow: hidden;

					.title {
						font-size: 32rpx;
						font-weight: 600;
					}

					.desc {
						margin-top: 20rpx;
					}
				}

				.con_b {
					padding: 32rpx 24rpx;
					box-sizing: border-box;
					width: 100%;
					height: 46%;
					background-image: url('/static/img/cenbg2.png');
					background-size: 100% 100%;
					overflow: hidden;

					.title {
						font-size: 32rpx;
						font-weight: 600;
					}

					.desc {
						margin-top: 20rpx;
					}
				}
			}
		}

		.ranking {
			width: 100%;

			.ran_top {
				width: 100%;
				display: flex;
				justify-content: space-between;
				align-items: center;
				padding: 6rpx 26rpx;
				box-sizing: border-box;

				.title {
					font-size: 32rpx;
				}
			}
		}

		.order {
			width: 100%;
			padding: 32rpx 32rpx 0rpx;
			box-sizing: border-box;

			.orderlist {
				margin-bottom: 40rpx;
				display: flex;
				align-items: center;
				justify-content: space-between;

				.leftnum {
					margin-right: 40rpx;

					image {
						width: 60rpx;
						height: 60rpx;
					}
				}

				.rightnum {
					// width: 480rpx;
					flex: 1;
					border-radius: 32rpx;
					height: 220rpx;
					background-color: #202020;
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					padding: 10rpx 26rpx 30rpx;
					box-sizing: border-box;
					position: relative;
					overflow: hidden;

					.numimg {
						width: 100%;
						// height:100%;
						z-index: 1;
						position: absolute;
						top: -60rpx;
						right: 0;
						bottom: 0;
						left: 0;
					}

					.numimg::before {
						content: '';
						position: absolute;
						top: 0;
						left: 0;
						width: 100%;
						height: 100%;
						background-color: rgba(0, 0, 0, 0.6);
					}

					.numtop {
						// position: absolute;
						width: 100%;
						display: flex;
						flex-direction: column;
						justify-content: space-between;
						height: 100%;
						z-index: 2;

						.leve1 {
							color: #fff;
							font-size: 50rpx;
							text-align: right;
						}

						.leve {
							color: #e6242a;
							font-size: 50rpx;
							text-align: right;
						}

						.bots {
							display: flex;
							align-items: center;
							justify-content: space-between;

							.price {
								color: #fff;
								font-weight: 600;
								font-size: 32rpx;
							}
						}
					}

				}
			}
		}

		.orderx {
			width: 100%;
			padding: 32rpx 32rpx 0rpx;
			box-sizing: border-box;
			display: flex;

			.leftnum {
				height: 220rpx;
				// background-color: red;
				margin: 0 40rpx 40rpx 0;
				display: flex;
				align-items: center;

				image {
					width: 60rpx;
					height: 60rpx;
				}
			}

			.orderlist {
				margin-bottom: 40rpx;
				display: flex;
				align-items: center;
				justify-content: space-between;

				.rightnum {
					// width: 480rpx;
					flex: 1;
					border-radius: 32rpx;
					height: 220rpx;
					background-color: #202020;
					display: flex;
					flex-direction: column;
					justify-content: space-between;
					padding: 10rpx 26rpx 30rpx;
					box-sizing: border-box;
					position: relative;
					overflow: hidden;

					.numimg {
						width: 100%;
						// height:100%;
						z-index: 1;
						position: absolute;
						top: -60rpx;
						right: 0;
						bottom: 0;
						left: 0;
					}

					.numimg::before {
						content: '';
						position: absolute;
						top: 0;
						left: 0;
						width: 100%;
						height: 100%;
						background-color: rgba(0, 0, 0, 0.6);
					}

					.numtop {
						// position: absolute;
						width: 100%;
						display: flex;
						flex-direction: column;
						justify-content: space-between;
						height: 100%;
						z-index: 2;

						.leve1 {
							color: #fff;
							font-size: 50rpx;
							text-align: right;
						}

						.leve {
							color: #e6242a;
							font-size: 50rpx;
							text-align: right;
						}

						.bots {
							display: flex;
							align-items: center;
							justify-content: space-between;

							.price {
								color: #fff;
								font-weight: 600;
								font-size: 32rpx;
							}
						}
					}

				}
			}
		}

		.vip {
			width: 100%;
			padding: 0 26rpx;
			box-sizing: border-box;

			.titile {
				margin-bottom: 6rpx;
				font-size: 32rpx;
			}

			.voidx {
				display: flex;
				align-items: center;
				width: 100%;

				image {
					width: 180rpx;
					height: 260rpx;
					margin: 22rpx;
					border-radius: 30rpx;
					box-sizing: border-box;
					box-shadow: -18rpx 18rpx 0rpx rgba(37, 37, 37, 0.5);
				}

				.vip_right {
					display: flex;
					flex-direction: column;
					line-height: 80rpx;
					height: 260rpx;
					justify-content: space-around;
					.tit {
						width: 400rpx;
						line-height: 36rpx;
						color: #ffffff;
						height: 72rpx;
						overflow: hidden;
					}

					.num {
						width: 400rpx;
						height: 150rpx;
						line-height: 30rpx;
						color: #aeaeae;
						overflow: hidden;
						font-size: 22rpx;
					}
				}
			}
		}

		.vipx {
			width: 100%;
			padding: 40rpx 26rpx;
			box-sizing: border-box;

			.titile {
				margin-bottom: 36rpx;
				font-size: 32rpx;
			}

			.bakx {
				height: 300rpx;
				// background-image: url('/static/img/vip1.c6221477.png');
				background-size: 100% 100%;
				padding: 120rpx 0 0 50rpx;
				box-sizing: border-box;
				font-size: 24rpx;
				border-radius: 24rpx;
			}
		}
	}
</style>