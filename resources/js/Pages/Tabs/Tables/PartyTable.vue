<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import CreatePartyModal from "@/Pages/Tabs/Tables/Modal/Party/CreatePartyModal.vue";
import OperationModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationModal.vue";
import UpdateParty from "@/Pages/Tabs/Tables/Modal/Party/UpdateParty.vue";
import {provide} from "vue";

const headers = [
    {text: "-/-", value: "operation"},

    {text: "Code", value: "code", sortable: true},
    {text: "Name", value: "name", sortable: true, width: 150},
    {text: "City", value: "city_name", sortable: true, width: 150},
    {text: "Country", value: "country_name", sortable: true, width: 150},
    {text: "Post Code", value: "post_code", sortable: true},
    {text: "Street", value: "street_names", sortable: true, width: 150},
    {text: "Email", value: "email", sortable: true, width: 250},
    {text: "Phone", value: "phone", sortable: true, width: 150},
    {text: "Fax", value: "fax", width: 150},
    {text: "Sales Term", value: "sales_term", sortable: true},
    {text: "Party Type", value: "type_names", sortable: true},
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
    store: 'party.store',
    delete: 'party.delete',
    update: 'party.update',
    export: '/parties/export/excel',
};

const customTableSlots = [
    'item-other_information',
    'item-internal_note',
    'item-operation',
    'item-street_names',
    'item-type_names'
];

const expectedTypes = [
    'buyer',
    'consignee',
    'exporter',
    'notify party',
];

provide('routes',routes)
provide('expectedTypes', expectedTypes);
</script>

<template>
    <Head title="Party"/>

    <TableComponent
        :multiselect="false"
        :checkbox="true"
        :table-title="`Parties`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
        :expected-types="expectedTypes"
    >
        <template #header-table>
            <CreatePartyModal/>
        </template>

        <template #item-street_names="item">
            <div v-for="street in item.item.streets">{{ street.name }}</div>
        </template>

        <template #item-type_names="item">
            <div v-for="type in item.item.types">{{ type.title }}</div>
        </template>

        <template #item-operation="item">
            <OperationModal :item="item.item"></OperationModal>
        </template>
    </TableComponent>
</template>
