
import { createRouter, createWebHistory } from 'vue-router'

import Dashboard from '@/pages/Dashboard.vue'
import Homepage from '@/pages/Homepage.vue'
import Loginpage from '@/pages/Loginpage.vue'
import MovieDetails from '@/pages/MovieDetails.vue'
import Registerpage from '@/pages/Registerpage.vue'
import SeatSelection from '@/pages/SeatSelection.vue'
import ShowtimeBooking from '@/pages/ShowtimeBooking.vue'

const routes = [
  { path: '/', name: 'Homepage', component: Homepage },
  { path: '/movies', name: 'MovieDetails', component: MovieDetails },
  { path: '/ShowtimeBooking', name: 'ShowtimeBooking', component: ShowtimeBooking },
  { path: '/Registerpage', name: 'Registerpage', component: Registerpage },  
  { path: '/Loginpage', name: 'Loginpage', component: Loginpage },
  { path: '/Dashboard', name: 'Dashboard', component: Dashboard },
  { 
    path: '/seats/:cinema/:date/:time/:hall', 
    name: 'SeatSelection',  
    component: SeatSelection,
    props: true 
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router
