<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import CreatePartyModal from "@/Pages/Tabs/Tables/Modal/Party/CreatePartyModal.vue";
import OperationModal from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationModal.vue";
import UpdateParty from "@/Pages/Tabs/Tables/Modal/Party/UpdateParty.vue";
import {provide} from "vue";
import OperationItem from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationItem.vue";
import OperationPartyModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationPartyModal.vue";

const headers = [
    {text: "-/-", value: "operation",props:{ disabled: true }},

    {text: "Code", value: "code", sortable: true},
    {text: "Name", value: "name", sortable: true, width: 150},
    {text: "City", value: "city.name", sortable: true, sortBy: 'cities.name', width: 150},
    {text: "Country", value: "country.name", sortable: true, sortBy: 'countries.name', width: 150},
    {text: "Post Code", value: "post_code", sortable: true,width: 150},
    {text: "Street", value: "street_names", sortable: true, width: 150},
    {text: "Email", value: "email", sortable: true, width: 250},
    {text: "Phone", value: "phone", sortable: true, width: 150},
    {text: "Fax", value: "fax", width: 150},
    {text: "Sales Term", value: "sales_term", sortable: true,width: 150},
    {text: "Party Type", value: "type_names", sortable: true,width: 150},
];

const searchItems = [
    {name: 'Code', value: 'party.code'},
    {name: 'Name', value: 'party.name'},
    {name: 'City', value: 'city.name'},
    {name: 'Country', value: 'country.name'},
    {name: 'Post Code', value: 'party.post_code'},
    {name: 'Street', value: 'streets.name'},
    {name: 'Email', value: 'email'},
    {name: 'Phone', value: 'phone'},
    {name: 'Fax', value: 'fax'},
    {name: 'Sales term', value: 'sales_term'},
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
            <OperationPartyModal :item="item.item"/>
        </template>
    </TableComponent>
</template>
