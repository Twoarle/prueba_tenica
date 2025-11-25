<template>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-header bg-primary text-white">
            <ul class="nav nav-tabs card-header-tabs">
              <li class="nav-item">
                <a class="nav-link" :class="{active: modo === 'login'}" @click="modo = 'login'" href="javascript:void(0)">Iniciar Sesion</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" :class="{active: modo === 'registro'}" @click="modo = 'registro'" href="javascript:void(0)">Registrarse</a>
              </li>
            </ul>
          </div>
          <div class="card-body">
            <div v-if="error_mensaje" class="alert alert-danger">{{ error_mensaje }}</div>
            
            <form @submit.prevent="enviar_formulario">
              <div class="mb-3">
                <label class="form-label">Correo Electronico</label>
                <input type="email" v-model="email" class="form-control" required>
              </div>
              
              <div class="mb-3">
                <label class="form-label">Contrasena</label>
                <input type="password" v-model="password" class="form-control" required>
              </div>
              
              <div class="mb-3" v-if="modo === 'registro'">
                <label class="form-label">Confirmar Contrasena</label>
                <input type="password" v-model="password_confirmation" class="form-control" required>
              </div>
              
              <button type="submit" class="btn btn-primary w-100" :disabled="cargando">
                <span v-if="cargando" class="spinner-border spinner-border-sm me-2"></span>
                {{ modo === 'login' ? 'Iniciar Sesion' : 'Registrarse' }}
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'InicioSesion',
  data() {
    return {
      modo: 'login',
      email: '',
      password: '',
      password_confirmation: '',
      error_mensaje: '',
      cargando: false
    };
  },
  methods: {
    async enviar_formulario() {
      this.error_mensaje = '';
      this.cargando = true;
      
      try {
        let response;
        
        if (this.modo === 'login') {
          response = await window.axios.post('/auth/iniciar-sesion', {
            email: this.email,
            password: this.password
          });
        } else {
          response = await window.axios.post('/auth/registrar', {
            email: this.email,
            password: this.password,
            password_confirmation: this.password_confirmation
          });
        }
        
        const token = response.data.token;
        localStorage.setItem('token', token);
        window.axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
        
        this.$router.push('/pokemon');
      } catch (error) {
        if (error.response) {
          this.error_mensaje = error.response.data.error || error.response.data.message || 'Error al procesar la solicitud';
        } else {
          this.error_mensaje = 'Error de conexion';
        }
      } finally {
        this.cargando = false;
      }
    }
  }
};
</script>

<style scoped>
.nav-tabs .nav-link {
  color: rgba(255, 255, 255, 0.7);
  border: none;
}

.nav-tabs .nav-link:hover {
  color: rgba(255, 255, 255, 0.9);
  border: none;
}

.nav-tabs .nav-link.active {
  color: #0d6efd;
  background-color: white;
  border: none;
}
</style>
