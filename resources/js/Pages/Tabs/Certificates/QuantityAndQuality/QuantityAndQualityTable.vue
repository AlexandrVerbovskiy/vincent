<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import {provide} from "vue";
import CreateNoRadiationModal from "@/Pages/Tabs/Certificates/NoRadiation/Modal/CreateNoRadiationModal.vue";
import OperationNoRadiationModal from "@/Pages/Tabs/Certificates/NoRadiation/Modal/OperationNoRadiationModal.vue";
import CreateQuantityAndQualityModal
    from "@/Pages/Tabs/Certificates/QuantityAndQuality/Modal/CreateQuantityAndQualityModal.vue";
import OperationQuantityAndQualityModal
    from "@/Pages/Tabs/Certificates/QuantityAndQuality/Modal/OperationQuantityAndQualityModal.vue";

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
            <CreateQuantityAndQualityModal/>
        </template>

        <template #item-content="props">
            <div v-html="props.item.content"></div>
        </template>

        <template #item-operation="props">
            <OperationQuantityAndQualityModal :item="props.item"/>
        </template>
    </TableComponent>
</template>
