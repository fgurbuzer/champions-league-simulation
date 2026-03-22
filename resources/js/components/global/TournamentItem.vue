<template>
  <section>

    <v-container class="p-0 ">
      <v-toolbar flat class="mt-10 mb-4" color="transparent">
        <v-toolbar-title class="main-page-title">
          Fixture
        </v-toolbar-title>
        <v-spacer></v-spacer>
        <v-btn text href="/dashboard" class="text-capitalize">
          <v-icon left>mdi-arrow-left</v-icon> Main page
        </v-btn>
      </v-toolbar>
      <v-row class="pl-3">

        <v-col cols="12" md="4" v-for="(week, index) in fixture">

          <v-card height="220px">
            <v-card-title class="white--text "
                          :class="(week.games[0].played && week.games[1].played) ? 'success' : 'blue'">
              <span class="text-h5">Week {{index + 1}}</span>

              <v-spacer></v-spacer>
            </v-card-title>

            <v-card-text>
              <v-list>
                <template v-for="(game, i) in week.games">
                  <v-list-item>

                    <v-list-item-content>
                      <v-list-item-title class="d-flex justify-content-between align-items-center">
                        <div v-if="game.played">
                          <v-btn @click="editGame(game)"  color="lime darken-1" absolute left style="left:-10px;top:7px" icon>
                            <v-icon >mdi-circle-edit-outline</v-icon>
                          </v-btn>
                        </div>
                        <div>{{game.home_team.name}}</div>
                        <div class="d-flex justify-content-between align-items-center">
                          <div class="mr-2 font-weight-bold" v-if="game.played">{{game.home_goals}}</div>
                          <div> - </div>
                          <div class="ml-2 font-weight-bold" v-if="game.played">{{game.away_goals}}</div>
                        </div>

                        <div>{{game.away_team.name}}</div>
                      </v-list-item-title>
                    </v-list-item-content>

                  </v-list-item>
                  <v-divider
                    v-if="i < week.games.length - 1"
                    :key="i"
                  ></v-divider>
                </template>

              </v-list>
            </v-card-text>
          </v-card>



        </v-col>
        <v-col cols="12" >

          <v-btn x-large  :href="'/tournament/simulate/' + fixture[0].tournament_id"  class="text-capitalize" depressed color="info">
            Start Simulation <v-icon right>mdi-play</v-icon>
          </v-btn>
        </v-col>
      </v-row>




    </v-container>
    <v-dialog
      v-model="gameDialog"
      width="900"
      overlay-color="rgb(178, 195, 208)"
      overlay-opacity="100"
      transition="dialog-bottom-transition"
    >



      <v-card class="module-configuration-container ">
        <v-toolbar flat color="#F5F5F8">

          <div class=" text-shi-color-secondary">  Edit Game</div>
          <v-spacer></v-spacer>
          <v-btn

            icon
            color="#4B5D6E"

            @click="gameDialog = false"
          >
            <v-icon>mdi-close-circle-outline</v-icon>
          </v-btn>

        </v-toolbar>


        <v-card flat class="profile-modal-container">
          <v-card-text class=" profile-cont" v-if="selectedGame">
            <v-list-item>

              <v-list-item-content>
                <v-list-item-title class="d-flex justify-content-between align-items-center">

                  <div>{{selectedGame.home_team.name}}</div>
                  <div style="max-width:100px" >
                    <v-text-field
                      v-model="homeScore"
                      type="number"
                      name="homeScore"
                      id="homeScore"
                      :error-messages="homeErrors"
                      @input="$v.homeScore.$touch()"
                      @blur="$v.homeScore.$touch()"
                      label="Goal"
                      placeholder="Goal"
                      background-color="#F5F5F8"
                      filled
                      height="40"

                      flat
                      dense
                    ></v-text-field>
                  </div>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="mr-2 font-weight-bold" v-if="selectedGame.played">{{selectedGame.home_goals}}</div>
                    <div> - </div>
                    <div class="ml-2 font-weight-bold" v-if="selectedGame.played">{{selectedGame.away_goals}}</div>
                  </div>
                  <div style="max-width:100px" >
                    <v-text-field
                      v-model="awayScore"
                      type="number"
                      name="awayScore"
                      id="awayScore"
                      :error-messages="awayErrors"
                      @input="$v.awayScore.$touch()"
                      @blur="$v.awayScore.$touch()"
                      label="Goal"
                      placeholder="Goal"
                      background-color="#F5F5F8"
                      filled
                      height="40"

                      flat
                      dense
                    ></v-text-field>
                  </div>
                  <div>{{selectedGame.away_team.name}}</div>
                </v-list-item-title>
              </v-list-item-content>

            </v-list-item>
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
            @click="submitChange"
          >
            Submit
          </v-btn>
          <v-btn
            dark
            outlined
            color="#22B4A7"
            class="text-capitalize"
            @click="gameDialog = false"
          >
            Cancel
          </v-btn>
        </v-card-actions>
      </v-card>

    </v-dialog>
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

    import Vuelidate from 'vuelidate'
    import { required, minValue, maxValue } from 'vuelidate/lib/validators'

    Vue.use(Vuelidate)


    export default {
        components: {

        },
        data() {
            return {
                min:0,
                max:10,

                gameDialog:false,
                selectedGame:null,
                homeScore:null,
                awayScore:null,
                gameResult:{
                    homeScore:0,
                    awayScore:0,
                },

                timeout: 10000,
                text: 'Alert',
                snackbar: false,
                notifyColor: 'success',


                icons: {
                    addAccount: mdiAccountMultiplePlusOutline,
                    checkbox: mdiCheckboxMarkedCircleOutline,
                    mdiMagnify: mdiMagnify,
                    mdiClipboardTextSearchOutline: mdiClipboardTextSearchOutline
                },
            };
        },
        props: {
            fixture:Array,
        },
        computed: {
            homeErrors(){
                const errors = []
                if (!this.$v.homeScore.$dirty) return errors
                !this.$v.homeScore.minValue && errors.push('Min value 0.')
                !this.$v.homeScore.maxValue && errors.push('Max value 10.')
                !this.$v.homeScore.required && errors.push('Field is required.')
                return errors
            },
            awayErrors(){
                const errors = []
                if (!this.$v.awayScore.$dirty) return errors
                !this.$v.awayScore.minValue && errors.push('Min value 0.')
                !this.$v.awayScore.maxValue && errors.push('Max value 10.')
                !this.$v.awayScore.required && errors.push('Field is required.')
                return errors
            },


        },
        validations: {

            homeScore: {
                required(val) {
                    this.gameResult.homeScore = val
                    return val;
                },
                minValue: minValue(0),
                maxValue: maxValue(10)
            },

            awayScore:{
                required(val) {
                    this.gameResult.awayScore = val;
                    return val;
                },
                minValue: minValue(0),
                maxValue: maxValue(10)
            },

        },
        watch:{

            gameDialog: function(newVal, oldVal) {
                if(newVal){


                }else{
                    this.selectedGame = null;
                    //location.reload();
                }
            }
        },
        created(){



        },
        mounted(){
            console.log(this.fixture);
        },
        methods: {

            editGame(game){
                this.gameDialog = true;
                this.selectedGame = game;
            },
            submitChange(){
                this.isUpdating = true;

                this.$v.homeScore.$touch();
                this.$v.awayScore.$touch();

                if (!this.$v.homeScore.$invalid &&
                    !this.$v.awayScore.$invalid
                ){
                    this.changeGame();
                }else{
                    this.isUpdating = false;

                }
            },
            changeGame(){
                this.isUpdating = true;
                axios.post('/api/game/edit', {
                        game: this.selectedGame,
                        goals:this.gameResult
                    } ,
                    {
                        headers: {
                            'Authorization': 'Bearer ' + $('meta[name="api_token"]').attr('content'),
                        },
                    }
                ).then(response => {

                    console.log(response.data);

                    this.isUpdating = false;

                    this.text = response.data.msg;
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
            }








        }
    };
</script>
