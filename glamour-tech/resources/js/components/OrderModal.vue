<template>
  <div class="modal-overlay" @click.self="$emit('close')">
    <div class="modal-content">
      <button class="close-btn" @click="$emit('close')">&times;</button>
      
      <h2>Realizar Pedido 🛒</h2>
      
      <div class="item-summary">
        <h3>{{ item.name }}</h3>
        <p class="price">${{ item.unit_price }} c/u</p>
      </div>

      <form @submit.prevent="submitOrder">
        <div class="form-group">
          <label>Cantidad</label>
          <input 
            type="number" 
            v-model="quantity" 
            min="1" 
            :max="item.stock_level"
            required
          >
          <small>Disponible: {{ item.stock_level }}</small>
        </div>

        <div class="form-group">
          <label>Nombre del Cliente (Opcional)</label>
          <input 
            type="text" 
            v-model="customerName"
            placeholder="Juan Pérez"
          >
        </div>

        <div class="total-section">
          <span>Total:</span>
          <span class="total-price">${{ total }}</span>
        </div>

        <div class="actions">
          <button type="button" class="btn btn-outline" @click="$emit('close')">Cancelar</button>
          <button type="submit" class="btn" :disabled="loading">
            {{ loading ? 'Procesando...' : 'Confirmar 💳' }}
          </button>
        </div>

        <div v-if="error" class="error-msg">{{ error }}</div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  item: {
    type: Object,
    required: true
  }
});

const emit = defineEmits(['close', 'order-success']);

const quantity = ref(1);
const customerName = ref('');
const loading = ref(false);
const error = ref(null);

const total = computed(() => {
  return (props.item.unit_price * quantity.value).toFixed(2);
});

const submitOrder = async () => {
  if (quantity.value > props.item.stock_level) {
    error.value = "La cantidad supera el stock disponible.";
    return;
  }

  try {
    loading.value = true;
    error.value = null;

    const response = await fetch('/api/sales', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        product_id: props.item.id,
        quantity_ordered: quantity.value,
        customer_name: customerName.value
      })
    });

    const data = await response.json();

    if (!response.ok) {
      throw new Error(data.message || 'Error procesando la orden');
    }

    emit('order-success', data.product);
    
  } catch (err) {
    error.value = err.message;
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(15, 23, 42, 0.4);
  backdrop-filter: blur(4px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal-content {
  background: var(--white);
  padding: 2.5rem;
  border-radius: 16px;
  width: 90%;
  max-width: 420px;
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
  position: relative;
  border-top: 6px solid var(--primary-500);
}

.close-btn {
  position: absolute;
  top: 1rem;
  right: 1.25rem;
  background: var(--primary-50);
  border: none;
  font-size: 1.5rem;
  color: var(--primary-600);
  cursor: pointer;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s;
}

.close-btn:hover {
  background: var(--primary-100);
  color: var(--primary-800);
  transform: rotate(90deg);
}

h2 {
  color: var(--primary-900);
  margin-top: 0;
  margin-bottom: 1.5rem;
  text-align: left;
  font-weight: 600;
}

.item-summary {
  text-align: left;
  margin-bottom: 2rem;
  padding: 1.25rem;
  background: var(--primary-50);
  border-radius: 10px;
  border-left: 4px solid var(--primary-400);
}

.item-summary h3 {
  margin: 0;
  color: var(--primary-900);
  font-size: 1.1rem;
}

.item-summary .price {
  color: var(--primary-700);
  font-weight: 600;
  margin: 0.5rem 0 0 0;
  font-size: 1.2rem;
}

.form-group {
  margin-bottom: 1.5rem;
}

label {
  display: block;
  font-size: 0.9rem;
  color: var(--text-dark);
  margin-bottom: 0.5rem;
  font-weight: 500;
}

input {
  width: 100%;
  padding: 0.75rem 1rem;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  outline: none;
  transition: all 0.2s;
  box-sizing: border-box;
  font-family: inherit;
}

input:focus {
  border-color: var(--primary-500);
  box-shadow: 0 0 0 3px var(--primary-100);
}

small {
  display: block;
  margin-top: 0.35rem;
  color: var(--text-light);
  font-size: 0.8rem;
}

.total-section {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin: 2rem 0;
  padding-top: 1.5rem;
  border-top: 1px solid #e5e7eb;
  font-size: 1.2rem;
  font-weight: 600;
  color: var(--text-dark);
}

.total-price {
  color: var(--primary-700);
  font-size: 1.5rem;
}

.actions {
  display: flex;
  gap: 1rem;
}

.actions .btn {
  flex: 1;
}

.error-msg {
  margin-top: 1rem;
  color: #dc2626;
  text-align: center;
  font-size: 0.9rem;
  background: #fee2e2;
  padding: 0.75rem;
  border-radius: 8px;
  font-weight: 500;
}
</style>
