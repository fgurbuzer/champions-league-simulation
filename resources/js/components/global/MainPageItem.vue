<template>
  <section>

    <v-container class="p-0 ">
      <v-toolbar flat class="mt-10 mb-4" color="transparent">
        <v-toolbar-title class="main-page-title">
          CLUBS
        </v-toolbar-title>
        <v-spacer></v-spacer>
        <v-text-field
          solo
          flat
          hide-details
          filled
          background-color="#FBFBFC"
          dense
          v-model="search"
          class="mainpage-search border"
          label="Search for club"
          :append-icon="icons.mdiMagnify"
        ></v-text-field>

      </v-toolbar>
      <v-row class="pl-3">
        <v-col cols="12" md="3" v-for="(team,n) in filteredTeams">



          <v-hover>
            <template v-slot:default="{ hover }">
              <v-card
                flat
                width="285"
                height="240"
                color="transparent"
                class="text-shi-color rounded-xl  p-0" >

                <v-img class="rounded-xl"  :src="getCover(team.flag)"  contain>

                  <v-fade-transition>
                    <v-overlay
                      v-if="hover"
                      absolute
                      color="#00B4A7CC"

                    >
                      <v-btn icon color="white"><v-icon size="40">mdi-arrow-top-right</v-icon></v-btn>
                    </v-overlay>
                  </v-fade-transition>

                </v-img>
                <v-card-text class="p-2">
                  <div class="d-flex align-items-center justify-content-between brand-card-title text-center ">
                    <div></div>
                    <span>{{team.name}}</span>

                  </div>
                </v-card-text>


              </v-card>
            </template>

          </v-hover>


        </v-col>
        <v-col cols="12" class="d-flex">
          <v-btn x-large v-if="tournamentaddTemp || tournament.status === 2"  :loading="isUpdating" @click="createTournament" class="text-capitalize" depressed color="success">
            <v-icon left>mdi-plus</v-icon>Create new Tournament
          </v-btn>
        <v-spacer></v-spacer>
          <v-btn x-large v-if="!tournamentaddTemp && tournament.status === 1"  :href="'/tournament/' + tournamentID"  class="text-capitalize" depressed color="info">
            Go to Tournament <v-icon right>mdi-arrow-right</v-icon>
          </v-btn>
        </v-col>

        <v-col cols="12">
          <v-data-table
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
            class="elevation-0 custom-table"
          >


            <template v-slot:item.status="{ item }">


              <v-chip v-if="item.status === 1" color="#E8FAF8" class="font-weight-bold" label dark >
                <span  style="color:#047775">Live</span>
              </v-chip>
              <v-chip v-if="item.status === 2" color="#FFEFF2" class="font-weight-bold" label dark >
                <span  style="color:#DB5858">Ended</span>
              </v-chip>

            </template>


            <template v-slot:item.actions="{ item }">



              <v-btn color="#047775"
                     v-if="item.status < 4"
                     text
                     :href="'/tournament/' + item.id"
                     class="text-capitalize"
              >
                Go to Tournament
                <v-icon right>
                  mdi-arrow-right
                </v-icon>
              </v-btn>


            </template>


            <template v-slot:no-data>
              <v-btn
                depressed class="text-capitalize" dark color="#047775" width="120" height="35"
                @click="refreshTable"
              >
                Refresh
              </v-btn>
            </template>




          </v-data-table>
        </v-col>
      </v-row>



      <v-dialog
        v-model="coverDialog"
        width="900"
        overlay-color="rgb(178, 195, 208)"
        overlay-opacity="100"
        transition="dialog-bottom-transition"
      >



        <v-card class="module-configuration-container ">
          <v-toolbar flat color="#F5F5F8">

            <div class=" text-shi-color-secondary">  Team Cover Image</div>
            <v-spacer></v-spacer>
            <v-btn

              icon
              color="#4B5D6E"

              @click="coverDialog = false"
            >
              <v-icon>mdi-close-circle-outline</v-icon>
            </v-btn>

          </v-toolbar>


          <v-card flat class="profile-modal-container">
            <v-card-text class=" profile-cont">
              <div class="row">

                <div class="col-12 text-center">
                  <v-divider></v-divider>

                  <div v-if="selectedTeam && (selectedTeam.cover === '' || selectedTeam.cover == null || isImageEdit)" class="image-edit--contianer mt-5 p-5">
                    <vue-dropzone ref="myVueDropzone" id="overviewDropzone" @vdropzone-complete="showSuccess"  @vdropzone-error="uploadError" @vdropzone-success="uploadSuccess" useCustomSlot v-on:vdropzone-sending="sendingEvent" :options="dropzoneOptions">
                      <div class="dropzone-custom-content">
                        <font-awesome-icon icon="cloud-upload-alt" size="lg" class="mb-2"  />
                        <div class="subtitle mb-4">Drag & Drop files here or</div>
                        <span class="drop-fake-btn">Browse Files</span>
                      </div>
                    </vue-dropzone>
                    <v-btn
                      class="mx-2"
                      fab
                      dark
                      small
                      @click="isImageEdit = false"
                      color="#ffc107"
                    >
                      <v-icon dark>mdi-close</v-icon>
                    </v-btn>

                  </div>
                  <div v-if="selectedTeam && (selectedTeam.cover !=='' && selectedTeam.cover != null && !isImageEdit) " class="image-edit--contianer">
                    <v-img :src="imageTemp" width="200"></v-img>

                    <v-btn
                      class="mx-2"
                      fab
                      dark
                      small
                      @click="isImageEdit = true"
                      color="#1976d2"
                    >
                      <v-icon dark>mdi-pencil</v-icon>
                    </v-btn>

                  </div>

                </div>


              </div>
            </v-card-text>
          </v-card>


          <v-divider></v-divider>

          <v-card-actions>

            <v-spacer></v-spacer>
            <v-btn
              dark
              outlined
              color="#22B4A7"
              class="text-capitalize"
              @click="coverDialog = false"
            >
              Cancel
            </v-btn>
          </v-card-actions>
        </v-card>

      </v-dialog>
    </v-container>
    <v-snackbar
      v-model="snackbar"
      bottom="bottom"
      :color="notifyColor"
      :timeout="timeout"
    >
      {{ text }}
      <template v-slot:action="{ attrs }">
        <v-btn

          text
          v-bind="attrs"
          @click="snackbar = false"
        >
          Close
        </v-btn>
      </template>
    </v-snackbar>
  </section>



