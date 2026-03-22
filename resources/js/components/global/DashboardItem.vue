<template>
  <section>

    <v-carousel

      v-model="slidersTemp"
      height="500"
      hide-delimiter-background
      hide-delimiters
      :show-arrows="false"
    >
      <v-carousel-item v-if="upcomingEvents.length === 0">
        <v-img :src="asset('images/webinar2.png')"  height="500">
          <v-overlay color="rgb(0,9,35)"  opacity="0.2" absolute>


          </v-overlay>
        </v-img>

      </v-carousel-item>
      <v-carousel-item

        v-for="(slide, i) in upcomingEvents"
        :key="i"

      >
        <v-img :src="asset('images/webinar2.png')"  height="500">
          <v-overlay color="rgb(0,9,35)"  opacity="0.2" absolute>

            <v-row align="left">
              <v-col cols="12">
                <v-card flat color="transparent" :width="($vuetify.breakpoint.mdAndUp) ? '1000' : ''">
                  <h1 class="text-h4 font-weight-bold  mb-4">
                    {{slide.title}}
                  </h1>
                  <h6 class="subheading" v-html="slide.description">

                  </h6>
                  <v-list color="transparent" dense>
                    <v-list-item class="p-0 ">
                      <v-icon  left>mdi-clock-outline</v-icon><span>{{$moment(slide.start_date).format('DD MMM YYYY HH:mm')}} - {{$moment(slide.end_date).format('HH:mm')}}</span>
                    </v-list-item>
                  </v-list>
                  <div v-if="role === 'normal-user'">
                    <v-chip class="mb-5" v-if="slide.user_id !== null" color="light-green lighten-1" label>Already Registered</v-chip>
                  </div>
                  <v-card-actions class="p-0">
                    <div v-if="role === 'normal-user'">
                      <v-btn x-large width="150" class="mt-6 text-capitalize font-weight-bold" v-if="slide.user_id === null"  @click="joinEvent(slide.id)"  color="white" style="color:rgb(30,58,138)" depressed >Register Now</v-btn>
                    </div>

                    <v-btn x-large width="150" class="mt-6 text-capitalize font-weight-bold " :class="(slide.user_id === null) ? 'ml-2':''" :href="'events/' + slide.id"  color="white" outlined >Find out More</v-btn>
                  </v-card-actions>
                </v-card>

              </v-col>
            </v-row>

          </v-overlay>



          <v-card v-if="$vuetify.breakpoint.mdAndUp" width="250" class="p-3" flat style="position:absolute;right:0;height:100%;z-index:10"  color="rgb(0,9,35)">
            <v-hover  v-for="(slide, i) in upcomingEvents">
              <template v-slot:default="{ hover }">
                <v-card

                  @click="slidersTemp = i"
                  :style="(slidersTemp === i) ? 'border:2px solid rgb(0,168,232)':''"
                  class="mb-5"
                  max-width="250"
                  max-height="150"
                >
                  <v-img :src="asset('images/webinar.png')" max-height="140">
                    <v-overlay color="rgb(0,9,35)"  opacity="0.5" class="d-flex align-items-end" absolute>
                      <v-card-text  class="p-0">

                        <p class="text-white text-left p-2" >
                          {{slide.title}}
                        </p>
                      </v-card-text>
                    </v-overlay>

                  </v-img>

                  <v-fade-transition>
                    <v-overlay
                      v-if="hover"
                      absolute
                      color="#000000"
                    >

                    </v-overlay>
                  </v-fade-transition>
                </v-card>
              </template>
            </v-hover>
          </v-card>
        </v-img>

      </v-carousel-item>
    </v-carousel>
    <section class="p-2 p-md-5">
      <v-row>
        <v-col cols="12">
          <v-card
            class="p-2"
            flat
            color="transparent"
          >

            <v-row>
              <v-col cols="12"  md="4" class="d-flex justify-content-center">
                <v-text-field
                  solo
                  filled
                  flat
                  background-color="rgb(243,245,250)"
                  v-model="searchevent"
                  class="mainpage-search"
                  label="Search event"
                  :prepend-inner-icon="icons.mdiMagnify"
                ></v-text-field>
                <v-btn depressed class="text-capitalize" dark color="rgb(30,58,138)" width="100" height="55">Search</v-btn>
              </v-col>
              <v-col cols="12"  md="3">
                <v-select
                  :items="instructorssearch"
                  name="instructorsearch"
                  solo
                  dense
                  clearable
                  :prepend-inner-icon="icons.mdiAccount"
                  height="55"
                  v-model="instructorsearch"
                  max-width="100"
                  flat
                  @change="changeExpert"
                  class="mainpage-search"
                  background-color="rgb(243,245,250)"
                  item-text="fullname"
                  item-value="id"
                  label="Select expert"

                ></v-select>
              </v-col>

              <v-col cols="12"  md="3">
                <v-select
                  :items="categories"
                  name="categories"
                  solo
                  dense
                  height="55"
                  v-model="categoryTemp"
                  max-width="100"
                  flat
                  multiple
                  @change="changeCategory"
                  class="mainpage-search"
                  background-color="rgb(243,245,250)"
                  item-text="name"
                  item-value="id"
                  label="Select Category"

                ></v-select>

              </v-col>
              <v-col cols="12"  md="2">
                <v-select
                  :items="datesTemp"
                  name="dates"
                  solo
                  dense
                  height="55"
                  v-model="dateTemp"
                  max-width="100"
                  flat
                  class="mainpage-search"
                  :prepend-inner-icon="icons.mdiCalendarMonthOutline"
                  background-color="rgb(243,245,250)"
                  item-text="name"
                  item-value="id"
                  label="Select range"
                ></v-select>
              </v-col>

              <v-col cols="12">
                <v-card-title class="peers-text font-weight-bold ">Upcoming Events</v-card-title>
              </v-col>
              <v-col cols="12" md="6" lg="3" align="center"  v-for="(event,n) in filteredEvents">
                <v-card
                  elevation="0"
                  class="text-shi-color" >

                  <v-img  class="d-flex justify-content-center" :src="asset('images/webinar.png')" ></v-img>
                  <v-card-text>
                    <p class="mb-0 text-left">  {{$moment(event.start_date).format('DD MMM YYYY HH:mm:ss')}}</p>

                    <p class="text-h6 peers-text text-left mb-0">
                      {{event.title}}
                    </p>

                    <v-list color="white" dense>
                      <v-divider></v-divider>
                      <v-list-item-subtitle class="text-left mb-3">Experts:</v-list-item-subtitle>
                      <v-list-item v-for="(attendee, index) in event.experts" class="mb-5">
                        <v-avatar

                          color="#22B4A7"
                          size="36"
                        >
                          <span class="white--text headline">{{ attendee.name.charAt(0) }}{{ attendee.surname.charAt(0) }}</span>
                        </v-avatar>
                        <div class="font-weight-bold text-left  ml-3" style="line-height:1" >
                          <span class="peers-text">{{ attendee.title }} {{ attendee.fullname }} </span><br>
                          <small  class="text-muted">{{attendee.expertise}}</small>
                        </div>


                      </v-list-item>
                    </v-list>
                   <!-- <p class="text-left peers-text mb-0">
                      {{event.description}}
                    </p>-->

                  </v-card-text>


                  <v-card-actions>
                    <v-btn block class="text-capitalize text-caption font-weight-bold" :href="'/events/' + event.id" outlined  color="rgb(30,58,138)" >Register</v-btn>
                  </v-card-actions>



                </v-card>
              </v-col>


            </v-row>
            <v-row  v-if="user.role_id === 3">
              <v-col cols="12">
                <v-card-title class="peers-text font-weight-bold ">My Events</v-card-title>
              </v-col>
              <v-col cols="12" md="6" lg="3" align="center"  v-for="(event,n) in filteredMyEvents">
                <v-card
                  elevation="0"
                  class="text-shi-color" >

                  <v-img  class="d-flex justify-content-center" :src="asset('images/webinar.png')" ></v-img>
                  <v-card-text>
                    <p class="mb-0 text-left">  {{$moment(event.start_date).format('DD MMM YYYY HH:mm:ss')}}</p>

                    <p class="text-h6 peers-text text-left mb-0">
                      {{event.title}}
                    </p>

                    <!-- <p class="text-left peers-text mb-0">
                       {{event.description}}
                     </p>-->

                  </v-card-text>


                  <v-card-actions>
                    <v-btn block class="text-capitalize text-caption font-weight-bold"
                           :href="event.join_url"
                           target="_blank"
                           outlined
                           color="rgb(30,58,138)" >Join Event</v-btn>
                  </v-card-actions>



                </v-card>
              </v-col>
            </v-row>
          </v-card>
        </v-col>
        <v-col cols="12">
          <v-card
            class="pb-2"
            flat
            color="transparent"
          >
            <v-card-title class="peers-text font-weight-bold mb-5">Popular Contributors </v-card-title>
            <v-row align="left" no-gutters>
              <v-col cols="12"   lg="6" xl="4" class="pr-md-2 pr-0"  v-for="(instructor,n) in filteredInstructors">
                <v-card

                  outlined
                >
                  <v-list-item class="text-left" two-line>
                    <v-list-item-avatar
                      tile
                      size="100"
                      color="grey"
                    >
                      <v-img  class="d-flex justify-content-center" :src="(instructor.profile !== null && instructor.profile !== '') ? '/storage/' + instructor.profile : ''"  max-width="300"></v-img>
                    </v-list-item-avatar>
                    <v-list-item-content>

                      <v-list-item-title class="text-subtitle-2 peers-text mb-1">
                        {{instructor.title}} {{instructor.name}} {{instructor.surname}}
                      </v-list-item-title>
                      <v-list-item-subtitle class="peers-text text-caption ">Expert in this area</v-list-item-subtitle>
                      <v-list-item-action class="pt-5 m-0">

                        <v-btn
                          outlined
                          block
                          color="rgb(30,58,138)"
                          style="background: rgba(245, 245, 245, 1);"
                          :href="'/profile/' + instructor.id"
                          class="text-capitalize text-caption font-weight-bold"
                        >
                          Check bio
                        </v-btn>
                      </v-list-item-action>
                    </v-list-item-content>


                  </v-list-item>
                </v-card>


              </v-col>
            </v-row>

          </v-card>

          <!--<v-card
            class="p-2"
            flat
            v-if="user.role_id === 2"
          >

            <v-row >
              <v-col cols="12">
                <v-avatar
                  class="profile"
                  color="grey"
                  size="164"
                  tile
                >
                  <v-img :src="(user.profile !== '' && user.profile !== null) ? '/storage/' + user.profile : ''"></v-img>
                </v-avatar>

                <v-list-item

                >
                  <v-list-item-content>
                    <v-list-item-subtitle> {{user.title}}</v-list-item-subtitle>
                    <v-list-item-title class="text-h6">
                      {{user.name}}    {{user.surname}}
                    </v-list-item-title>
                    <v-list-item-subtitle> {{user.expertise}}</v-list-item-subtitle>
                    <v-list-item-subtitle> {{user.email}}</v-list-item-subtitle>
                    <v-list-item-action>
                      <v-btn
                        dark
                        class="text-capitalize"
                        color="blue darken-1"
                        href="/profile"
                      >Profile <v-icon right>mdi-arrow-right</v-icon></v-btn>
                    </v-list-item-action>
                  </v-list-item-content>
                </v-list-item>
              </v-col>

            </v-row>
            <div class="d-flex flex-row-reverse">
              <div v-if="user.role_id === 2">
                <v-hover
                  v-slot="{ hover }"
                >
                  <v-card
                    color="#385F73"
                    :elevation="hover ? 5 : 1"
                    height="130"
                    width="130"
                    href="/availability"
                    class="text-shi-color text-center p-4 d-flex justify-content-center align-items-center ma-5" >
                    <div>
                      <v-icon color="white" size="30" >mdi-plus</v-icon>
                      <div class="text-white mt-3">Schedule availability</div>
                    </div>


                  </v-card>
                </v-hover>


              </div>
              &lt;!&ndash;<div v-if="user.role_id === 3">
                <v-hover
                  v-slot="{ hover }"
                >
                  <v-card
                    color="#385F73"
                    :elevation="hover ? 5 : 1"
                    height="130"
                    width="130"
                    href="/instructors"
                    class="text-shi-color text-center p-4 d-flex justify-content-center align-items-center ma-5" >
                    <div>
                      <v-icon color="white" size="30" >mdi-plus</v-icon>
                      <div class="text-white mt-3" >Book a session</div>
                    </div>


                  </v-card>
                </v-hover>


              </div>
              <div v-if="user.role_id === 3">
                <v-hover
                  v-slot="{ hover }"
                >
                  <v-card
                    color="#385F73"
                    :elevation="hover ? 5 : 1"
                    height="130"
                    width="130"
                    href="/appointments"
                    class="text-shi-color text-center p-4 d-flex justify-content-center align-items-center ma-5" >
                    <div>
                      <v-icon color="white" size="30" >mdi-calendar-check-outline</v-icon>
                      <div class="text-white mt-3">My Appointments</div>
                    </div>


                  </v-card>
                </v-hover>


              </div>&ndash;&gt;
              <div v-if="user.role_id === 2">
                <v-hover
                  v-slot="{ hover }"
                >
                  <v-card
                    color="#385F73"
                    :elevation="hover ? 5 : 1"
                    height="130"
                    width="130"
                    href="/resources"
                    class="text-shi-color text-center p-4 d-flex justify-content-center align-items-center ma-5" >
                    <div>
                      <v-icon color="white" size="30" >mdi-file-multiple</v-icon>
                      <div class="text-white mt-3">My Resources</div>
                    </div>


                  </v-card>
                </v-hover>


              </div>
              <div v-if="user.role_id === 2">
                <v-hover
                  v-slot="{ hover }"
                >
                  <v-card
                    color="#385F73"
                    :elevation="hover ? 5 : 1"
                    height="130"
                    width="130"
                    href="/assignments"
                    class="text-shi-color text-center p-4 d-flex justify-content-center align-items-center ma-5" >
                    <div>
                      <v-icon color="white" size="30" >mdi-calendar-check-outline</v-icon>
                      <div class="text-white mt-3">Appointment List</div>
                    </div>


                  </v-card>
                </v-hover>


              </div>
            </div>
          </v-card>-->
        </v-col>
        <v-col cols="12">
          <v-card
            class="p-2"
            flat
            color="transparent"
          >



            <v-row class="mb-12 pb-5" >
              <v-col cols="12" >
                <v-card-title class="peers-text font-weight-bold pl-0">Trending Resources</v-card-title>
              </v-col>
              <v-col cols="12" >
                <v-chip-group
                  active-class="white--text "
                  mandatory
                  column

                  v-model="selectedType"
                  @change="typeChange($event)"
                >
                  <v-chip
                    v-for="link in links"
                    :value="link.value"
                    :key="link.value"
                    outlined
                    color="rgb(30,58,138)"

                  >
                    {{link.text}}
                  </v-chip>
                </v-chip-group>





              </v-col>
              <v-col cols="12" md="10">
                <v-row>
                  <v-col cols="12"  md="6" xl="4" v-for="(resource,n) in filteredResources">
                    <v-hover
                      v-slot="{ hover }"
                    >
                      <v-card
                        elevation="0"


                        class="text-shi-color" >

                        <v-img  class="d-flex justify-content-center" :src="(resource.thumbnail === '' || resource.thumbnail === null) ? asset('images/thumb-default.png') : asset('images/thumbs/' + resource.thumbnail )"></v-img>
                        <v-card-text>
                          <p class="text-h6 peers-text mb-0">
                            {{resource.title}}
                          </p>
                          <p class="mb-0 "> {{resource.fullname}}</p>

                        </v-card-text>
                        <v-card-actions>
                          <v-chip color="rgb(243,245,250)" class="mr-2">
                            PDF
                          </v-chip>

                          <v-chip color="rgb(243,245,250)">
                            {{$root.formatBytes(resource.filesize,2)}}
                          </v-chip>
                          <v-spacer></v-spacer>
                          <v-btn small rounded depressed  class="text-capitalize" @click="downloadFile(resource)"  dark color="rgb(30,58,138)" ><v-icon small>{{icons.mdiTrayArrowDown}}</v-icon></v-btn>
                        </v-card-actions>



                      </v-card>
                    </v-hover>
                  </v-col>
                </v-row>
              </v-col>
            </v-row>





          </v-card>
        </v-col>
        <v-col :cols="(user.role_id === 3) ? '6':'12'">
          <v-card class="p-2" flat
                  color="transparent" height="300">
            <upcoming-meetings-item ></upcoming-meetings-item>
          </v-card>
        </v-col>
        <v-col :cols="(user.role_id === 3) ? '6':'12'">
          <v-card flat
                  class="p-2"
                  color="transparent" height="300">
            <v-data-table
              v-if="user.role_id === 3"
              :headers="headers"
              :items="datas"

              :options.sync="options"
              :items-per-page="10"
              @update:page="getItemPage"
              @update:sort-by="getItemSort"
              @update:items-per-page ="getItemSort"
              :server-items-length="serverTotal"
              loading-text="Loading... Please wait"
              :loading="loading"
              item-key="id"
              :footer-props="{
                  'items-per-page-options': [5, 10, 15, 20, 25, 30, 40]
                }"
              class="elevation-0 "
            >

              <template v-slot:top>
                <v-toolbar
                  flat
                >
                  <v-toolbar-title class="font-weight-bold peers-text">Recent downloaded resources</v-toolbar-title>

                  <v-spacer></v-spacer>
                  <v-btn
                    outlined
                    class="text-capitalize"
                    color="rgb(30,58,138)"
                    @click="getDataFromApi()
          .then(data => {
            this.items = data.items
            this.totalItems = data.total
          })"
                  >
                    Reset
                  </v-btn>

                </v-toolbar>
              </template>

              <template v-slot:item.title="{ item }">
                <span class="peers-text">{{item.title}}</span>
              </template>



              <template v-slot:item.actions="{ item }">

                <v-btn dark rounded depressed x-small width="60" color="rgb(30,58,138)" fab target="_blank" :href="item.path" >
                  <v-icon small>
                    {{icons.mdiTrayArrowDown}}
                  </v-icon>
                </v-btn>
              </template>

              <template v-slot:item.filesize="{ item }">
                {{$root.formatBytes(item.filesize,2)}}
              </template>


              <template v-slot:no-data>
                <v-btn
                  outlined
                  class="text-capitalize"
                  color="rgb(30,58,138)"
                  @click="getDataFromApi()
              .then(data => {
                this.items = data.items
                this.totalItems = data.total
              })"
                >
                  Reset
                </v-btn>
              </template>




            </v-data-table>
          </v-card>
        </v-col>
      </v-row>
    </section>

  </section>

