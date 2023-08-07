<script setup>
import {ref} from "vue";
import EditPartner from "@/Pages/Tabs/Tables/Modal/EditPartner.vue";

const button = ref({
    title: 'Add New Partner',
    headerModal:'Add New Partner',
    classes:'btn btn-primary hstack gap-2 align-self-center header-buttons '
});

const action = {
    method:'post',
    route:'partner.store',
}
</script>

<template>
    <EditPartner
        :button="button"
        :action="action"
    >
        <template #button-icon>
            <i class="demo-psi-add fs-5"></i>
        </template>
    </EditPartner>
</template>

<style scoped>

</style>
