<script setup>
import useUpdateButton from "@/Components/composables/buttons/update.js";
import EditSanitationModal from "@/Pages/Tabs/Certificates/Sanitation/Modal/EditSanitationModal.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const {updateButton} = useUpdateButton('Sanitation Certificate');
</script>

<template>
    <EditSanitationModal
        :item="item"
        :button="updateButton"
        :action="'update'"
    />
</template>

<style scoped>

</style>
