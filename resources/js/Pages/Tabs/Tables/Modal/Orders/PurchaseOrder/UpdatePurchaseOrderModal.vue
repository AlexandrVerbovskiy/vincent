<script setup>
import {ref} from "vue";
import EditPurchaseOrder from "@/Pages/Tabs/Tables/Modal/EditPurchaseOrder.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    headerModal:'Update Purchase Order',
    styles:'font-size: 24px;',
    classes:'mdi mdi-text-box-edit-outline hover-item',
});

const action = {
    method:'put',
    route:'purchase.order.update',
}
</script>

<template>
    <EditPurchaseOrder
        :item="item"
        :button="button"
        :action="action"
    />
</template>

<style scoped>

</style>
