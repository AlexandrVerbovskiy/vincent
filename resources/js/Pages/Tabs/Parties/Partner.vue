<script setup>
import MainLayout from "@/Layouts/MainLayout.vue";
import {Head} from "@inertiajs/vue3";
import PartnerTable from "@/Pages/Tabs/Parties/Partner/PartnerTable.vue";

</script>

<template>
    <Head title="Partners"/>

    <MainLayout>
        <PartnerTable></PartnerTable>
    </MainLayout>
</template>

<style scoped>

</style>
