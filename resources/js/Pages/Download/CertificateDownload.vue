<script setup>
import { onMounted } from 'vue';

const props = defineProps({
    url: String,
});

const downloadAndClose = () => {
    downloadFile();
    closeTab();
};

const downloadFile = () => {
    const link = document.createElement('a');
    link.href = props.url;
    link.setAttribute('download', '');
    link.style.display = 'none';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
};

const closeTab = () => {
    window.close();
};

onMounted(() => {
    downloadAndClose();
});
</script>

<template>

</template>

<style scoped>

</style>
