<script setup>
import { defineProps, ref, watch } from 'vue';
import { usePage } from "@inertiajs/vue3";

const page = usePage();
const flashMessage = ref('');

watch(
    () => page.props.flash,
    (newValue) => {
        if (newValue && newValue.message) {
            flashMessage.value = newValue.message;
            hideFlashMessage();
        }
    }
);

function hideFlashMessage() {
    setTimeout(() => {
        flashMessage.value = '';
    }, 1500); // Установите необходимое количество миллисекунд для задержки (2 секунды в этом примере)
}
</script>

<template>
    <div v-if="flashMessage" class="alert alert-info form-message flesh-note" role="alert">
        <p style="margin: 0">{{ flashMessage }}</p>
    </div>
</template>

<style scoped>

</style>
