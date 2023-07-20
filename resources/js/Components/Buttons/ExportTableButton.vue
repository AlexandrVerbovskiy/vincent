<script setup>
import {inject, onMounted} from 'vue';
import { defineProps, defineEmits } from 'vue';
const emits = defineEmits(['exportPdf', 'exportExcel']);

const handleExportPdf = inject('exportPdf');
const handleExportExcel = inject('exportExcel');
</script>

<template>
    <button @click="handleExportPdf()" style="margin: 25px 25px 10px 0px;"
            class="btn btn-warning hstack gap-2 align-self-center">
        <i style="height: 16px;" class="mdi mdi-file-pdf-box"></i>
        <span class="vr"></span>
        Export PDF
    </button>

    <button @click="handleExportExcel()" style="margin: 25px 25px 10px 0px;"
            class="btn btn-warning hstack gap-2 align-self-center">
        <i style="height: 16px;" class="mdi mdi-file-excel-outline"></i>
        <span class="vr"></span>
        Export EXCEL
    </button>

</template>

<style scoped>

</style>
