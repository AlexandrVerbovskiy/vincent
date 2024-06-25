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
    get: 'beneficiary.certificate.get',
    store: 'beneficiary.certificate.store',
    delete: 'beneficiary.certificate.delete',
    update: 'beneficiary.certificate.update',
    preview: '/beneficiary-certificates/preview',
});
</script>

<template>
    <Head title="Beneficiary Certificates"/>

    <TableComponent
        :multiselect="false"
        :table-title="`BENEFICIARY CERTIFICATES`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <CreateCertificateModal :certificate-type="'certificate for beneficiary'"/>
        </template>

        <template #item-content="props">
            <div v-html="props.item.content"></div>
        </template>

        <template #item-operation="props">
            <OperationCertificateModal :certificate-type="'certificate for beneficiary'" :item="props.item"/>
        </template>
    </TableComponent>
</template>
