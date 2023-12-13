<script setup>
import MainLayout from "@/Layouts/MainLayout.vue";
import LandTransportQuoteTable from "@/Pages/Tabs/LogisticQuotes/LandTransportQuote/LandTransportQuoteTable.vue";
import {provide} from "vue";

const props = defineProps({
    settings: Object,
})

const settings = props.settings;

provide('settings', settings);
</script>

<template>
    <MainLayout>
        <LandTransportQuoteTable></LandTransportQuoteTable>
    </MainLayout>
</template>

<style scoped>

</style>
