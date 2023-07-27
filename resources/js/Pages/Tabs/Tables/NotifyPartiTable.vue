<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import InfoModal from "@/Pages/Tabs/Tables/Parts/InfoModal.vue";
import CreateConsigneeModal from "@/Pages/Tabs/Tables/Modal/Consignee/CreateConsigneeModal.vue";
import UpdateConsignee from "@/Pages/Tabs/Tables/Modal/Consignee/UpdateConsignee.vue";
import CreateNotifyPartiModal from "@/Pages/Tabs/Tables/Modal/NotifyParti/CreateNotifyPartiModal.vue";
import UpdateNotifyParti from "@/Pages/Tabs/Tables/Modal/NotifyParti/UpdateNotifyParti.vue";
import NoteModal from "@/Pages/Tabs/Tables/Parts/NoteModal.vue";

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
    {text: "Info", value: "other_information"},
    {text: "Notes", value: "internal_note"},
    {text: "-/-", value: "operation", width: 75},
];

const searchItems = [
    {name: 'code', value: 'code'},
    {name: 'name', value: 'name'},
    {name: 'city', value: 'city_name'},
    {name: 'country', value: 'country_name'},
    {name: 'street', value: 'street_names'},
    {name: 'email', value: 'email'},
    {name: 'sales term', value: 'sales_term'},
];

const routes = {
    get: 'notify-parti.get',
    export: '/notify-parti/export/excel',
};

const customTableSlots = [
    'item-other_information',
    'item-internal_note',
    'item-operation',
    'item-streets_name'
];

const separateStreets = (streets) => {
    return streets.split(',');
};
</script>

<template>
    <Head title="Party"/>

    <TableComponent
        :table-title="`Notify Parti`"
        :custom-slots="customTableSlots"
        :routes="routes"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <CreateNotifyPartiModal></CreateNotifyPartiModal>
        </template>

        <template #item-other_information="item">
            <InfoModal :text="item.item.other_information"/>
        </template>

        <template #item-internal_note="item">
            <NoteModal :text="item.item.internal_note"/>
        </template>

        <template #item-streets_name="item">
            <div v-for="street in separateStreets(item.item.streets_name)">{{ street }}</div>
        </template>

        <template  #item-operation="item">
            <UpdateNotifyParti :item="item.item"></UpdateNotifyParti>
            <DeleteButton :path="`notify-parti.delete`" :id="item.item.id"></DeleteButton>
        </template>
    </TableComponent>
</template>
