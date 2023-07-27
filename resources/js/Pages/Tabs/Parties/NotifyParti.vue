<script setup>
import MainLayout from "@/Layouts/MainLayout.vue";
import {Head} from "@inertiajs/vue3";
import ConsigneeTable from "@/Pages/Tabs/Tables/ConsigneeTable.vue";
import NotifyPartiTable from "@/Pages/Tabs/Tables/NotifyPartiTable.vue";

</script>

<template>
    <Head title="Notify Parti"/>

    <MainLayout>
        <NotifyPartiTable></NotifyPartiTable>
    </MainLayout>
</template>

<style scoped>

</style>
