import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'

const routes = [
  {
    path: '/',
    name: 'home',
    component: HomeView
  },
  {
    path: '/about',
    name: 'about',
    // route level code-splitting
    // this generates a separate chunk (about.[hash].js) for this route
    // which is lazy-loaded when the route is visited.
    component: () => import(/* webpackChunkName: "about" */ '../views/AboutView.vue')
  },
  {
    path: '/employee',
    name: 'employee',
    component: () => import( '../views/Employee.vue')
  },
   {
    path: '/add_employee',
    name: 'add_employee',
    component: () => import( '../views/Add_employee.vue')
  },
    {
    path: '/show_employee',
    name: 'show_employee',
    component: () => import( '../views/Show_employee.vue')
  }
]

const router = createRouter({
  history: createWebHistory(process.env.BASE_URL),
  routes
})

export default router
