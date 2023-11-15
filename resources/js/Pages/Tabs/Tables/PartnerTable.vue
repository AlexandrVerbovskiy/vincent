<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import OperationModal from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationModal.vue";
import CreatePartnerModal from "@/Pages/Tabs/Tables/Modal/Partner/CreatePartnerModal.vue";
import UpdatePartner from "@/Pages/Tabs/Tables/Modal/Partner/UpdatePartner.vue";
import {provide} from "vue";
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";

const headers = [
    {text: "-/-", value: "operation"},

    {text: "Partner Code", value: "partner_code", sortable: true, width: 150},
    {text: "Name", value: "name", sortable: true, width: 150},
    {text: "City", value: "city.name", sortable: true,sortBy: 'cities.name', width: 150},
    {text: "Country", value: "country.name", sortable: true, sortBy: 'countries.name',width: 150},
    {text: "Post Code", value: "post_code", sortable: true, width: 150},
    {text: "Street", value: "street_names", sortable: true, width: 150},
    {text: "Email", value: "email", sortable: true, width: 250},
    {text: "Phone", value: "phone", sortable: true, width: 150},
    {text: "Fax", value: "fax", width: 150},
    {text: "Sales Term", value: "sales_term", sortable: true, width: 150},
    {text: "Party Type", value: "type_names",sortBy: 'types.title', sortable: true, width: 150},
];

const searchItems = [
    {name: 'Partner Code', value: 'partner_code'},
    {name: 'Name', value: 'partner.name'},
    {name: 'City', value: 'city.name'},
    {name: 'Country', value: 'country.name'},
    {name: 'Post Code', value: 'post_code'},
    {name: 'Street', value: 'streets.name'},
    {name: 'Email', value: 'email'},
    {name: 'Phone', value: 'phone'},
    {name: 'Fax', value: 'fax'},
    {name: 'Sales Term', value: 'sales_term'},
    {name: 'Party Type', value: 'types.title'},
];

const routes = {
    get: 'partner.get',
    store: 'partner.store',
    delete: 'partner.delete',
    update: 'partner.update',
    export: '/partners/export/excel',
};

const customTableSlots = [
    'item-other_information',
    'item-internal_note',
    'item-operation',
    'item-street_names',
    'item-type_names'
];

const checkbox = [
    'suppliers',
    'shipping lines',
];

provide('routes',routes);
provide('expectedTypes', checkbox);
</script>

<template>
    <Head title="Partners"/>

    <TableComponent
        :multiselect="false"
        :checkbox="true"
        :expected-types="checkbox"
        :table-title="`Partners`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <CreatePartnerModal/>
        </template>

        <template #item-street_names="item">
            <div v-for="street in item.item.streets">{{ street.name }}</div>
        </template>

        <template #item-type_names="item">
            <div v-for="type in item.item.types">{{ type.title }}</div>
        </template>

        <template #item-operation="item">
<!--            <OperationModal :item="item.item">-->
<!--                <template #update>-->
<!--                    <UpdatePartner :item="item.item"></UpdatePartner>-->
<!--                </template>-->
<!--                <template #delete>-->
<!--                    <DeleteButton :id="item.item.id"></DeleteButton>-->
<!--                </template>-->
<!--            </OperationModal>-->
        </template>
    </TableComponent>
</template>
