<template>
    <SForm class="s-form">
        <SInput v-model="form.name" type="text" ref="inputName" placeholder="Название" />
        <span class="s-form-error" v-if="form.errors.name">
                {{ form.errors.name }}
        </span>
        <SInput v-model="form.desc" type="textarea" placeholder="Описание"/>
        <span class="s-form-error" v-if="form.errors.desc">
                {{ form.errors.desc }}
        </span>
        <SInput v-model="form.cover" type="text" placeholder="Ссылка на обложку"/>
        <SSelect v-model="form.genre" :options="options" placeholder="Выберите"></SSelect>
        <span class="s-form-error" v-if="form.errors.genre">
                {{ form.errors.genre }}
        </span>
        <SCheckbox v-model="form.adult">18+</SCheckbox>
        <SButton @click="$emit('save', form)" color="green">Сохранить</SButton>
        <SButton @click="$emit('cancel')" color="red">Отменить</SButton>
    </SForm>
</template>

<script setup>
import { useTemplateRef, onMounted } from 'vue'
import { SForm, SInput, SSelect, SCheckbox, SButton } from 'startup-ui'

const props = defineProps({
    form: Object
})

const inputName = useTemplateRef('inputName')

onMounted(() => {
    const el = inputName.value.$el.querySelector('input')
    el.focus()
})

const options = {
    'Фэнтези': 'Фэнтези',
    'Драма': 'Драма',
    'Философия': 'Философия',
    'Роман': 'Роман',
    'Классика': 'Классика',
    'Приключения': 'Приключения',
    'Психология': 'Психология',
}

</script>

<style scoped>

.s-form {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    width: 400px;
    max-width: 90%;
    display: flex;
    flex-direction: column;
    gap: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}
.s-form-error{
    color: #f64a4a;
}
</style>