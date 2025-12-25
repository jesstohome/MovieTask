import App from './App'
import messages from './locale/index'
import tabmar from './components/Tab-Mart/Tab-Mart.vue'
import navmar from './components/Nav-Mar/Nav-Mar.vue'

Vue.component('tabmar',tabmar)
Vue.component('navmar',navmar)
let i18nConfig = {
  // locale: uni.getLocale(),
  locale: 'ru',
  messages
}

// #ifndef VUE3
import Vue from 'vue'
import VueI18n from 'vue-i18n'
Vue.use(VueI18n)
const i18n = new VueI18n(i18nConfig)
Vue.config.productionTip = false
App.mpType = 'app'
const app = new Vue({
  i18n,
  ...App
})
app.$mount()
// #endif

// #ifdef VUE3
import { createSSRApp } from 'vue'
import { createI18n } from 'vue-i18n'
const i18n = createI18n(i18nConfig)
export function createApp() {
  const app = createSSRApp(App)
  app.use(i18n)
  return {
    app
  }
}
// #endif