</template>
<script>


    import {
        mdiAccountMultiplePlusOutline,
        mdiCheckboxMarkedCircleOutline,
        mdiMagnify,
        mdiClipboardTextSearchOutline
    } from '@mdi/js';

    import vue2Dropzone from 'vue2-dropzone'
    import 'vue2-dropzone/dist/vue2Dropzone.min.css'
    export default {
        components: {
            vueDropzone: vue2Dropzone
        },
        data() {
            return {
                currentPage:1,
                itemSort:'created_at',
                serverTotal:0,
                expanded: [],
                singleExpand: false,
                options: {

                },
                loading: true,
                token: document.querySelector('meta[name="api_token"]').getAttribute('content'),
                totalItems: 0,
                headers: [
                    {
                        text: 'ID',
                        align: 'start',
                        value: 'id',
                        width: '10%',
                        sortable: false
                    },
                    {
                        text: 'Tournament Name',
                        align: 'start',
                        value: 'name',
                        width: '40%',
                        sortable: false
                    },
                    {
                        text: 'Description',
                        align: 'start',
                        value: 'description',
                        width: '40%',
                        sortable: false
                    },
                    {
                        text: 'Status',
                        align: 'center',
                        sortable: false,
                        value: 'status',
                        width: '10%'
                    },
                    { text: 'Actions', value: 'actions',  width: '10%', sortable: false },





                ],
                datas: [],


                tournamentaddTemp:this.tournamentadd,
                tournamentID:(this.tournament) ? this.tournament.id : 0,

                dropzoneOptions: {
                    url: '/api/brand/cover/upload',
                    thumbnailWidth: 150,
                    maxFilesize: 4, // MB
                    maxFiles:1,
                    acceptedFiles:'.png,.jpg',
                    headers: {
                        'Authorization': 'Bearer ' + $('meta[name="api_token"]').attr('content'),
                    },
                },
                HTMLcontent:'',
                isImageEdit:false,

                imageTemp:'',
                coverDialog:false,


                selectedTeam:null,
                timeout: 10000,
                text: 'Alert',
                snackbar: false,
                notifyColor: 'success',
                isUpdating: false,
                name:'',
                valid: true,
                addTeam:false,
                teamsTemp:this.teams,
                search: '',

                icons: {
                    addAccount: mdiAccountMultiplePlusOutline,
                    checkbox: mdiCheckboxMarkedCircleOutline,
                    mdiMagnify: mdiMagnify,
                    mdiClipboardTextSearchOutline: mdiClipboardTextSearchOutline
                },
            };
        },
        props: {
            teams:Array,
            tournament:Object,
            tournamentadd:Boolean
        },
        computed: {
            filteredTeams:function()
            {

                var self=this;
                return this.teamsTemp.filter(function(team){
                    return team.name.toLowerCase().indexOf(self.search.toLowerCase())>=0;
                }).sort((a, b) => {
                    if(this.selectedsort === 0){
                        return this.$moment(b.created_at).unix() - this.$moment(a.created_at).unix();
                    }
                    if(this.selectedsort === 1){

                        return this.$moment(a.created_at).unix() - this.$moment(b.created_at).unix();
                    }

                    if(this.selectedsort === 2){
                        if(a.name.toLowerCase() < b.name.toLowerCase()) { return -1; }
                        if(a.name.toLowerCase() > b.name.toLowerCase()) { return 1; }
                        return 0;
                    }
                    if(this.selectedsort === 3){
                        if(b.name.toLowerCase() < a.name.toLowerCase()) { return -1; }
                        if(b.name.toLowerCase() > a.name.toLowerCase()) { return 1; }
                        return 0;
                    }
                })

                //selectedsort

            },


        },
        validations: {



        },
        watch:{

            coverDialog: function(newVal, oldVal) {
                if(newVal){
                    //this.selectedBrand = this.campaign.id;
                    this.imageTemp = this.getCover(this.selectedTeam.cover);
                }else{
                    this.selectedTeam = null;
                    //location.reload();
                }
            }
        },
        created(){
            console.log( this.tournament);


        },
        mounted(){
            this.getAllData();
        },
        methods: {
            refreshTable(){
                this.search = '';
                this.getAllData();
            },
            getAllData(){
                this.getDataFromApi()
                    .then(data => {
                        this.datas = data.items
                        this.totalItems = data.total
                    })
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
                await axios.post('/api/tournament/list',
                    {

                        page:this.currentPage,
                        pagesize:this.options.itemsPerPage,
                        sortBy:this.itemSort,
                        search:this.search,

                        user: this.userTemp,
                        status:JSON.stringify([0,1,2,3,4])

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
            getCover(cover){
                let image = '';
                if(process.env.MIX_APP_ENV === 'development'){
                    if(cover === null || cover === '' || cover === undefined){
                        image = '/images/rectangle-dummy.png';
                    }else{
                        image = cover;
                    }
                }else{
                    //image = cover;
                    if(cover === null || cover === '' || cover === undefined){
                        image = '/images/rectangle-dummy.png';
                    }else{
                        image = '/storage/' + cover;
                    }
                }
                return image;
            },
            createTournament(){
                this.isUpdating = true;
                axios.post('/api/tournament/create', {

                    } ,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + $('meta[name="api_token"]').attr('content'),
                        },
                    }
                ).then(response => {

                    console.log(response.data);

                    this.isUpdating = false;

                    this.tournamentaddTemp = false;

                    this.tournamentID = response.data.data.id;

                    this.text = 'Tournament created!';
                    this.snackbar = true;
                    this.notifyColor = 'success';
                    window.location.reload();




                }).catch(error => {
                    if (error.response.status == 422) {
                        const errorMsgs = '';
                        this.errors = error.response.data.errors;
                        this.isUpdatingApp = false;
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


            openCover(team){
                console.log(team);
                this.selectedTeam = team;
                this.coverDialog = true;
            },
            gotoLocation(id){
                window.location = '/club/' + id
            },




        }
    };
</script>
