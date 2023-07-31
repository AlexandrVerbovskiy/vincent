<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import CreatePartyModal from "@/Pages/Tabs/Tables/Modal/Party/CreatePartyModal.vue";
import OperationModal from "@/Pages/Tabs/Tables/Parts/OperationModal.vue";

const headers = [
    {text: "Code", value: "code", sortable: true},
    {text: "Name", value: "name", sortable: true, width: 150},
    {text: "City", value: "city_name", sortable: true, width: 150},
    {text: "Country", value: "country_name", sortable: true, width: 150},
    {text: "Street", value: "street_names", sortable: true, width: 150},
    {text: "Email", value: "email", sortable: true, width: 250},
    {text: "Phone", value: "phone", sortable: true},
    {text: "Fax", value: "fax"},
    {text: "Sales Term", value: "sales_term", sortable: true},
    {text: "Party Type", value: "type_names", sortable: true},
    {text: "-/-", value: "operation"},
];

const searchItems = [
    {name: 'code', value: 'parties.code'},
    {name: 'name', value: 'parties.name'},
    {name: 'city', value: 'cities.name'},
    {name: 'country', value: 'countries.name'},
    {name: 'street', value: 'streets.name'},
    {name: 'email', value: 'parties.email'},
    {name: 'sales term', value: 'parties.sales_term'},
];

const routes = {
    get: 'party.get',
    export: '/parties/export/excel',
};

const customTableSlots = [
    'item-other_information',
    'item-internal_note',
    'item-operation',
    'item-street_names',
    'item-type_names'
];

const separateStreets = (streets) => {
    return streets.split(',');
};

const separateTypes = (types) => {
    return [...new Set(types.split(','))];
};
</script>

<template>
    <Head title="Party"/>

    <TableComponent
        :table-title="`Parties`"
        :custom-slots="customTableSlots"
        :routes="routes"
        :search-items="searchItems"
        :headers="headers"
        :checkbox="true"
    >
        <template #header-table>
            <CreatePartyModal/>
        </template>

        <template #item-street_names="item">
            <div v-for="street in separateStreets(item.item.street_names)">{{ street }}</div>
        </template>

        <template #item-type_names="item">
            <div v-for="type in separateTypes(item.item.type_names)">{{ type }}</div>
        </template>

        <template #item-operation="item">
            <OperationModal :item="item.item"></OperationModal>
        </template>
    </TableComponent>
</template>
