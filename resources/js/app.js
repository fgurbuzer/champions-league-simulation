/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');

window.Vue = require('vue');

import { BootstrapVue, IconsPlugin } from 'bootstrap-vue'

import { library } from '@fortawesome/fontawesome-svg-core'
import {
  faUserSecret,
  faTimes,
  faAlignJustify,
  faPlus,
  faTrashAlt,
  faListAlt,
  faList,
  faFolder,
  faGripVertical,
  faGripHorizontal,
  faBars,
  faChevronUp,
  faChevronDown,
  faChevronRight,
  faInfoCircle,
  faSave,
  faPencilAlt,
  faHome,
  faDotCircle,
  faEye,
  faCloudUploadAlt,
  faThLarge,
  faFileExport,
  faCog,
  faSignOutAlt,
  faCheck,
  faUser,
  faThumbtack,
  faFont,
  faImage,
  faVideo,
  faCaretRight,
  faSearch,
  faSyncAlt,
  faGraduationCap,
  faPlayCircle,
  faHeart,
  faHistory,
  faMapMarkedAlt,
  faEllipsisH,
  faThList,
  faTh

} from '@fortawesome/free-solid-svg-icons'

import {
  faCheckCircle,
  faTimesCircle,

} from '@fortawesome/free-regular-svg-icons'

import {
  faSearchengin

} from '@fortawesome/free-brands-svg-icons'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'


import upperFirst from 'lodash/upperFirst';
import camelCase from 'lodash/camelCase';
window._ = require('lodash');


import CKEditor from '@ckeditor/ckeditor5-vue2';
import VueToast from 'vue-toast-notification';


Vue.use(VueToast);
Vue.use(CKEditor);


// Install BootstrapVue
window.Vue.use(BootstrapVue)
// Optionally install the BootstrapVue icon components plugin
window.Vue.use(IconsPlugin)

import Vuetify from 'vuetify'
import 'vuetify/dist/vuetify.min.css'
Vue.use(Vuetify)

import DatetimePicker from 'vuetify-datetime-picker'
// (Optional) import 'vuetify-datetime-picker/src/stylus/main.styl'

Vue.use(DatetimePicker)

/**
 * Hassan's hacky way to get images to load from external assets URL
 */
Vue.mixin({
  methods: {
    asset: (path) => {
      return `${window.__asset_url || ''}${path}`;
    }
  }
});

const opts = {}

export default new Vuetify(opts)

library.add(
  faUserSecret,
  faTimes,
  faAlignJustify,
  faPlus,
  faTrashAlt,
  faListAlt,
  faList,
  faFolder,
  faGripVertical,
  faGripHorizontal,
  faThLarge,
  faBars,
  faChevronUp,
  faChevronDown,
  faChevronRight,
  faInfoCircle,
  faSave,
  faPencilAlt,
  faHome,
  faDotCircle,
  faEye,
  faCloudUploadAlt,
  faFileExport,
  faCog,
  faSignOutAlt,
  faCheck,
  faUser,
  faThumbtack,
  faFont,
  faImage,
  faVideo,
  faCaretRight,
  faSearch,
  faCheckCircle,
  faTimesCircle,
  faSyncAlt,
  faGraduationCap,
  faPlayCircle,
  faHeart,
  faSearchengin,
  faHistory,
  faMapMarkedAlt,
  faEllipsisH,
  faThList,
  faTh
)

window.Vue.component('font-awesome-icon', FontAwesomeIcon)


Vue.use(require('vue-moment'));


import VueConfirmDialog from 'vue-confirm-dialog'
Vue.use(VueConfirmDialog);

window.Vue.config.productionTip = false



// todo move this
//import 'vue-toast-notification/dist/theme-sugar.css';
import 'vue-toast-notification/dist/theme-default.css';
import 'vuetify/dist/vuetify.min.css'

import 'bootstrap/dist/css/bootstrap.css'
import 'bootstrap-vue/dist/bootstrap-vue.css'





/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

const requireComponents = require.context(
  '@/components', true, /[\w]+.vue$/,
);

