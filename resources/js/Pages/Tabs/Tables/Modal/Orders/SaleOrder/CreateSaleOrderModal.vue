<script setup>
import {ref} from "vue";
import EditSaleOrder from "@/Pages/Tabs/Tables/Modal/EditSaleOrder.vue";

const button = ref({
    title: 'Add New Sale Order',
    headerModal:'Add New Sale Order',
    classes:'btn btn-primary hstack gap-2 align-self-center header-buttons '
});
</script>

<template>
    <EditSaleOrder
        :button="button"
        :action="'create'"
    >
        <template #button-icon>
            <i class="demo-psi-add fs-5"></i>
        </template>
    </EditSaleOrder>
</template>

<style scoped>

</style>
