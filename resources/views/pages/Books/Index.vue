<template>
    <h1>Все книги библиотеки</h1>
    <BookManager :books="books" />
</template>
<script setup>
import BookManager from '../../blocks/BookManager.vue';

defineProps({ books: Array });
</script>