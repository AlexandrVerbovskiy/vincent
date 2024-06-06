<script setup>
import useUpdateButton from "@/Components/composables/buttons/update.js";
import EditShippingLineModal from "@/Pages/Tabs/Certificates/ShippingLine/Modal/EditShippingLineModal.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const {updateButton} = useUpdateButton('Shipping Line Certificate');
</script>

<template>
    <EditShippingLineModal
        :item="item"
        :button="updateButton"
        :action="'update'"
    />
</template>

<style scoped>

</style>
