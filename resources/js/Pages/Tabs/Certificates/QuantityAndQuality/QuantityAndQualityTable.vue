<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import {provide} from "vue";
import CreateCertificateModal from "@/Pages/Tabs/Certificates/BaseParts/CreateCertificateModal.vue";
import OperationCertificateModal from "@/Pages/Tabs/Certificates/BaseParts/OperationCertificateModal.vue";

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
    get: 'quantity.and.quality.certificate.get',
    store: 'quantity.and.quality.certificate.store',
    delete: 'quantity.and.quality.certificate.delete',
    update: 'quantity.and.quality.certificate.update',
    preview: '/quantity-and-quality-certificates/preview',
});
</script>

<template>
    <Head title="Certificates of Quantity and Quality"/>

    <TableComponent
        :multiselect="false"
        :table-title="`CERTIFICATES OF QUANTITY AND QUALITY`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <CreateCertificateModal :certificate-type="'certificate of quantity and quality'"/>
        </template>

        <template #item-content="props">
            <div v-html="props.item.content"></div>
        </template>

        <template #item-operation="props">
            <OperationCertificateModal :certificate-type="'certificate of quantity and quality'" :item="props.item"/>
        </template>
    </TableComponent>
</template>
