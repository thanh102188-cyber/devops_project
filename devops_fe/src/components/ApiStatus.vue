<script setup lang="ts">
import { onMounted, ref } from 'vue'

interface ApiStatusData {
  application: string
  message: string
  status: 'ok'
}

interface ApiStatusResponse {
  data: ApiStatusData
}

const apiStatus = ref<ApiStatusData | null>(null)
const errorMessage = ref('')
const isLoading = ref(false)

async function loadApiStatus() {
  isLoading.value = true
  errorMessage.value = ''

  try {
    const response = await fetch('/api/v1/status', {
      headers: {
        Accept: 'application/json',
      },
    })

    if (!response.ok) {
      throw new Error(`Backend trả về mã lỗi ${response.status}.`)
    }

    const payload = (await response.json()) as ApiStatusResponse
    apiStatus.value = payload.data
  } catch (error) {
    apiStatus.value = null
    errorMessage.value = error instanceof Error ? error.message : 'Không thể kết nối tới backend.'
  } finally {
    isLoading.value = false
  }
}

onMounted(loadApiStatus)
</script>

<template>
  <section class="api-status" aria-labelledby="api-status-title">
    <p class="eyebrow">Kiểm tra tích hợp</p>
    <h1 id="api-status-title">Frontend ↔ Backend</h1>

    <p v-if="isLoading" role="status">Đang lấy dữ liệu từ Laravel...</p>

    <div v-else-if="apiStatus" class="success" role="status">
      <span class="indicator" aria-hidden="true"></span>
      <div>
        <strong>{{ apiStatus.message }}</strong>
        <p>Ứng dụng: {{ apiStatus.application }} · Trạng thái: {{ apiStatus.status }}</p>
      </div>
    </div>

    <div v-else class="error" role="alert">
      <strong>Kết nối thất bại</strong>
      <p>{{ errorMessage }}</p>
      <button type="button" @click="loadApiStatus">Thử lại</button>
    </div>
  </section>
</template>

<style scoped>
.api-status {
  padding: 2rem;
  border: 1px solid var(--color-border);
  border-radius: 1rem;
  background: var(--color-background-soft);
}

.eyebrow {
  color: hsla(160, 100%, 37%, 1);
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

h1 {
  margin-bottom: 1.5rem;
  color: var(--color-heading);
  font-size: 2rem;
  font-weight: 700;
}

.success,
.error {
  display: flex;
  gap: 0.75rem;
  align-items: flex-start;
  padding: 1rem;
  border-radius: 0.75rem;
}

.success {
  border: 1px solid hsla(160, 100%, 37%, 0.35);
  background: hsla(160, 100%, 37%, 0.08);
}

.error {
  flex-direction: column;
  border: 1px solid #d14343;
  background: rgb(209 67 67 / 8%);
}

.indicator {
  width: 0.75rem;
  height: 0.75rem;
  margin-top: 0.4rem;
  flex: 0 0 auto;
  border-radius: 50%;
  background: hsla(160, 100%, 37%, 1);
  box-shadow: 0 0 0 4px hsla(160, 100%, 37%, 0.15);
}

strong {
  color: var(--color-heading);
  font-weight: 700;
}

button {
  padding: 0.6rem 1rem;
  border: 0;
  border-radius: 0.5rem;
  color: white;
  background: #d14343;
  cursor: pointer;
}
</style>
