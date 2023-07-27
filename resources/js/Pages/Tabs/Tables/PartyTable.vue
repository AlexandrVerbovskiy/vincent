<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import CreateNewPartyModal from "@/Pages/Tabs/Tables/Modal/Party/CreateNewPartyModal.vue";
import {Head} from "@inertiajs/vue3";
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateParty from "@/Pages/Tabs/Tables/Modal/Party/UpdateParty.vue";
import InfoModal from "@/Pages/Tabs/Tables/Parts/InfoModal.vue";

const headers = [
    {text: "Code", value: "code", sortable: true},
    {text: "Name", value: "name", sortable: true,width: 150},
    {text: "City", value: "city_name", sortable: true,width: 150},
    {text: "Country", value: "country_name", sortable: true,width: 150},
    {text: "Street", value: "street_name", sortable: true,width: 150},
    {text: "Email", value: "email", sortable: true, width: 250},
    {text: "Phone", value: "phone", sortable: true},
    {text: "Fax", value: "fax"},
    {text: "Sales Term", value: "sales_term", sortable: true},
    {text: "Info", value: "other_information"},
    {text: "Notes", value: "internal_note"},
    {text: "-/-", value: "operation",width: 75},
];
const searchItems = [
    {name: 'code', value: 'parties_template.code'},
    {name: 'name', value: 'parties_template.name'},
    {name: 'city', value: 'cities.name'},
    {name: 'country', value: 'countries.name'},
    {name: 'street', value: 'streets.name'},
    {name: 'email', value: 'parties_template.email'},
    {name: 'sales term', value: 'parties_template.sales_term'},
];

const routes = {
    get: 'party.get',
    export: '/party/export/excel',
};

const customTableSlots = [
    'item-other_information',
    'item-internal_note',
    'item-operation',
];
</script>

<template>
    <Head title="Party"/>

    <TableComponent
        :table-title="`Party`"
        :custom-slots="customTableSlots"
        :routes="routes"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <CreateNewPartyModal/>
        </template>

        <template #item-other_information="item">
            <InfoModal :text="item.item.other_information"/>
        </template>

        <template #item-internal_note="item">
            <div>--</div>
        </template>

        <template #item-operation="item">
            <UpdateParty :item="item.item"></UpdateParty>
            <DeleteButton :path="`party.delete`" :id="item.item.id"></DeleteButton>
        </template>
    </TableComponent>
</template>
