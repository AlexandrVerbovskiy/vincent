<script setup>
import EditSaleOrder from "@/Pages/Tabs/Orders/SaleOrder/Modal/EditSaleOrder.vue";
import useCloneButton from "@/Components/composables/buttons/clone.js";

const { cloneButton } = useCloneButton('Sale Order')
</script>

<template>
    <EditSaleOrder
        :button="cloneButton"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
