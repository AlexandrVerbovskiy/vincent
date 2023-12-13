<script setup>
import {ref} from "vue";
import EditProduct from "@/Pages/Tabs/Products/Product/Modal/EditProduct.vue";

const button = ref({
    title: 'Add New Product',
    headerModal: 'Add New Product',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5',
});
</script>

<template>
    <EditProduct
        :button="button"
        :action="'create'"
    >
    </EditProduct>
</template>

<style scoped>

</style>
