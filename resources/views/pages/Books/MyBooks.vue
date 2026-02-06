<template>
    <h1>Мои книги</h1>
    <BookManager :books="books" />
</template>
<script setup>
import BookManager from '../../blocks/BookManager.vue';
defineProps({ books: Array });
</script>