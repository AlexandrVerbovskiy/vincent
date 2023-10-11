<script setup>
import {ref} from "vue";
import EditSaleOrder from "@/Pages/Tabs/Tables/Modal/EditSaleOrder.vue";

const button = ref({
    title: 'Add New Sale Order',
    headerModal:'Add New Sale Order',
    classes:'btn btn-primary hstack gap-2 align-self-center header-buttons '
});

const action = {
    method:'post',
    route:'sale.order.store',
}
</script>

<template>
    <EditSaleOrder
        :button="button"
        :action="action"
    >
        <template #button-icon>
            <i class="demo-psi-add fs-5"></i>
        </template>
    </EditSaleOrder>
</template>

<style scoped>

</style>
