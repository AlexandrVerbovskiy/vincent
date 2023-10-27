<script setup>
import EditParty from "@/Pages/Tabs/Tables/Modal/EditParty.vue";
import {ref} from "vue";

const button = ref({
    title: 'Add New Party',
    headerModal:'Add New Party',
    classes:'btn btn-primary hstack gap-2 align-self-center header-buttons '
});
</script>

<template>
    <EditParty
        :button="button"
        :action="'create'"
    >
        <template #button-icon>
            <i class="demo-psi-add fs-5"></i>
        </template>
    </EditParty>
</template>

<style scoped>

</style>
