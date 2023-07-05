<script setup>
import MainNavigationTab from "@/Pages/Navigation/Main/MainNavigationTab.vue";
import MainNavigationComponent from "@/Pages/Navigation/Main/MainNavigationComponent.vue";

const tabs = [
    {
        title: 'PARTIES',
        link:'/',
    },
    {
        title: 'PRODUCTS',
        link:'/',
    },
    {
        title: 'LOGISTIC QUOTES',
        link:'/',
    },
    {
        title: 'ORDERS',
        link:'/',
    },
    {
        title: 'ALLOCATIONS',
        link:'/',
    },
    {
        title: 'SHIPMENTS/BOOKING',
        link:'/',
    },
    {
        title: 'DOCUMENTATION',
        link:'/',
    },
    {
        title: 'FOREX',
        link:'/',
    },
    {
        title: 'ACOUNTING',
        link:'/',
    },
    {
        title: 'CLAIMS',
        link:'/',
    },
];
</script>

<template>
    <div class="mainnav__top-content scrollable-content pb-5">
        <MainNavigationComponent :title="`Components`">
            <MainNavigationTab :title="`Tabs`" :tabs="tabs" :img="`mdi mdi-table-large`"/>
        </MainNavigationComponent>
    </div>
</template>

<style scoped>

</style>
