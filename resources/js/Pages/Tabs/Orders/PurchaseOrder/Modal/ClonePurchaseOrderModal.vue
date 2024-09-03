<script setup>
import EditPurchaseOrder from "@/Pages/Tabs/Orders/PurchaseOrder/Modal/EditPurchaseOrder.vue";
import useCloneButton from "@/Components/composables/buttons/clone.js";

const { cloneButton } = useCloneButton('Purchase Order')
</script>

<template>
    <EditPurchaseOrder
        :button="cloneButton"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
