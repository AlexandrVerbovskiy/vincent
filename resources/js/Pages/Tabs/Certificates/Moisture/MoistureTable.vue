<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import {provide} from "vue";
import CreateNoRadiationModal from "@/Pages/Tabs/Certificates/NoRadiation/Modal/CreateNoRadiationModal.vue";
import OperationNoRadiationModal from "@/Pages/Tabs/Certificates/NoRadiation/Modal/OperationNoRadiationModal.vue";
import CreateMoistureModal from "@/Pages/Tabs/Certificates/Moisture/Modal/CreateMoistureModal.vue";
import OperationMoistureModal from "@/Pages/Tabs/Certificates/Moisture/Modal/OperationMoistureModal.vue";

const headers = [
    {text: "-/-", value: "operation", width: 100, props: {disabled: true}},

    {text: 'Template Name', value: 'template_name', sortable: true},
    {text: 'Title', value: 'title', sortable: true},
    {text: 'Content', value: 'content',width:550, sortable: true},
    {text: 'Type', value: 'type', sortable: true},
];

const searchItems = [
    {name: 'Template Name', value: 'template_name'},
    {name: 'Title', value: 'title'},
    {name: 'Content', value: 'content'},
    {name: 'Type', value: 'type'},
];

const customTableSlots = [
    'item-operation',

    'item-content',
];

provide('routes', {
    get: 'moisture.certificate.get',
    store: 'moisture.certificate.store',
    delete: 'moisture.certificate.delete',
    update: 'moisture.certificate.update',
    preview: '/moisture-certificates/preview',
});
</script>

<template>
    <Head title="Moisture Certificates"/>

    <TableComponent
        :multiselect="false"
        :table-title="`CERTIFICATES OF MOISTURE`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <CreateMoistureModal/>
        </template>

        <template #item-content="props">
            <div v-html="props.item.content"></div>
        </template>

        <template #item-operation="props">
            <OperationMoistureModal :item="props.item"/>
        </template>
    </TableComponent>
</template>
