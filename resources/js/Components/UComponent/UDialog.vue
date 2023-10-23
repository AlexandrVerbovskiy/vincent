<script setup>
import {ref, watch} from "vue";

const emit = defineEmits();

const props = defineProps({
    title: {
        type: String,
        required: true,
    },
    closeDialog: Boolean,
})

const dialog = ref(false);

const close = () => {
    emit('closeDialog');
    dialog.value = false
}

watch(() => props.closeDialog, (value) => {
    if (value) {
        dialog.value = false
    }
})

const handleButtonClick = () => {
    emit("openDialog");
}
</script>

<template>

</template>

<style scoped>

</style>
