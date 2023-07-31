<script setup>
import EditParty from "@/Pages/Tabs/Tables/Modal/EditParty.vue";
import {useForm} from "@inertiajs/vue3";
import {ref} from "vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    headerModal:'Update Party',
    styles:'font-size: 24px;',
    classes:'mdi mdi-text-box-edit-outline hover-item',
});

const action = {
    method:'put',
    route:'party.update',
}
</script>

<template>
    <EditParty
        :item="item"
        :button="button"
        :action="action"
    ></EditParty>
</template>

<style scoped>

</style>
