<script setup>
import {ref} from "vue";
import EditUser from "@/Pages/Admin/Tabs/User/Modal/EditUser.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    title:'Update',
    headerModal:'Update User',
});
</script>

<template>
    <EditUser
        :item="item"
        :button="button"
        :action="'update'"
    />
</template>

<style scoped>

</style>
