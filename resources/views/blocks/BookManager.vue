<template>

  <div class="s-book-wrapper">
    <!-- Статистика -->
    <div class="s-stats">
      <SButton v-if="authUser.role === 'admin'" outlined color="red" @click="resetAllRatings">
        Сбросить рейтинги
      </SButton>
      <span>Всего книг: <strong>{{ books.length }}</strong></span>
      <span>Средний рейтинг: <strong>{{ averageRating }}</strong></span>
    </div>

    <!-- Список книг -->
    <div class="s-book-list">
      <BookCard
          v-for="book in books"
          :key="book.id"
          :book
          @delete="deleteBook"
          @edit="openForm"
          @rate="(n) => updateRating(book, n)"
      />
    </div>

    <SButton v-if="authUser" @click="openForm" color="green">
      Добавить
    </SButton>

    <Dialog :isVisible="isVisible" @cancel="cancelForm"
            :title="editId ? 'Редактирование книги' : 'Добавление книги'">
      <!-- Форма -->
      <BookForm
          :form="form"
          @cancel="cancelForm"
          @save="saveBook"
      />
    </Dialog>
  </div>

</template>
<script setup>


import { ref, computed } from 'vue'
import {router, useForm, usePage} from '@inertiajs/vue3';
import BookCard from "./BookCard.vue";
import BookForm from "./BookForm.vue";
import Dialog from "./Dialog.vue";
import { SButton } from 'startup-ui'

const isVisible = ref(false);
const editId = ref(null)
const form = useForm({
  name: '',
  desc: '',
  cover: '',
  genre: [],
  adult: false
})

const props = defineProps({
  books: {
    type: Array,
    required: true
  },
})
const page = usePage();

const authUser = computed(() => page.props.authUser);

const books = computed(() => props.books);


// Удаление книги
const deleteBook = (bookId) => {
  router.delete(`/books/${bookId}`, {
    preserveScroll: true,
  })
}


// Открытие формы
const openForm = (book = null) => {

  isVisible.value = true

  if (book) {
    editId.value = book.id
    form.name = book.name;
    form.desc = book.desc;
    form.cover = book.cover;
    form.genre = Array.isArray(book.genre) ? [...book.genre] : [];
    form.adult = !!book.adult;
  } else {
    editId.value = null
    resetForm()
  }

}

// Сохранение или редактирование книги
const saveBook = () => {

  const genre = Array.isArray(form.genre)
      ? form.genre
      : form.genre
          ? [form.genre]
          : []

  form.genre = genre

  if (editId.value) {
    form.put(`/books/${editId.value}`, {
      preserveScroll: true,
      onSuccess: () => {
        cancelForm();
      },
    });
  } else {
    form.post('/books', {
      preserveScroll: true,
      onSuccess: () => {
        cancelForm();
      },
    })
  }

}

// Закрытие формы и очистка ее
const cancelForm = () => {
  isVisible.value = false
  editId.value = null
  form.clearErrors()
  resetForm()
}

// Очистка формы
const resetForm = () => {
  form.reset()
}

const updateRating = (book, newRating) => {
  book.user_rating = newRating;

  router.post(`/books/${book.id}/rate`, {
    score: newRating
  }, {
    preserveScroll: true,
  });
}

// Сброс рейтинга со всех книг
const resetAllRatings = () => {
  router.patch('/books/reset-ratings', {}, {
    preserveScroll: true,
  });
}

// Подсчёт среднего рейтинга всех книг
const averageRating = computed(() => {
  if (!books.value.length) return '0.00'
  const sum = books.value.reduce((acc, b) => {
    const ratingValue = parseFloat(b.rating) || 0;
    return acc + ratingValue;
  }, 0);
  return (sum / books.value.length).toFixed(2)
})

</script>

<style>
.s-book-wrapper {
  padding-bottom: 20px;
}

.s-stats {
  display: flex;
  grid-gap: 0 10px;
  align-items: center;
  margin-bottom: 10px;
}

.s-book-list {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  margin-bottom: 20px;
}

</style>