<script setup>
import {ref} from "vue";
import EditShippingLineQuote from "@/Pages/Tabs/Tables/Modal/EditShippingLineQuote.vue";

const button = ref({
    title: 'Add New Shipping Line Quote',
    headerModal:'Add New Shipping Line Quote',
    classes:'btn btn-primary hstack gap-2 align-self-center header-buttons '
});
</script>

<template>
    <EditShippingLineQuote
        :button="button"
        :action="'create'"
    >
        <template #button-icon>
            <i class="demo-psi-add fs-5"></i>
        </template>
    </EditShippingLineQuote>
</template>

<style scoped>

</style>
