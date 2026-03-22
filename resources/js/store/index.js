import Vue from 'vue';
import Vuex from 'vuex';
import VuexPersistedState from 'vuex-persistedstate';
import BootstrapVue  from 'bootstrap-vue';
import { version } from '@/data/version.json';
import Chapters from '@/data/chapters.js';
import Cookies from 'js-cookie';
import ToggleButton from 'vue-js-toggle-button';
import VueHotkey from 'v-hotkey';

Vue.use(Vuex);
Vue.use(BootstrapVue);
Vue.use(ToggleButton);
Vue.use(VueHotkey);

let initState = {
  version: '',
  isQuitting: false,
  isIE: false,
  showLightbox: false,

  lightboxSource: '',
  sidebar: true,
  userConfirmation: 'init'
};

export const store = new Vuex.Store({
  state: initState,
  mutations: {
    initialiseStore(state) {
      // Check the version stored against current. If different, don't
      // load the cached version

    },

    toggleSidebar(state) {
      state.sidebar = !state.sidebar;
    },
    showIEModal(state, show) {
      state.isIE = show;
    },
  },
  getters: {


    isIE: state => state.isIE,
    sidebar: state => state.sidebar,


  },
  strict: process.env.NODE_ENV !== 'production',
  plugins: [VuexPersistedState()]
});
