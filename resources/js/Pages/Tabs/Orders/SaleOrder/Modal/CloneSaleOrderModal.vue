<script setup>
import EditSaleOrder from "@/Pages/Tabs/Orders/SaleOrder/Modal/EditSaleOrder.vue";
import useCloneButton from "@/Components/composables/buttons/clone.js";

const { cloneButton } = useCloneButton('Sale Order')
</script>

<template>
    <EditSaleOrder
        :action="'create'"
        :auto-close="false"
        :button="cloneButton"
        is-clone
    />
</template>

<style scoped>

</style>
