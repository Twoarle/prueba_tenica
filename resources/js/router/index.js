import { createRouter, createWebHistory } from 'vue-router';
import InicioSesion from '../components/InicioSesion.vue';
import ListaPokemon from '../components/ListaPokemon.vue';
import MisFavoritos from '../components/MisFavoritos.vue';

const routes = [
    {
        path: '/',
        redirect: '/pokemon'
    },
    {
        path: '/inicio-sesion',
        name: 'InicioSesion',
        component: InicioSesion,
        meta: { requiere_invitado: true }
    },
    {
        path: '/pokemon',
        name: 'Pokemon',
        component: ListaPokemon,
        meta: { requiere_auth: true }
    },
    {
        path: '/favoritos',
        name: 'Favoritos',
        component: MisFavoritos,
        meta: { requiere_auth: true }
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

router.beforeEach((to, from, next) => {
    const token = localStorage.getItem('token');

    if (to.meta.requiere_auth && !token) {
        next('/inicio-sesion');
    } else if (to.meta.requiere_invitado && token) {
        next('/pokemon');
    } else {
        next();
    }
});

export default router;
