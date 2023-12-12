<script setup>
import EditParty from "@/Pages/Tabs/Parties/Party/Modal/EditParty.vue";
import {useForm} from "@inertiajs/vue3";
import {ref} from "vue";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    title:'Update',
    headerModal:'Update Party',
    icon:'mdi mdi-text-box-edit-outline',
});

</script>

<template>
    <EditParty
        :item="item"
        :button="button"
        :action="'update'"
    />
</template>

<style scoped>

</style>
