<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import OperationLandTransportQuoteModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationLandTransportQuoteModal.vue";
import CreateLandTransportQuoteModal
    from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/LandTransportQuote/CreateLandTransportQuoteModal.vue";
import UpdateLandTransportQuoteModal
    from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/LandTransportQuote/UpdateLandTransportQuoteModal.vue";
import ItemModal from "@/Pages/Tabs/Tables/Parts/ItemModal.vue";

const headers = [
    {text: "Quote Number", value: "quote_number", sortable: true},
    {text: "Transport Company", value: "transport_company", sortable: true},
    {text: "Rate Start Date", value: "rate_start_date", sortable: true},
    {text: "Rate End Date", value: "rate_end_date", sortable: true,width: 200},
    {text: "Item", value: "item"},
    {text: "Supporting Documents", value: "supporting_documents"},
    {text: "-/-", value: "operation"},
];

const searchItems = [
    {name: 'Quote Number', value: 'land_transport_quotes.quote_number'},
    {name: 'Transport Company', value: 'land_transport_quotes.transport_company'},
];

const routes = {
    get: 'land.transport.quote.get',
    export: '/land-transport-quote/export/excel',
};

const customTableSlots = [
    'item-operation',
    'item-item',
    'item-supporting-documents'
];

</script>

<template>
    <Head title="Land Transport Quote"/>

    <TableComponent
        :table-title="`Land Transport Quote`"
        :custom-slots="customTableSlots"
        :routes="routes"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <CreateLandTransportQuoteModal></CreateLandTransportQuoteModal>
        </template>

        <template #item-item="props">
            <ItemModal v-if="props.item.item" :item="props.item"></ItemModal>
        </template>

        <template #item-operation="props">
            <OperationLandTransportQuoteModal :item="props.item"></OperationLandTransportQuoteModal>
        </template>
    </TableComponent>
</template>
