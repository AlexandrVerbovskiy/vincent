<script setup>
import useUpdateButton from "@/Components/composables/buttons/update.js";
import EditQuantityAndQualityModal
    from "@/Pages/Tabs/Certificates/QuantityAndQuality/Modal/EditQuantityAndQualityModal.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const {updateButton} = useUpdateButton('Certificate of Quantity and Quality');
</script>

<template>
    <EditQuantityAndQualityModal
        :item="item"
        :button="updateButton"
        :action="'update'"
    />
</template>

<style scoped>

</style>
