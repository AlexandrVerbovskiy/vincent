<script setup>
import {ref} from "vue";
import EditPurchaseOrder from "@/Pages/Tabs/Orders/PurchaseOrder/Modal/EditPurchaseOrder.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    title:'Update',
    headerModal:'Update Purchase Order',
});
</script>

<template>
    <EditPurchaseOrder
        :item="item"
        :button="button"
        :action="'update'"
    />
</template>

<style scoped>

</style>
