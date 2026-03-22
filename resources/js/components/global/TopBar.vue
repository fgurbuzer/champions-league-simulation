<template>
  <div>
    <v-app-bar
      color="white"
      elevation="0"


    >
      <v-container class="d-flex align-items-center justify-content-between">
        <a href="/dashboard" >
          <v-img  :src="asset('images/website-logo.svg')"  width="100" ></v-img>
        </a>


        <div class="d-flex align-items-center">
          <v-list style="width: 200px">
            <v-list-item >
              <v-avatar
                color="#00B4A7"
                size="36"
              >
                <v-img v-if="userinfo.profile !== null" :src="asset('storage/' + userinfo.profile)"></v-img>

              </v-avatar>
              <div class="font-weight-bold text-left ml-3 " style="line-height:1" >
                <span class="peers-text">{{ user.name }} {{ user.surname }}</span><br>
                <small  class="text-muted">{{role_name}}</small>
              </div>
            </v-list-item>

          </v-list>
          <v-btn icon    @click="logout"><v-icon color="grey">mdi-logout</v-icon></v-btn>
        </div>

        <!--<v-btn
          fab
          v-if="$vuetify.breakpoint.mdAndDown"
          @click.stop="openDrawer"

        >
          <v-icon color="#C3BFD8">mdi-menu</v-icon>

        </v-btn>-->
        <!-- <v-btn @click.stop="mini = !mini" dark text><v-icon v-if="!mini">mdi-menu-left</v-icon><v-icon>mdi-menu</v-icon><v-icon  v-if="!drawer">mdi-menu-right</v-icon></v-btn>-->
      </v-container>

    </v-app-bar>
  </div>
</template>
<script>

    import {
        mdiMagnify,
        mdiBellOutline

    } from '@mdi/js';
    export default {

        data() {
            return {

              routeText: window.location.pathname,
                role_name: '',
                icons:{
                    mdiMagnify: mdiMagnify,
                    mdiBellOutline: mdiBellOutline
                }


            };
        },
        props: {
            user:Object,
            role:String,
            userinfo:Object,
            tokenvalid:String,

        },
      created(){
          console.log('this.role');
          console.log(this.role);
          this.setRoleName(this.role);
      },
        methods: {
            logout(){
                event.preventDefault();
                document.getElementById('logout-form').submit();
            },
            setRoleName(role){
                switch (role) {
                    case 'super-admin':
                        this.role_name = 'Administrator';
                        break;
                    case 'normal-user':
                        this.role_name = 'User';
                        break;
                    case 'instructor':
                        this.role_name = 'Expert';
                        break;
                    case 'admin':
                        this.role_name = 'Admin';
                        break;

                }
            },


        }
    };
</script>
