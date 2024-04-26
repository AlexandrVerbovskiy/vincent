<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import {provide} from "vue";
import CreateNoRadiationModal from "@/Pages/Tabs/Certificates/NoRadiation/Modal/CreateNoRadiationModal.vue";
import OperationNoRadiationModal from "@/Pages/Tabs/Certificates/NoRadiation/Modal/OperationNoRadiationModal.vue";

const headers = [
    {text: "-/-", value: "operation", width: 100, props: {disabled: true}},

    {text: 'Type', value: 'type', sortable: true},
    {text: 'Date', value: 'date', sortable: true}
];

const searchItems = [
    {name: 'Type', value: 'type'},
    {name: 'Date', value: 'date'},
];

const customTableSlots = [
    'item-operation',
];

provide('routes', {
    get: 'no.radiation.certificate.get',
    store: 'no.radiation.certificate.store',
    delete: 'no.radiation.certificate.delete',
    update: 'no.radiation.certificate.update',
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
            <CreateNoRadiationModal/>
        </template>

        <template #item-operation="props">
            <OperationNoRadiationModal :item="props.item"/>
        </template>
    </TableComponent>
</template>
