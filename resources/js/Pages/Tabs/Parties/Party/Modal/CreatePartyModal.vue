<script setup>
import EditParty from "@/Pages/Tabs/Parties/Party/Modal/EditParty.vue";
import {ref} from "vue";

const button = ref({
    title: 'Add New Party',
    headerModal:'Add New Party',
    class: 'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon: 'demo-psi-add fs-5',
});
</script>

<template>
    <EditParty
        :button="button"
        :action="'create'"
    />
</template>

<style scoped>

</style>
