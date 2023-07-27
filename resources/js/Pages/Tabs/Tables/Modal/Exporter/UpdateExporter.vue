<script setup>
import EditParty from "@/Pages/Tabs/Tables/Modal/EditParty.vue";
import {ref} from "vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    headerModal:'Update Exporter',
    styles:'font-size: 24px;',
    classes:'mdi mdi-text-box-edit-outline',
});

const action = {
    method:'put',
    route:'exporter.update',
}
</script>

<template>
    <EditParty
        :item="item"
        :button="button"
        :action="action"
    ></EditParty>
</template>

<style scoped>

</style>
