<script setup>
import MainNavigationTab from "@/Pages/Navigation/Main/MainNavigationTab.vue";
import MainNavigationComponent from "@/Pages/Navigation/Main/MainNavigationComponent.vue";

const tabs = [
    {
        title: 'USERS',
        link:'/admins/panel/users',
        icon:'mdi mdi-account-group',
    },
];
</script>

<template>
    <div class="mainnav__top-content scrollable-content pb-5">
        <MainNavigationComponent :title="`Components`">
            <MainNavigationTab :title="`Tables`" :img="`mdi mdi-table-arrow-down`" :tabs="tabs"/>
        </MainNavigationComponent>
    </div>
</template>

<style scoped>

</style>
