<script setup>
import {ref} from "vue";
import EditUser from "@/Pages/Admin/Tabs/User/Modal/EditUser.vue";

const button = ref({
    title: 'Add New User',
    headerModal:'Add New User',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5',
});
</script>

<template>
    <EditUser
        :button="button"
        :action="'create'"
    />
</template>

<style scoped>

</style>
