<script setup>
import {ref} from "vue";
import EditPartner from "@/Pages/Tabs/Tables/Modal/EditPartner.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    headerModal:'Update Party',
    styles:'font-size: 24px;',
    classes:'mdi mdi-text-box-edit-outline hover-item',
});

const action = {
    method:'put',
    route:'partner.update',
}
</script>

<template>
    <EditPartner
        :item="item"
        :button="button"
        :action="action"
    ></EditPartner>
</template>

<style scoped>

</style>
