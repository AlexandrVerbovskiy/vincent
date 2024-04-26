<script setup>
import EditNoRadiationModal from "@/Pages/Tabs/Certificates/NoRadiation/Modal/EditNoRadiationModal.vue";
import useUpdateButton from "@/Components/composables/buttons/update.js";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const {updateButton} = useUpdateButton('No Radiation Certificate');
</script>

<template>
    <EditNoRadiationModal
        :item="item"
        :button="updateButton"
        :action="'update'"
    />
</template>

<style scoped>

</style>
