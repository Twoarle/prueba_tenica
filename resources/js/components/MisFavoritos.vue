<template>
  <div class="container mt-4">
    <h2 class="mb-4">Mis Favoritos</h2>
    
    <div v-if="cargando" class="text-center">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Cargando...</span>
      </div>
    </div>
    
    <div v-if="!cargando && favoritos.length === 0" class="alert alert-info">
      <h4>No has agregado favoritos</h4>
      <p>Ve a la lista de Pokemon y agrega tus favoritos.</p>
      <router-link to="/pokemon" class="btn btn-primary">Ver Pokemon</router-link>
    </div>
    
    <div class="row" v-if="!cargando && favoritos.length > 0">
      <div class="col-md-3 col-sm-6 mb-4" v-for="favorito in favoritos" :key="favorito.id">
        <div class="card h-100 shadow-sm">
          <img :src="favorito.datos.sprite_frontal" class="card-img-top p-3" :alt="favorito.nombre" style="height: 150px; object-fit: contain;">
          <div class="card-body">
            <h5 class="card-title text-capitalize">{{ favorito.nombre }}</h5>
            <div class="mb-2">
              <span v-for="tipo in favorito.datos.tipos" :key="tipo" class="badge bg-secondary me-1">{{ tipo }}</span>
            </div>
            <p class="card-text small">
              <strong>Altura:</strong> {{ favorito.datos.altura }} | <strong>Peso:</strong> {{ favorito.datos.peso }}
            </p>
          </div>
          <div class="card-footer bg-white border-top-0">
            <button @click="eliminar_favorito(favorito)" class="btn btn-sm btn-danger w-100">
              Quitar de Favoritos
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'MisFavoritos',
  data() {
    return {
      favoritos: [],
      cargando: false
    };
  },
  mounted() {
    this.cargar_favoritos();
  },
  methods: {
    async cargar_favoritos() {
      this.cargando = true;
      
      try {
        const response = await window.axios.get('/favoritos');
        this.favoritos = response.data.favoritos;
      } catch (error) {
        console.error('Error al cargar favoritos:', error);
      } finally {
        this.cargando = false;
      }
    },
    async eliminar_favorito(favorito) {
      if (!confirm(`Seguro que quieres eliminar a ${favorito.nombre} de tus favoritos?`)) {
        return;
      }
      
      try {
        await window.axios.delete(`/favoritos/${favorito.id_externo}`);
        this.favoritos = this.favoritos.filter(f => f.id !== favorito.id);
      } catch (error) {
        console.error('Error al eliminar favorito:', error);
        alert('Error al eliminar favorito');
      }
    }
  }
};
</script>
