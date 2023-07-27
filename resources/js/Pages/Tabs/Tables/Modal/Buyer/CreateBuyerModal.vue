<script setup>
import EditParty from "@/Pages/Tabs/Tables/Modal/EditParty.vue";
import {ref} from "vue";

const button = ref({
    title: 'Add New Buyer',
    headerModal:'Add New Buyer',
    classes:'btn btn-primary hstack gap-2 align-self-center header-buttons'
});

const action = {
    method:'post',
    route:'buyer.store',
}
</script>

<template>
    <EditParty
        :button="button"
        :action="action"
    >
        <template #button-icon>
            <i class="demo-psi-add fs-5"></i>
        </template>
    </EditParty>
</template>

<style scoped>

</style>
