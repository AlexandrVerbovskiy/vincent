<script setup>
import {provide, ref} from "vue";
import EditSaleOrder from "@/Pages/Tabs/Orders/SaleOrder/Modal/EditSaleOrder.vue";

const props = defineProps({
    button: {
        type: Object,
    },
    createFrom: {
        type: [String, null],
        default: null,
    }
})

const manualButton = ref({
    title: 'Add New Sale Order',
    headerModal:'Add New Sale Order',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5'
});

provide('routes', {
    store: 'sale.order.store',
})
</script>

<template>
    <EditSaleOrder
        :createFrom="createFrom"
        :button="button ? button : manualButton"
        :action="'create'"
    />
</template>

<style scoped>

</style>