requireComponents.keys().forEach((fileName) => {
  const componentConfig = requireComponents(fileName);

  // Get PascalCase name
  const componentName = upperFirst(camelCase(fileName.replace(/^.*[\\/]/, '').replace(/\.\w+$/, '')));

  window.Vue.component(componentName, componentConfig.default || componentConfig);
});


const app = new Vue({
    el: '#app',
  vuetify: new Vuetify({
    icons: {
      iconFont: 'mdiSvg',
    },
  }),

  components: {  },
    methods:{
      logout(){
        event.preventDefault();
        document.getElementById('logout-form').submit();
      },
      getInt(min, max){
        var randomInt = Math.floor(Math.random() * (max - min)) + min;
        return randomInt;
      },
      formatBytes(bytes, decimals = 2) {
        if (!+bytes) return '0 Bytes'

        const k = 1024
        const dm = decimals < 0 ? 0 : decimals
        const sizes = ['Bytes', 'KiB', 'MiB', 'GiB', 'TiB', 'PiB', 'EiB', 'ZiB', 'YiB']

        const i = Math.floor(Math.log(bytes) / Math.log(k))

        return `${parseFloat((bytes / Math.pow(k, i)).toFixed(dm))} ${sizes[i]}`
      },
      randomCode(length){
        var text = "";
        var possible = "0123456789";

        for (var i = 0; i < length; i++)
          text += possible.charAt(Math.floor(Math.random() * possible.length));

        return text;
      },
      randomToken(length){
        var text = "";
        var possible = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";

        for (var i = 0; i < length; i++)
          text += possible.charAt(Math.floor(Math.random() * possible.length));

        return text;
      },
      rgbConverter(value){
        if(value.indexOf('rgb(') !== -1){
          var rgb = value.substring(4, value.length-1)
            .replace(/ /g, '')
            .split(',');
          return '#' + (this.valueToHex(parseInt(rgb[0])) + this.valueToHex(parseInt(rgb[1])) + this.valueToHex(parseInt(rgb[2])))
        }else{
          return value;
        }

      },
      makeSlugify(str){
        str = str.replace(/^\s+|\s+$/g, ''); // trim
        str = str.toLowerCase();

        // remove accents, swap ñ for n, etc
        var from = "àáäâèéëêìíïîòóöôùúüûñç·/_,:;";
        var to   = "aaaaeeeeiiiioooouuuunc------";
        for (var i=0, l=from.length ; i<l ; i++) {
          str = str.replace(new RegExp(from.charAt(i), 'g'), to.charAt(i));
        }

        str = str.replace(/[^a-z0-9 -]/g, '') // remove invalid chars
          .replace(/\s+/g, '-') // collapse whitespace and replace by -
          .replace(/-+/g, '-'); // collapse dashes

        return str;
      },
      isDateInThisRange(dateTemp,date) {
        const inputDate = this.$moment(date);
        if(dateTemp === 1){
          return this.$moment(inputDate).isSame(this.$moment(), 'day');
        }
        if(dateTemp === 2){
          const startOfWeek = this.$moment().startOf('week');  // Start of the week (Sunday)
          const endOfWeek = this.$moment().endOf('week');      // End of the week (Saturday)
          return inputDate.isBetween(startOfWeek, endOfWeek, 'day', '[]');
        }
        if(dateTemp === 3){
          const startOfWeek = this.$moment().startOf('month');  // Start of the week (Sunday)
          const endOfWeek = this.$moment().endOf('month');      // End of the week (Saturday)
          return inputDate.isBetween(startOfWeek, endOfWeek, 'day', '[]');
        }
        if(dateTemp === 4){
          const startOfWeek = this.$moment().startOf('quarter');  // Start of the week (Sunday)
          const endOfWeek = this.$moment().endOf('quarter');      // End of the week (Saturday)
          return inputDate.isBetween(startOfWeek, endOfWeek, 'day', '[]');
        }
        if(dateTemp === 5){
          const startOfWeek = this.$moment().startOf('year');  // Start of the week (Sunday)
          const endOfWeek = this.$moment().endOf('year');      // End of the week (Saturday)
          return inputDate.isBetween(startOfWeek, endOfWeek, 'day', '[]');
        }

      },
    }
});
