<script setup>
import MainLayout from "@/Layouts/MainLayout.vue";
import {Head} from "@inertiajs/vue3";
import ConsigneeTable from "@/Pages/Tabs/Tables/ConsigneeTable.vue";

</script>

<template>
    <Head title="Consignee"/>

    <MainLayout>
        <ConsigneeTable></ConsigneeTable>
    </MainLayout>
</template>

<style scoped>

</style>
