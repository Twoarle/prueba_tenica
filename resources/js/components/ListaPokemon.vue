<template>
  <div class="container mt-4">
    <h2 class="mb-4">Lista de Pokemon</h2>
    
    <div v-if="cargando" class="text-center">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Cargando...</span>
      </div>
    </div>
    
    <div v-if="error_mensaje" class="alert alert-danger">{{ error_mensaje }}</div>
    
    <div class="row" v-if="!cargando">
      <div class="col-md-3 col-sm-6 mb-4" v-for="pokemon in pokemon_lista" :key="pokemon.id">
        <div class="card h-100 shadow-sm">
          <img :src="pokemon.sprite_frontal" class="card-img-top p-3" :alt="pokemon.nombre" style="height: 150px; object-fit: contain;">
          <div class="card-body">
            <h5 class="card-title text-capitalize">{{ pokemon.nombre }}</h5>
            <div class="mb-2">
              <span v-for="tipo in pokemon.tipos" :key="tipo" class="badge bg-secondary me-1">{{ tipo }}</span>
            </div>
            <p class="card-text small">
              <strong>Altura:</strong> {{ pokemon.altura }} | <strong>Peso:</strong> {{ pokemon.peso }}
            </p>
          </div>
          <div class="card-footer bg-white border-top-0">
            <button @click="alternar_favorito(pokemon)" class="btn btn-sm w-100" :class="es_favorito(pokemon.id) ? 'btn-warning' : 'btn-outline-warning'">
              <span v-if="es_favorito(pokemon.id)">★ Favorito</span>
              <span v-else>☆ Agregar a Favoritos</span>
            </button>
          </div>
        </div>
      </div>
    </div>
    
    <nav v-if="!cargando && total_paginas > 1" class="mt-4">
      <ul class="pagination justify-content-center">
        <li class="page-item" :class="{disabled: pagina_actual === 1}">
          <a class="page-link" href="javascript:void(0)" @click="cambiar_pagina(pagina_actual - 1)">Anterior</a>
        </li>
        <li class="page-item" v-for="n in paginas_visibles" :key="n" :class="{active: n === pagina_actual}">
          <a class="page-link" href="javascript:void(0)" @click="cambiar_pagina(n)">{{ n }}</a>
        </li>
        <li class="page-item" :class="{disabled: pagina_actual === total_paginas}">
          <a class="page-link" href="javascript:void(0)" @click="cambiar_pagina(pagina_actual + 1)">Siguiente</a>
        </li>
      </ul>
    </nav>
  </div>
</template>

<script>
export default {
  name: 'ListaPokemon',
  data() {
    return {
      pokemon_lista: [],
      favoritos_ids: new Set(),
      pagina_actual: 1,
      total_paginas: 1,
      limite: 20,
      cargando: false,
      error_mensaje: ''
    };
  },
  computed: {
    paginas_visibles() {
      const paginas = [];
      const inicio = Math.max(1, this.pagina_actual - 2);
      const fin = Math.min(this.total_paginas, this.pagina_actual + 2);
      
      for (let i = inicio; i <= fin; i++) {
        paginas.push(i);
      }
      return paginas;
    }
  },
  mounted() {
    this.cargar_pokemon();
    this.cargar_favoritos();
  },
  methods: {
    async cargar_pokemon() {
      this.cargando = true;
      this.error_mensaje = '';
      
      try {
        const response = await window.axios.get(`/pokemon?pagina=${this.pagina_actual}&limite=${this.limite}`);
        this.pokemon_lista = response.data.datos;
        this.total_paginas = response.data.total_paginas;
      } catch (error) {
        this.error_mensaje = 'Error al cargar pokemon';
        console.error(error);
      } finally {
        this.cargando = false;
      }
    },
    async cargar_favoritos() {
      try {
        const response = await window.axios.get('/favoritos');
        this.favoritos_ids = new Set(response.data.favoritos.map(f => f.id_externo));
      } catch (error) {
        console.error('Error al cargar favoritos:', error);
      }
    },
    es_favorito(id) {
      return this.favoritos_ids.has(String(id));
    },
    async alternar_favorito(pokemon) {
      try {
        const response = await window.axios.post('/favoritos/editar', {
          id_externo: String(pokemon.id),
          tipo: 'pokemon',
          nombre: pokemon.nombre,
          datos: pokemon
        });
        
        if (response.data.accion === 'agregado') {
          this.favoritos_ids.add(String(pokemon.id));
        } else {
          this.favoritos_ids.delete(String(pokemon.id));
        }
      } catch (error) {
        console.error('Error al alternar favorito:', error);
        alert('Error al actualizar favorito');
      }
    },
    cambiar_pagina(pagina) {
      if (pagina < 1 || pagina > this.total_paginas || pagina === this.pagina_actual) {
        return;
      }
      this.pagina_actual = pagina;
      this.cargar_pokemon();
      window.scrollTo(0, 0);
    }
  }
};
</script>
