<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import {provide} from "vue";
import CreateShippingLineModal from "@/Pages/Tabs/Certificates/ShippingLine/Modal/CreateShippingLineModal.vue";
import OperationShippingLineModal from "@/Pages/Tabs/Certificates/ShippingLine/Modal/OperationShippingLineModal.vue";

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
    get: 'shipping.line.certificate.get',
    store: 'shipping.line.certificate.store',
    delete: 'shipping.line.certificate.delete',
    update: 'shipping.line.certificate.update',
    preview: '/shipping-line-certificates/preview',
});
</script>

<template>
    <Head title="Shipping Line Certificates"/>

    <TableComponent
        :multiselect="false"
        :table-title="`SHIPPING LINE CERTIFICATES`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <CreateShippingLineModal/>
        </template>

        <template #item-content="props">
            <div v-html="props.item.content"></div>
        </template>

        <template #item-operation="props">
            <OperationShippingLineModal :item="props.item"/>
        </template>
    </TableComponent>
</template>
