<script setup>
import {provide, ref} from "vue";
import EditNonWoodModal from "@/Pages/Tabs/Certificates/NonWood/Modal/EditNonWoodModal.vue";

const props = defineProps({
    button: {
        type: Object,
    }
})

const manualButton = ref({
    title: 'Add New Non Wood Certificate',
    headerModal:'Add New Non Wood Certificate',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5'
});

provide('routes', {
    store: 'non.wood.certificate.store',
})
</script>

<template>
    <EditNonWoodModal
        :button="button ? button : manualButton"
        :action="'create'"
    />
</template>

<style scoped>

</style>
