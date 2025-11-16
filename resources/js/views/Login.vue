<template>
  <div class="d-flex align-items-center justify-content-center min-vh-100 bg-light">
    <div class="col-11 col-sm-8 col-md-6 col-lg-4">
      <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-4 p-sm-5">
          <h2 class="card-title text-center mb-4 fw-bold">Logowanie Pacjenta</h2>
          <form @submit.prevent="handleLogin">
            <div class="mb-3">
              <label for="login" class="form-label">Login (ImięNazwisko):</label>
              <input type="text" v-model="login" id="login" required class="form-control form-control-lg">
            </div>
            <div class="mb-4">
              <label for="password" class="form-label">Hasło (Data urodzenia YYYY-MM-DD):</label>
              <input type="password" v-model="password" id="password" required class="form-control form-control-lg">
            </div>
            
            <p v-if="error" class="text-center text-danger mb-3">{{ error }}</p>

            <div class="d-grid">
              <button type="submit" :disabled="loading" class="btn btn-primary btn-lg fw-bold">
                <span v-if="!loading">Zaloguj</span>
                <span v-else>Logowanie...</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const login = ref('');
const password = ref('');
const error = ref(null);
const loading = ref(false);
const router = useRouter();

const handleLogin = async () => {
  error.value = null;
  loading.value = true;
  try {
    const response = await axios.post('/api/login', {
      login: login.value,
      password: password.value,
    });
    localStorage.setItem('token', response.data.access_token);
    router.push('/');
  } catch (e) {
    error.value = 'Nieprawidłowy login lub hasło.';
  } finally {
    loading.value = false;
  }
};
</script>