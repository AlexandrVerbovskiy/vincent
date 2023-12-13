<script setup>
import {ref} from "vue";
import EditPartner from "@/Pages/Tabs/Parties/Partner/Modal/Partner/EditPartner.vue";

const props = defineProps({
    item: {
        type: Object,
        required: true,
    }
});

const button = ref({
    title: 'Update',
    headerModal: 'Update Partner',
    icon: 'mdi mdi-text-box-edit-outline',
});
</script>

<template>
    <EditPartner
        :item="item"
        :button="button"
        :action="'update'"
    ></EditPartner>
</template>

<style scoped>

</style>
