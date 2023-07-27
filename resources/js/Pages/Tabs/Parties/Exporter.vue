<script setup>
import MainLayout from "@/Layouts/MainLayout.vue";
import {Head} from "@inertiajs/vue3";
import ExporterTable from "@/Pages/Tabs/Tables/ExporterTable.vue";

</script>

<template>
    <Head title="Exporter"/>

    <MainLayout>
        <ExporterTable></ExporterTable>
    </MainLayout>
</template>

<style scoped>

</style>
