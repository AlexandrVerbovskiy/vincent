<script setup>
import MainLayout from "@/Layouts/MainLayout.vue";
import PartyTable from "@/Pages/Tabs/Tables/PartyTable.vue";
import {Head} from "@inertiajs/vue3";
import PartyTableTest from "@/Pages/Tabs/Tables/PartyTableTest.vue";

defineProps({
    countries:{
        type: Object,
        required: true,
    }
})
</script>

<template>
    <Head title="Party"/>

    <MainLayout>
        <PartyTable :countries="countries"></PartyTable>
    </MainLayout>
</template>

<style scoped>

</style>
