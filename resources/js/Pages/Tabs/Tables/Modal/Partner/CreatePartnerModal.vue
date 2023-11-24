<script setup>
import {ref} from "vue";
import EditPartner from "@/Pages/Tabs/Tables/Modal/EditPartner.vue";

const button = ref({
    title: 'Add New Partner',
    headerModal: 'Add New Partner',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5',
});
</script>

<template>
    <EditPartner
        :button="button"
        :action="'create'"
    >
    </EditPartner>
</template>

<style scoped>

</style>