</template>
<script>

    import {
        mdiAccountMultiplePlusOutline,
        mdiCheckboxMarkedCircleOutline,
        mdiMagnify,
        mdiCalendarMonthOutline,
        mdiTrayArrowDown,
        mdiClipboardTextSearchOutline
    } from '@mdi/js';


export default {
  components: {},
  data() {
    return {
        instructorsearch:0,
        instructorssearch:[],
        categoryTemp:[],

        dateTemp:3,
        datesTemp: [
            {'id':0,name:'All'},
            {'id':1,name:'Today'},
            {'id':2,name:'This Week'},
            {'id':3,name:'This Month'},
            {'id':4,name:'This Quarter'},
            {'id':5,name:'This Year'}
        ],

        searchevent:'',
        slidersTemp:0,
        slides: [
            {
                img:'images/webinar.png',
                title:'Big event headline. Advancing  Professional Learning Today',
                description:"Peers is an innovative platform designed to simplify and enhance professional learning through peer-to-peer knowledge exchange. Whether you're in healthcare."
            },
            {
                img:'images/webinar2.png',
                title:'Big event headline. Advancing  Professional Learning Today',
                description:"Peers is an innovative platform designed to simplify and enhance professional learning through peer-to-peer knowledge exchange. Whether you're in healthcare."
            }
        ],
        contributers: [
            {
                img:'images/instructor1.png',
                title:'Sarah Jarvis',
                description:"Peers is an innovative platform designed to simplify and enhance professional learning through peer-to-peer knowledge exchange. Whether you're in healthcare."
            },
            {
                img:'images/instructor2.png',
                title:'David Jassir',
                description:"Peers is an innovative platform designed to simplify and enhance professional learning through peer-to-peer knowledge exchange. Whether you're in healthcare."
            }
        ],
        selectedType: 'all',
        links: [{text:'All', value:'all'}, {text:'Cardiovascular', value:'cardiovascular'}, {text:'Respiratory', value:'respiratory'}],
        token: document.querySelector('meta[name="api_token"]').getAttribute('content'),
        currentPage:1,
        itemSort:'',
        serverTotal:0,
        expanded: [],
        singleExpand: false,
        options: {

        },
        loading: true,
        totalItems: 0,
        headers: [
            {
                text: 'Title',
                align: 'start',
                value: 'title',
                width: '20%'
            },
            {
                text: 'Filesize',
                align: 'start',
                value: 'filesize',
                width: '10%'
            },
            {
                text: 'Filename',
                align: 'start',
                value: 'original_filename',
                width: '60%'
            },

            { text: 'Actions', value: 'actions', sortable: false, width: '10%' },


        ],
        datas: [],
        resourcesTemp: this.resources,
        eventsTemp: this.events,
        instructorsTemp: [],
        icons: {
            addAccount: mdiAccountMultiplePlusOutline,
            checkbox: mdiCheckboxMarkedCircleOutline,
            mdiMagnify: mdiMagnify,
            mdiCalendarMonthOutline: mdiCalendarMonthOutline,
            mdiClipboardTextSearchOutline: mdiClipboardTextSearchOutline,
            mdiTrayArrowDown:mdiTrayArrowDown
        },

    };
  },
    watch: {
        options: {
            handler () {

            },
            deep: true,
        },
    },
  computed: {
      filteredResources:function()
      {

          var self=this;
          return this.resourcesTemp.filter(function(resource){
              return  (self.selectedType === 'all' || (self.selectedType !== 'all' && resource.type === self.selectedType));
          })

      },
      filteredEvents:function()
      {

          var self=this;
          return this.eventsTemp.filter(function(resource){
              return  resource.title.toLowerCase().indexOf(self.searchevent.toLowerCase())>=0 &&
                  (self.instructorsearch === null || (self.instructorsearch !== null && self.checkExpert(resource.experts) > 0)) &&
                  (self.categoryTemp.length === 0 || (self.categoryTemp.length !== 0 && self.checkCategory(resource.experts) > 0)) &&
                  (self.dateTemp === 0 || (self.dateTemp !== 0 && self.$root.isDateInThisRange(self.dateTemp,resource.start_date)));
          })

      },
      filteredMyEvents:function()
      {

          var self=this;
          return this.myevents.filter(function(resource){
              return  resource.title.toLowerCase().indexOf(self.searchevent.toLowerCase())>=0 &&
                  (self.instructorsearch === null || (self.instructorsearch !== null && self.checkExpert(resource.experts) > 0)) &&
                  (self.categoryTemp.length === 0 || (self.categoryTemp.length !== 0 && self.checkCategory(resource.experts) > 0)) &&
                  (self.dateTemp === 0 || (self.dateTemp !== 0 && self.$root.isDateInThisRange(self.dateTemp,resource.start_date)));
          })

      },
      filteredInstructors:function()
      {

          var self=this;
          return this.instructorsTemp.filter(function(resource){
              return  resource;
          })

      },
      upcomingEvents:function()
      {
          var self=this;
          return this.eventsTemp.filter(function(event){
              return  self.$root.isDateInThisRange(3,event.start_date);
          }).sort((a, b) => {
              if (a.start_date < b.start_date) {
                  return -1;
              }
              if (a.start_date > b.start_date) {
                  return 1;
              }
              return 0;
          }).slice(0,3)
      },
  },
  props: {
      user:Object,
      resources:Array,
      events:Array,
      myevents:Array,
      instructors:Array,
      categories:Array,
      role:String,
  },
    created(){

    },
  mounted() {

      var tempExperts = this.instructors;
      console.log('myevetns::');
      console.log(this.instructors);
      this.instructorsTemp = tempExperts;
      this.instructorssearch = tempExperts;
      //this.instructorssearch.unshift({fullname:'All Experts',id:0});
      //this.instructorsearch = 0;

      console.log('instructorssearch::');
      console.log(this.instructorssearch );

      this.resourcesTemp = this.resourcesTemp.map(item => {
          item.path = '/storage/' + item.path;
          return   item;
      })
      this.getDataFromApi()
          .then(data => {
              this.datas = data.items
              this.totalItems = data.total
          })
      var _this = this;
      setTimeout(() => {

      }, 5000)

  },

  methods: {
      changeExpert(val){
          console.log(this.instructorsearch);
      },
      changeCategory(val){
          console.log(val);

      },
      checkCategory(experts){
          var checkTemp = 0;
          for (const [key, value] of Object.entries(experts)) {
              for (const [catkey, catvalue] of Object.entries(value.categories)) {
                  if( this.categoryTemp.indexOf(catvalue.category_id) !== -1){
                      checkTemp++;
                  }
              }
          }
          return checkTemp;
      },
      checkExpert(experts){
          var checkTemp = 0;
          for (const [key, value] of Object.entries(experts)) {
              if( value.expert_id === this.instructorsearch){
                  checkTemp++;
              }
          }
          return checkTemp;
      },
      joinEvent(event){
          axios.post('/events/join/' + event,
              {

              },
              {
                  headers: {
                      'Authorization': 'Bearer ' + this.token,
                  },
              }
          ).then(response => {
              console.log(response.data);


              this.notifyColor= 'success';
              this.snackbar = true;
              this.text = 'Joined successfully!';

              window.location.reload();



          }).catch(error => {
              if (error.response.status == 422) {
                  const errorMsgs = '';
                  this.errors = error.response.data.errors;
                  this.isUpdating = false;
                  for (const [key, value] of Object.entries(this.errors)) {
                      //console.log(`${key}: ${value}`);
                      this.$toast.open({
                          message: `${value}`,
                          type: 'error',
                          position: 'bottom',
                          dismissible: true,
                          // all other options may go here
                      });
                  }
              }
              console.log(error);
          });
      },
      downloadFile(file){
          axios.post( '/api/file/download',
              {
                  file_id: file.id
              }
              ,
              {
                  headers: {
                      'Authorization': 'Bearer ' + $('meta[name="api_token"]').attr('content'),
                  }
              }
          ).then(response => {

              this.notifyColor= 'success';
              this.snackbar = true;
              this.text = 'File downloaded!';
              console.log('test');
              window.open(file.path,'_blank');




          }).catch(error => {
              if (error.response.status == 422) {
                  this.isUpdating = false;
                  const errorMsgs = '';
                  this.errors = error.response.data.errors;

                  for (const [key, value] of Object.entries(this.errors)) {
                      //console.log(`${key}: ${value}`);
                      this.$toast.open({
                          message: `${value}`,
                          type: 'error',
                          position: 'bottom',
                          dismissible: true,
                          // all other options may go here
                      });
                  }
              }

              if (error.response.status == 403) {
                  this.isUpdating = false;
                  this.$toast.open({
                      message: error.response.data.message,
                      type: 'error',
                      position: 'bottom',
                      dismissible: true,
                      // all other options may go here
                  });
                  this.file = null;
                  this.filetitle = '';

              }
          });
      },
      typeChange(event){
          console.log(event)
      },
      getDataFromApi: async function() {
          this.loading = true
          let items = await this.getItems()
          return new Promise((resolve, reject) => {
              const { sortBy, sortDesc, page, itemsPerPage } = this.options


              const total = items.total;
              this.serverTotal = total;
              items = items.data;

              setTimeout(() => {
                  this.loading = false
                  resolve({
                      items,
                      total,
                  })
              }, 1000)
          })
      },
      getItemPage(val){

          this.currentPage = val;
          this.getDataFromApi()
              .then(data => {
                  console.log('GETDATA');
                  this.datas = data.items
                  this.totalItems = data.total
              })

      },
      getItemSort(val){
          this.itemSort = val;
          this.getDataFromApi()
              .then(data => {
                  console.log('GETDATA');
                  this.datas = data.items
                  this.totalItems = data.total
              })
      },
      getItems: async function() {
          var _this = this;
          let tempData = [];
          await axios.post('/api/file/list/downloaded',
              {
                  page:this.currentPage,
                  pagesize:this.options.itemsPerPage,
                  sortBy:this.itemSort
              },
              {
                  headers: {
                      'Authorization': 'Bearer ' + this.token,
                  },
              }
          ).then(response => {
              console.log(response.data);

              tempData = (response.data == null) ? [] : response.data;

              tempData.data = tempData.data.map(item => {
                  item.path = '/storage/' + item.path;
                  return   item;
              })


          }).catch(error => {
              console.log(error);
          });
          return tempData;
      },
  }
};
</script>
<style >
  .v-parallax__content{
    padding: 0;
  }
  .v-chip.v-chip--active.v-chip--outlined.v-chip.v-chip {
    background-color: rgba(30,58,138,1) !important;
  }
</style>
