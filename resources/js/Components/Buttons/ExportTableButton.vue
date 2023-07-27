<script setup>
import {defineProps, ref} from 'vue';

const props = defineProps({
    serverOptions: {
        type: Object,
        required: true,
    },
    routes: {
        type: Object,
        required: true,
    },
    tableTitle: {
        type: String,
        required: true,
    },
})

const exportExcel = () => {
    let url = `${props.routes.export}`;

    axios.post(url, props.serverOptions, {
        responseType: 'blob', // Указываем, что ожидаем ответ в виде Blob
    })
        .then(response => {
            let fileName = props.tableTitle + '__' + Date.now() + '.xlsx';
            // Создаем ссылку для скачивания файла
            let downloadUrl = window.URL.createObjectURL(new Blob([response.data]));

            // Создаем ссылку для скачивания
            let link = document.createElement('a');
            link.href = downloadUrl;

            link.setAttribute('download', fileName); // Устанавливаем имя файла для скачивания
            document.body.appendChild(link);

            // Кликаем по ссылке для скачивания файла
            link.click();

            // Удаляем ссылку после скачивания
            link.remove();
        })
        .catch(error => {
            console.error('Ошибка при загрузке файла:', error.message);
        });
};

</script>

<template>
    <button @click="exportExcel" style="margin: 25px 25px 10px 0px;"
            class="btn btn-warning hstack gap-2 align-self-center">
        <i style="height: 16px;" class="mdi mdi-file-excel-outline"></i>
        <span class="vr"></span>
        Export EXCEL
    </button>

</template>

<style scoped>

</style>
