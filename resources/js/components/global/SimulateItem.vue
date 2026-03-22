<template>
  <section>

    <v-container class="p-0 ">
      <v-toolbar flat class="mt-10 mb-4" color="transparent">
        <v-toolbar-title class="main-page-title">
          Simulation
        </v-toolbar-title>
        <v-spacer></v-spacer>
        <v-btn text :href="'/tournament/' + table[0].tournament_id" class="text-capitalize">
          <v-icon left>mdi-arrow-left</v-icon> Fixture
        </v-btn>
      </v-toolbar>
      <v-row class="pl-3">

        <v-col cols="12"  >
          <v-simple-table>
            <template v-slot:default>
              <thead  style="background-color: #2196f3;">
              <tr>
                <th class="text-left text-white">
                  Team Name
                </th>
                <th class="text-left text-white">
                  P
                </th>
                <th class="text-left text-white">
                  W
                </th>
                <th class="text-left text-white">
                  D
                </th>
                <th class="text-left text-white">
                  L
                </th>
                <th class="text-left text-white">
                  GD
                </th>
              </tr>
              </thead>
              <tbody>
              <tr
                v-for="club in table"
                :key="club.name"
              >
                <td>{{ club.club.name }}</td>
                <td>{{ club.points }}</td>
                <td>{{ club.won }}</td>
                <td>{{ club.draw }}</td>
                <td>{{ club.lost }}</td>
                <td>{{ club.conceded }}</td>
              </tr>
              </tbody>
            </template>
          </v-simple-table>
        </v-col>
        <v-col cols="12" md="6" v-if="fixture">
          <v-card flat height="250px">
            <v-card-title class="blue white--text">
              <span class="text-h5">Week {{fixture.week}}</span>

              <v-spacer></v-spacer>
            </v-card-title>

            <v-card-text>
              <v-list>
                <template v-for="(game, i) in fixture.games">
                  <v-list-item>

                    <v-list-item-content>
                      <v-list-item-title class="d-flex justify-content-between align-items-center">
                        <div>{{game.home_team.name}}</div>
                        <div>-</div>
                        <div>{{game.away_team.name}}</div>
                      </v-list-item-title>
                    </v-list-item-content>

                  </v-list-item>
                  <v-divider
                    v-if="i < fixture.games.length - 1"
                    :key="i"
                  ></v-divider>
                </template>

              </v-list>
            </v-card-text>
          </v-card>
        </v-col>
        <v-col cols="12" md="6" >
          <v-simple-table height="250">
            <template v-slot:default>
              <thead  style="background-color: #2196f3;">
              <tr>
                <th class="text-left text-white">
                  Championship Predictions
                </th>
                <th class="text-left text-white">
                  %
                </th>


              </tr>
              </thead>
              <tbody>
              <tr
                v-for="(score,club) in probabilities"
                :key="club"
              >
                <td>{{ club }}</td>
                <td>{{ score }}%</td>

              </tr>
              </tbody>
            </template>
          </v-simple-table>
        </v-col>
        <v-col cols="12" class="d-flex justify-content-between mt-5">

          <v-btn x-large v-if="fixture" :loading="isUpdating" @click="simulateTournament" class="text-capitalize" depressed color="success">
            Play All Weeks <v-icon right>mdi-arrow-right</v-icon>
          </v-btn>
          <v-btn x-large v-if="fixture" :loading="isUpdating" @click="simulateWeek"  class="text-capitalize" depressed color="info">
            Play Next Week <v-icon right>mdi-arrow-right</v-icon>
          </v-btn>
          <v-btn x-large v-if="!fixture" :loading="isUpdating" @click="createTournament" class="text-capitalize" depressed color="success">
            Start new Tournament <v-icon right>mdi-arrow-right</v-icon>
          </v-btn>
        </v-col>
      </v-row>




    </v-container>
  </section>



</template>
<script>


    import {
        mdiAccountMultiplePlusOutline,
        mdiCheckboxMarkedCircleOutline,
        mdiMagnify,
        mdiClipboardTextSearchOutline
    } from '@mdi/js';


    export default {
        components: {

        },
        data() {
            return {
                isUpdating: false,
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
            fixture:Object,
            table:Array,
            probabilities:Object
        },
        computed: {



        },
        validations: {



        },
        watch:{


        },
        created(){

            console.log(this.probabilities);

        },
        mounted(){

        },
        methods: {
            simulateTournament(){
                this.isUpdating = true;
                axios.post('/api/game/simulate/allweeks', {
                        tournament: this.fixture.tournament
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
            },
            simulateWeek(){
                this.isUpdating = true;
                axios.post('/api/game/simulate/week', {
                        tournament: this.fixture.tournament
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





                    this.text = 'Tournament created!';
                    this.snackbar = true;
                    this.notifyColor = 'success';
                    //window.location.reload();
                    window.location = '/tournament/' + response.data.data.id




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








        }
    };
</script>
