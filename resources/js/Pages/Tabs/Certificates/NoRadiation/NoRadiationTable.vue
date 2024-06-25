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
    get: 'no.radiation.certificate.get',
    store: 'no.radiation.certificate.store',
    delete: 'no.radiation.certificate.delete',
    update: 'no.radiation.certificate.update',
    preview: '/no-radiation-certificates/preview',
});
</script>

<template>
    <Head title="No Radiation Certificates"/>

    <TableComponent
        :multiselect="false"
        :table-title="`NO RADIATION CERTIFICATES`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <CreateCertificateModal :certificate-type="'no radiation certificate'"/>
        </template>

        <template #item-content="props">
            <div v-html="props.item.content"></div>
        </template>

        <template #item-operation="props">
            <OperationCertificateModal :certificate-type="'no radiation certificate'" :item="props.item"/>
        </template>
    </TableComponent>
</template>
