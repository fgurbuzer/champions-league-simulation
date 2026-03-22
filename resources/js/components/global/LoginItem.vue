<template>
  <v-container>
    <v-row>
      <v-col cols="12">
        <v-card color="white" max-width="600" flat class="rounded-xl mx-auto mt-10 p-5">
          <template v-slot:progress>
            <v-progress-linear
              absolute
              color="green lighten-3"
              height="4"
              indeterminate
            ></v-progress-linear>
          </template>

          <v-card-title class="d-block text-center font-weight-bolder" style="font-size:32px">Sign in</v-card-title>
          <v-form class="p-3">

            <div class="form-group mb-0 " :class="{ 'form-group--error': $v.email.$error }">


              <div class="control col-12">
                <v-text-field

                  v-model="email"
                  :error-messages="emailErrors"
                  @input="$v.email.$touch()"
                  @blur="$v.email.$touch()"
                  label="Enter your e-mail "
                  id="email"
                  type="email"
                  name="email"
                  height="50"
                  required
                  outlined
                  flat
                  hide-details
                  color="#00B4A7"
                  class="rounded-lg"
                  background-color="rgb(255,255,255)"

                ></v-text-field>

                <div class="alert alert-danger" v-if="errors && errors.email">
                  {{ errors.email[0] }}
                </div>

              </div>
            </div>
            <div class="form-group mb-0 " :class="{ 'form-group--error': $v.password.$error }">

              <div class="control col-12">
                <v-text-field
                  :error-messages="passErrors"
                  @input="$v.password.$touch()"
                  @blur="$v.password.$touch()"
                  v-model="password"
                  label="Enter your password"
                  id="password"
                  :type="show4 ? 'text' : 'password'"
                  name="password"
                  height="50"
                  class="rounded-lg"
                  outlined
                  required
                  flat
                  hide-details
                  :append-icon="show4 ? 'mdi-eye' : 'mdi-eye-off'"
                  @click:append="show4 = !show4"
                  color="#00B4A7"
                  background-color="rgb(255,255,255)"
                ></v-text-field>

                <div class="alert alert-danger" v-if="errors && errors.password">
                  {{ errors.password[0] }}
                </div>

              </div>
            </div>

            <v-card-actions class="pb-0 pt-0">

              <v-spacer></v-spacer>
              <v-btn text href="/password/reset" color="#00B4A7"  height="50" class="text-capitalize font-weight-bolder text-decoration-underline">Forgot password?</v-btn>
            </v-card-actions>
            <v-card-actions class="pb-0 pt-0">
              <v-checkbox
                v-model="checkbox"
                color="#00B4A7"
                label="Remember me"
                hide-details
              ></v-checkbox>

            <v-spacer></v-spacer>
            </v-card-actions>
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
            <v-card-actions class="pt-0">
              <v-btn  @click="login" :dark="!$v.$invalid" :loading="isUpdating" :disabled="$v.$invalid" depressed height="50" color="#00B4A7" class="text-capitalize font-weight-bold mt-3"  block>Sign in</v-btn>
            </v-card-actions>



          </v-form>



        </v-card>



      </v-col>
    </v-row>
  </v-container>



</template>
<script>

    import {
        mdiMagnify,
        mdiBellOutline,
        mdiClose,
        mdiEmail,
        mdiLock,
        mdiMenu

    } from '@mdi/js';
    import { validationMixin } from 'vuelidate'
    import { required, maxLength,minLength, email } from 'vuelidate/lib/validators'
    import * as easings from 'vuetify/lib/services/goto/easing-patterns'

    export default {

        data() {

            return {
                duration: 300,
                offset: 150,
                easing: 'easeInOutCubic',

                timeout: 10000,
                text: 'Alert',
                snackbar: false,
                notifyColor: 'success',

                show4: false,
                checkbox:false,

                isUpdating:false,
                dialog:false,
                drawer: false,
                password:'',
                email:'',
                valid: false,
                fields: {
                },
                errors: {},


                routeText: window.location.pathname,

                icons:{
                    mdiMagnify: mdiMagnify,
                    mdiBellOutline: mdiBellOutline,
                    mdiClose: mdiClose,
                    mdiEmail: mdiEmail,
                    mdiLock: mdiLock,
                    mdiMenu: mdiMenu
                }


            };
        },
        mixins: [validationMixin],
        validations: {
            email: {
                required(val){
                    this.fields.email = val;
                    return val
                },
                email
            },
            password: {
                required(val){
                    this.fields.password = val;
                    return val
                },
                minLength: minLength(4)
            },

        },

        props: {



        },
        computed:{
            emailErrors(){
                const errors = []
                if (!this.$v.email.$dirty) return errors
                !this.$v.email.email && errors.push('E-mail must be valid')
                !this.$v.email.required && errors.push('Field is required.')
                return errors
            },
            passErrors(){
                const errors = []
                if (!this.$v.password.$dirty) return errors
                !this.$v.password.required && errors.push('Field is required.')
                !this.$v.password.minLength && errors.push('Password must minimum 4 letters')
                return errors
            },

            options () {
                return {
                    duration: this.duration,
                    offset: this.offset,
                    easing: this.easing,
                }
            },
        },
        created(){

        },
        methods: {
            gotoSection(target,options){
                this.$vuetify.goTo(target, options)
            },
            login: function(){

                this.isUpdating = true;


                this.$v.email.$touch()
                this.$v.password.$touch()

                if (!this.$v.email.$invalid && !this.$v.password.$invalid) {
                    axios.post('/secure/signin',
                        this.fields ,
                    ).then(response => {
                        console.log(response);
                        window.location.reload()
                        // console.log(this.models);

                    }).catch(error => {
                        this.isUpdating = false;
                        console.log(error.response);
                        if (error.response.status == 401) {
                            this.isUpdating = false;

                            this.notifyColor= 'error';
                            this.snackbar = true;
                            this.text = error.response.data.error;


                        }
                        console.log(error);

                    });
                } else {
                    this.isUpdating = false;
                }



            },

            logout(){
                event.preventDefault();
                document.getElementById('logout-form').submit();
            }


        }
    };
</script>
