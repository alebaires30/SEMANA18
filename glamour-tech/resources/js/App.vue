<template>
  <div class="app-wrapper">
    <header class="header container">
      <div>
        <h1>Glamour Tech ✨</h1>
        <p>Sistema de ventas e inventario premium</p>
      </div>
    </header>

    <main class="container">
      <Catalog />
    </main>
  </div>
</template>

<script setup>
import Catalog from './components/Catalog.vue';
</script>

<style scoped>
.app-wrapper {
  min-height: 100vh;
  padding: 2rem 0;
}
</style>
