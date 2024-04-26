<script setup>
import {defineProps, inject} from 'vue';

const routes = inject('routes');

const props = defineProps({
    serverOptions: {
        type: Object,
        required: true,
    },
    tableTitle: {
        type: String,
        required: true,
    },
})

const exportExcel = () => {
    let url = `${routes.export}`;

    axios.post(url, props.serverOptions, {
        responseType: 'blob',
    })
        .then(response => {
            let fileName = props.tableTitle + '__' + Date.now() + '.xlsx';
            let downloadUrl = window.URL.createObjectURL(new Blob([response.data]));

            let link = document.createElement('a');
            link.href = downloadUrl;

            link.setAttribute('download', fileName);
            document.body.appendChild(link);

            link.click();
            link.remove();
        })
        .catch(error => {
            console.error('Ошибка при загрузке файла:', error.message);
        });
};

</script>

<template>
    <button
        v-if="routes.export"
        @click="exportExcel"
        style="margin: 25px 25px 10px 0px;
"
            class="btn btn-warning hstack gap-2 align-self-center">
        <i style="height: 16px;" class="mdi mdi-file-excel-outline"></i>
        <span class="vr"></span>
        Export EXCEL
    </button>

</template>

<style scoped>

</style>
