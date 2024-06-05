<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import {provide} from "vue";
import CreateOriginModal from "@/Pages/Tabs/Certificates/Origin/Modal/CreateOriginModal.vue";
import OperationOriginModal from "@/Pages/Tabs/Certificates/Origin/Modal/OperationOriginModal.vue";

const headers = [
    {text: "-/-", value: "operation", width: 100, props: {disabled: true}},

    {text: 'Template Name', value: 'template_name', sortable: true},
    {text: 'Title', value: 'title', sortable: true},
    {text: 'Content', value: 'content',width:550, sortable: true},
];

const searchItems = [
    {name: 'Template Name', value: 'template_name'},
    {name: 'Title', value: 'title'},
    {name: 'Content', value: 'content'},
];

const customTableSlots = [
    'item-operation',

    'item-content',
];

provide('routes', {
    get: 'origin.certificate.get',
    store: 'origin.certificate.store',
    delete: 'origin.certificate.delete',
    update: 'origin.certificate.update',
    preview: '/origin-certificates/preview',
});
</script>

<template>
    <Head title="Certificates of Origin"/>

    <TableComponent
        :multiselect="false"
        :table-title="`CERTIFICATES OF ORIGIN`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <CreateOriginModal/>
        </template>

        <template #item-content="props">
            <div v-html="props.item.content"></div>
        </template>

        <template #item-operation="props">
            <OperationOriginModal :item="props.item"/>
        </template>
    </TableComponent>
</template>
