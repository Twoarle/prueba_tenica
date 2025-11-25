<template>
  <div id="app">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary" v-if="mostrar_navegacion">
      <div class="container">
        <a class="navbar-brand" href="#">Pokemon Aggregator</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <router-link to="/pokemon" class="nav-link">Pokemon</router-link>
            </li>
            <li class="nav-item">
              <router-link to="/favoritos" class="nav-link">Mis Favoritos</router-link>
            </li>
            <li class="nav-item">
              <button @click="cerrar_sesion" class="btn btn-outline-light btn-sm ms-2">Cerrar Sesion</button>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    
    <router-view />
  </div>
</template>

<script>
export default {
  name: 'App',
  computed: {
    mostrar_navegacion() {
      return this.$route.path !== '/inicio-sesion';
    }
  },
  methods: {
    async cerrar_sesion() {
      try {
        await window.axios.post('/auth/cerrar-sesion');
      } catch (error) {
        console.error(error);
      } finally {
        localStorage.removeItem('token');
        this.$router.push('/inicio-sesion');
      }
    }
  }
};
</script>

<style>
body {
  background-color: #f8f9fa;
}
</style>
