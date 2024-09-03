<script setup>
import {ref} from "vue";
import EditSaleOrder from "@/Pages/Tabs/Orders/SaleOrder/Modal/EditSaleOrder.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    title:'Update',
    headerModal:'Update Sale Order',
});
</script>

<template>
    <EditSaleOrder
        :item="item"
        :button="button"
        :action="'update'"
    />
</template>

<style scoped>

</style>
