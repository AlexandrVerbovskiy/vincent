<script setup>
import MainLayout from "@/Layouts/MainLayout.vue";
import PartyTable from "@/Pages/Tabs/Tables/PartyTable.vue";
import {Head} from "@inertiajs/vue3";
import SendMailsButton from "@/Components/Buttons/SendMailsButton.vue";
import HeaderTable from "@/Pages/Admin/Tables/HeaderTable.vue";
import CreateNewUserModal from "@/Components/Modal/CreateNewUserModal.vue";
import AdminLayout from "@/Layouts/AdminLayout.vue";

defineProps({
    parties:{
        type: Object,
        required: true,
    },
    countries:{
        type: Object,
        required: true,
    }
})
</script>

<template>
    <Head title="Party"/>

    <MainLayout>
        <PartyTable :countries="countries" :parties="parties"></PartyTable>
    </MainLayout>
</template>

<style scoped>

</style>
