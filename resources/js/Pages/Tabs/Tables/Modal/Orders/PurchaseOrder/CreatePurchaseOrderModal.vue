<script setup>
import {ref} from "vue";
import EditPurchaseOrder from "@/Pages/Tabs/Tables/Modal/EditPurchaseOrder.vue";

const button = ref({
    title: 'Add New Purchase Order',
    headerModal:'Add New Purchase Order',
    classes:'btn btn-primary hstack gap-2 align-self-center header-buttons '
});

const action = {
    method:'post',
    route:'purchase.order.store',
}
</script>

<template>
    <EditPurchaseOrder
        :button="button"
        :action="action"
    >
        <template #button-icon>
            <i class="demo-psi-add fs-5"></i>
        </template>
    </EditPurchaseOrder>
</template>

<style scoped>

</style>
