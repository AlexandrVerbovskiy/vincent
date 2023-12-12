<script setup>
import MainLayout from "@/Layouts/MainLayout.vue";
import {Head} from "@inertiajs/vue3";
import PartyTable from "@/Pages/Tabs/Parties/Party/PartyTable.vue";

</script>

<template>
    <Head title="Party"/>

    <MainLayout>
        <PartyTable></PartyTable>
    </MainLayout>
</template>

<style scoped>

</style>
