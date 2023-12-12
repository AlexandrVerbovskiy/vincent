<script setup>
import {ref} from "vue";
import EditPartner from "@/Pages/Tabs/Parties/Partner/Modal/Partner/EditPartner.vue";
import EditProduct from "@/Pages/Tabs/Products/Product/Modal/EditProduct.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    title:'Update',
    headerModal:'Update Product',
    icon:'mdi mdi-text-box-edit-outline',
});
</script>

<template>
    <EditProduct
        :item="item"
        :button="button"
        :action="'update'"
    ></EditProduct>
</template>

<style scoped>

</style>
