<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import CreateNewPartyModal from "@/Pages/Tabs/Tables/Modal/CreateNewPartyModal.vue";
import {Head} from "@inertiajs/vue3";
import {provide, ref} from "vue";
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateParty from "@/Pages/Tabs/Tables/Modal/UpdateParty.vue";
import UpdatePartyTest from "@/Pages/Tabs/Tables/Modal/UpdatePartyTest.vue";

const props = defineProps({
    countries: {
        type: Object,
        required: true,
    }
})
const updateFromServer = ref(null);
const headers = [
    {text: "Code", value: "code", sortable: true},
    {text: "Name", value: "name", sortable: true, width: 140},
    {text: "City", value: "city_name", sortable: true, width: 140},
    {text: "Country", value: "country_name", sortable: true, width: 140},
    {text: "Street", value: "street_name", sortable: true, width: 140},
    {text: "Email", value: "email", sortable: true, width: 140},
    {text: "Phone", value: "phone", sortable: true, width: 140},
    {text: "Fax", value: "fax", width: 140},
    {text: "Sales Term", value: "sales_term", width: 120, sortable: true},
    {text: "Info", value: "other_information", width: 75},
    {text: "Notes", value: "internal_note", width: 75},
    {text: "-/-", value: "operation", width: 75},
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
        :countries="props.countries"
    >
        <template #header-table>
            <CreateNewPartyModal :countries="countries"/>
        </template>

        <template #item-other_information="item">
            <div>--</div>
        </template>

        <template #item-internal_note="item">
            <div>--</div>
        </template>

        <template #item-operation="item">
            <UpdateParty :item="item.item" :countries="countries"></UpdateParty>
            <DeleteButton :path="`party.delete`" :id="item.item.id"></DeleteButton>
        </template>
    </TableComponent>
</template>
