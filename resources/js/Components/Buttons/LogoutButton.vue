<script setup>
import DropdownLink from "@/Components/other/DropdownLink.vue";

</script>

<template>
    <DropdownLink :href="route('logout')" method="post" as="button" class="list-group-item list-group-item-action">
        <i class="demo-pli-unlock fs-5 me-2"></i> Logout
    </DropdownLink>
</template>

<style scoped>

</style>
