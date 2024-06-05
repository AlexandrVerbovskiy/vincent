<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import {provide} from "vue";
import CreateSanitationModal from "@/Pages/Tabs/Certificates/Sanitation/Modal/CreateSanitationModal.vue";
import OperationSanitationModal from "@/Pages/Tabs/Certificates/Sanitation/Modal/OperationSanitationModal.vue";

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
    get: 'sanitation.certificate.get',
    store: 'sanitation.certificate.store',
    delete: 'sanitation.certificate.delete',
    update: 'sanitation.certificate.update',
    preview: '/sanitation-certificates/preview',
});
</script>

<template>
    <Head title="Sanitation Certificate"/>

    <TableComponent
        :multiselect="false"
        :table-title="`SANITATION CERTIFICATE`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <CreateSanitationModal/>
        </template>

        <template #item-content="props">
            <div v-html="props.item.content"></div>
        </template>

        <template #item-operation="props">
            <OperationSanitationModal :item="props.item"/>
        </template>
    </TableComponent>
</template>
