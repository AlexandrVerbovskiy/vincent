<script setup>
import useUpdateButton from "@/Components/composables/buttons/update.js";
import EditMoistureModal from "@/Pages/Tabs/Certificates/Moisture/Modal/EditMoistureModal.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const {updateButton} = useUpdateButton('Certificate of Moisutre');
</script>

<template>
    <EditMoistureModal
        :item="item"
        :button="updateButton"
        :action="'update'"
    />
</template>

<style scoped>

</style>
