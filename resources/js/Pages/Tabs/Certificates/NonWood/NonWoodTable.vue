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
    get: 'non.wood.certificate.get',
    store: 'non.wood.certificate.store',
    delete: 'non.wood.certificate.delete',
    update: 'non.wood.certificate.update',
    preview: '/non-wood-certificates/preview',
});
</script>

<template>
    <Head title="Non Wood Certificate"/>

    <TableComponent
        :multiselect="false"
        :table-title="`NON WOOD CERTIFICATE`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <CreateCertificateModal :certificate-type="'non wood certificate'"/>
        </template>

        <template #item-content="props">
            <div v-html="props.item.content"></div>
        </template>

        <template #item-operation="props">
            <OperationCertificateModal :certificate-type="'non wood certificate'" :item="props.item"/>
        </template>
    </TableComponent>
</template>
