<template>
  <div class="catalog-section">
    <div v-if="loading" class="loading">
      Cargando productos... ✨
    </div>
    
    <div v-else-if="error" class="error">
      {{ error }}
    </div>

    <div v-else class="grid">
      <div v-for="item in items" :key="item.id" class="card">
        <div class="card-image-placeholder">
          {{ getIconForItem(item) }}
        </div>
        <div class="card-content">
          <h3>{{ item.name }}</h3>
          <p class="description">{{ item.description }}</p>
          <div class="card-meta">
            <span class="price">${{ item.unit_price }}</span>
            <span class="stock" :class="{ 'low-stock': item.stock_level < 10 }">
              Stock: {{ item.stock_level }}
            </span>
          </div>
          <button 
            class="btn" 
            :disabled="item.stock_level === 0"
            @click="openOrderModal(item)"
          >
            {{ item.stock_level > 0 ? 'Adquirir' : 'Sin Stock' }}
          </button>
        </div>
      </div>
    </div>

    <OrderModal 
      v-if="selectedItem" 
      :item="selectedItem" 
      @close="closeOrderModal"
      @order-success="handleOrderSuccess"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import OrderModal from './OrderModal.vue';

const items = ref([]);
const loading = ref(true);
const error = ref(null);
const selectedItem = ref(null);

const fetchItems = async () => {
  try {
    loading.value = true;
    const response = await fetch('/api/products');
    if (!response.ok) throw new Error('Error al cargar los artículos');
    items.value = await response.json();
  } catch (err) {
    error.value = err.message;
  } finally {
    loading.value = false;
  }
};

const getIconForItem = (item) => {
  const name = item.name.toLowerCase();
  if (name.includes('laptop') || name.includes('pc')) return '💻';
  if (name.includes('samsung') || name.includes('smartphone') || name.includes('iphone')) return '📱';
  if (name.includes('monitor')) return '🖥️';
  if (name.includes('teclado')) return '⌨️';
  if (name.includes('airpods') || name.includes('auriculares')) return '🎧';
  return '📦';
};

const openOrderModal = (item) => {
  selectedItem.value = item;
};

const closeOrderModal = () => {
  selectedItem.value = null;
};

const handleOrderSuccess = (updatedItem) => {
  const index = items.value.findIndex(i => i.id === updatedItem.id);
  if (index !== -1) {
    items.value[index].stock_level = updatedItem.stock_level;
  }
  closeOrderModal();
};

onMounted(() => {
  fetchItems();
});
</script>

<style scoped>
.catalog-section {
  padding: 0;
}

.loading, .error {
  text-align: center;
  padding: 3rem;
  font-size: 1.25rem;
  color: var(--primary-600);
  font-weight: 500;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 2.5rem;
}

.card {
  background: var(--white);
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 10px 15px -3px rgba(147, 51, 234, 0.08);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  border: 1px solid var(--primary-100);
  display: flex;
  flex-direction: column;
}

.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 20px 25px -5px rgba(147, 51, 234, 0.15);
}

.card-image-placeholder {
  height: 180px;
  background: linear-gradient(135deg, var(--primary-100), var(--primary-200));
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 4rem;
}

.card-content {
  padding: 1.5rem;
  display: flex;
  flex-direction: column;
  flex-grow: 1;
}

.card h3 {
  margin: 0 0 0.75rem 0;
  color: var(--primary-900);
  font-size: 1.25rem;
  font-weight: 600;
}

.description {
  color: var(--text-light);
  font-size: 0.95rem;
  margin-bottom: 1.5rem;
  flex-grow: 1;
  line-height: 1.5;
}

.card-meta {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
  padding-top: 1rem;
  border-top: 1px solid var(--primary-50);
}

.price {
  font-size: 1.35rem;
  font-weight: 700;
  color: var(--primary-700);
}

.stock {
  font-size: 0.85rem;
  color: var(--primary-700);
  background: var(--primary-100);
  padding: 0.35rem 0.75rem;
  border-radius: 6px;
  font-weight: 500;
}

.low-stock {
  color: #dc2626;
  background: #fee2e2;
}

.btn {
  width: 100%;
}
</style>
