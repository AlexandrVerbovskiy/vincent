<script setup>
import MainLayout from "@/Layouts/MainLayout.vue";
import {Head} from "@inertiajs/vue3";
import ProductTable from "@/Pages/Tabs/Tables/ProductTable.vue";

</script>

<template>
    <Head title="Product"/>

    <MainLayout>
        <ProductTable></ProductTable>
    </MainLayout>
</template>

<style scoped>

</style>
