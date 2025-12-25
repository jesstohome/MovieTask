export default function request(options) {
  return new Promise((resolve, reject) => {
    uni.request({
      url: options.url,
      method: options.method || 'GET',
      data: options.data || {},
      header: options.header || {
		  token: uni.getStorageSync('token'),
		  lang: uni.getStorageSync('lang')
	  },
      success: res => {
		  console.log(res,'res')
        if (res.statusCode === 200) {
          resolve(res.data)
        }else if (res.statusCode === 401) {
          uni.showToast({
          	title: 'Vui lòng đăng nhập lại',
          	icon: 'none'
          })
          setTimeout(()=>{
          	uni.navigateTo({
          		url: '/pages/login/login'
          	})
          },1200)
        } else {
          reject(new Error(`请求失败，状态码：${res.statusCode}`))
        }
      },
      fail: err => {
        reject(err)
      }
    })
  })
}