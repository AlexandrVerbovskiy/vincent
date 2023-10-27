<script setup>
import {ref} from "vue";
import EditProduct from "@/Pages/Tabs/Tables/Modal/EditProduct.vue";

const button = ref({
    title: 'Add New Product',
    headerModal:'Add New Product',
    classes:'btn btn-primary hstack gap-2 align-self-center header-buttons '
});
</script>

<template>
    <EditProduct
        :button="button"
        :action="'create'"
    >
        <template #button-icon>
            <i class="demo-psi-add fs-5"></i>
        </template>
    </EditProduct>
</template>

<style scoped>

</style>
