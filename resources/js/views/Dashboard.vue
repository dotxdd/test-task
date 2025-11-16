<template>
  <div class="bg-light min-vh-100 py-3 py-md-5">
    <div class="container">
      <div v-if="loading" class="text-center text-muted">Ładowanie danych...</div>
      <div v-if="error" class="alert alert-danger">{{ error }}</div>
      
      <div v-if="patientData">
        <!-- Nagłówek -->
        <header class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom">
          <h1 class="h2 fw-bold text-dark">Panel Pacjenta</h1>
          <button @click="logout" class="btn btn-danger">Wyloguj</button>
        </header>
        
        <!-- Karta z Danymi Pacjenta -->
        <section class="card shadow-sm mb-5">
          <div class="card-header bg-white py-3">
            <h2 class="h5 mb-0 fw-semibold">Dane Pacjenta</h2>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 col-lg-3 mb-2 mb-lg-0"><strong class="me-2">Imię:</strong>{{ patientData.patient.name }}</div>
              <div class="col-md-6 col-lg-3 mb-2 mb-lg-0"><strong class="me-2">Nazwisko:</strong>{{ patientData.patient.surname }}</div>
              <div class="col-md-6 col-lg-3 mb-2 mb-lg-0"><strong class="me-2">Płeć:</strong>{{ patientData.patient.sex }}</div>
              <div class="col-md-6 col-lg-3 mb-2 mb-lg-0"><strong class="me-2">Data urodzenia:</strong>{{ patientData.patient.birthDate }}</div>
            </div>
          </div>
        </section>

        <!-- Lista Zamówień i Wyników -->
        <section v-for="order in patientData.orders" :key="order.orderId" class="mb-4">
          <h3 class="h5 fw-semibold p-3 bg-primary-subtle border rounded-top">
            Zamówienie #{{ order.orderId }}
          </h3>
          <div class="table-responsive">
              <table class="table table-striped table-hover table-bordered mb-0">
                  <thead class="table-light">
                      <tr>
                          <th scope="col" class="px-3 py-2">Nazwa Badania</th>
                          <th scope="col" class="px-3 py-2">Wynik</th>
                          <th scope="col" class="px-3 py-2">Wartość Referencyjna</th>
                      </tr>
                  </thead>
                  <tbody>
                      <tr v-for="result in order.results" :key="result.name">
                          <td class="px-3 py-2">{{ result.name }}</td>
                          <td class="px-3 py-2 fw-bold">{{ result.value }}</td>
                          <td class="px-3 py-2">{{ result.reference }}</td>
                      </tr>
                  </tbody>
              </table>
          </div>
        </section>
      </div>
    </div>
  </div>
</template>

<script setup>
// Sekcja <script> pozostaje bez zmian
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const patientData = ref(null);
const loading = ref(true);
const error = ref(null);
const router = useRouter();

onMounted(() => { fetchResults(); });

const fetchResults = async () => {
  loading.value = true;
  const token = localStorage.getItem('token');
  try {
    const response = await axios.get('/api/results', { headers: { Authorization: `Bearer ${token}` } });
    if (response.data && response.data.data) {
        patientData.value = response.data.data;
    } else {
        patientData.value = response.data;
    }
  } catch (e) {
    if (e.response && e.response.status === 401) {
        logout('Sesja wygasła. Zaloguj się ponownie.');
    } else {
        error.value = 'Nie udało się pobrać danych. Spróbuj ponownie później.';
    }
  } finally {
    loading.value = false;
  }
};

const logout = (message = null) => {
  localStorage.removeItem('token');
  router.push({ name: 'login' });
  if (message) { console.log(message); }
};
</script>