<template>
  <v-dialog
    v-model="coverDialog"
    width="900"
  >

    <template v-slot:activator="{ on, attrs }">
      <v-btn
        v-bind="attrs"
        v-on="on"
        absolute
        right  icon
        x-small style="top:15px">
        <v-icon>mdi-pencil</v-icon>
      </v-btn>

    </template>

    <v-card class="module-configuration-container">
      <v-toolbar color="#22B4A7">
        <div class="text-white"><v-icon color="white" left>mdi-image</v-icon> <strong class="mr-2">{{brandplan.name}} </strong> Cover Image</div>
        <v-spacer></v-spacer>
        <v-btn
          icon
          dark
          @click="coverDialog = false"
        >
          <v-icon>mdi-close</v-icon>
        </v-btn>

      </v-toolbar>


      <v-card flat class="profile-modal-container">
        <v-card-text class=" profile-cont">
          <div class="row">

            <div class="col-12 text-center">
              <v-divider></v-divider>
              <div class="profile-subtitle ml-5 text-left">Brand Plan Cover Image</div>
              <div v-if="brandplan && (brandplan.cover_path === '' || brandplan.cover_path == null || isImageEdit)" class="image-edit--contianer mt-5 p-5">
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
              <div v-if="brandplan && (brandplan.cover_path !=='' && brandplan.cover_path != null && !isImageEdit) " class="image-edit--contianer">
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
        <v-btn
          color="red"
          class="text-capitalize"
          text
          @click="coverDialog = false"
        >
          Cancel
        </v-btn>
        <v-spacer></v-spacer>

      </v-card-actions>
    </v-card>
  </v-dialog>
</template>
<script>
    import vue2Dropzone from 'vue2-dropzone'
    import 'vue2-dropzone/dist/vue2Dropzone.min.css'

    export default {

        data() {
            return {
                dropzoneOptions: {
                    url: '/api/brandcampaign/cover/upload',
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
                brandplanId: 0,
                imageTemp:'',
                coverDialog:false,

            };
        },
        components: {
            vueDropzone: vue2Dropzone
        },
        props: {
            brandplan:Object

        },
        mounted() {
            console.log('process.env.MIX_APP_ENV::');
            console.log(process.env.MIX_APP_ENV);
        },
        watch:{

            coverDialog: function(newVal, oldVal) {
                if(newVal){
                    this.brandplanId = this.brandplan.id;
                    this.imageTemp = this.getCover(this.brandplan.cover_path);
                }else{
                    this.brandplanId = 0;
                    //location.reload();
                }
            }
        },
        methods: {
            getCover(cover){
                let image = '';
                if(process.env.MIX_APP_ENV === 'development'){
                    if(cover === null || cover === ''){
                        image = '/images/workgroup_bg.png';
                    }else{
                        image = '/storage/' + cover;
                    }
                }else{
                    image = cover;
                }
                return image;
            },
            sendingEvent (file, xhr, formData) {
                formData.append('brandplan_id', this.brandplan.id);
                formData.append('current_image', this.brandplan.cover_path);
            },
            uploadSuccess (data){
                console.log(JSON.parse(data.xhr.response));
                const datatemp = JSON.parse(data.xhr.response);
                this.imageTemp = this.getCover(datatemp.path);
                console.log(this.imageTemp);
                this.brandplan.cover_path = this.imageTemp;
                this.$refs.myVueDropzone.removeAllFiles();
                this.isImageEdit = false;

            },
            uploadError(data, message){
                this.$refs.myVueDropzone.removeAllFiles();
                if(!data.accepted){
                    this.$toast.open({
                        message: message,
                        type: 'error',
                        position: 'top-right',
                        dismissible: true,
                        // all other options may go here
                    });
                }
            },
            showSuccess(data){

                if(data.status === 'error' && data.accepted){
                    this.$toast.open({
                        message: JSON.parse(data.xhr.response).message,
                        type: 'error',
                        position: 'top-right',
                        dismissible: true,
                        // all other options may go here
                    });
                }

            }



        }
    };
</script>
