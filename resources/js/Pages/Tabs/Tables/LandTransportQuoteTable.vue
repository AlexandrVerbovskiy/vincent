<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import OperationLandTransportQuoteModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationLandTransportQuoteModal.vue";
import CreateLandTransportQuoteModal from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/LandTransportQuote/CreateLandTransportQuoteModal.vue";
import ItemModal from "@/Pages/Tabs/Tables/Parts/ItemModal.vue";
import AttachmentsModal from "@/Pages/Tabs/Tables/Parts/AttachmentsModal.vue";
import LandTransportQuoteNoteModal from "@/Pages/Tabs/Tables/Parts/Notes/LandTransportQuoteNoteModal.vue";
import ImportLandTransportQuotes
    from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/LandTransportQuote/ImportLandTransportQuotes.vue";
import AddNewLandTransportQuotes
    from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/LandTransportQuote/AddNewLandTransportQuotes.vue";

const headers = [
    {text: "Quote Number", value: "id"},
    {text: "Transport Company", value: "transport_company_name", sortable: true},
    {text: "Rate Start Date", value: "rate_start_date", sortable: true,width: 100},
    {text: "Rate End Date", value: "rate_end_date", sortable: true,width: 100},
    {text: "Site", value: "item.site"},
    {text: "Suburb", value: "item.suburb"},
    {text: "Equipment", value: "item.equipment"},
    {text: "Transport Rate", value: "item.transport_rate"},
    {text: "Wharf Fee", value: "item.wharf_fee"},
    {text: "Fuel Surcharge", value: "item.fuel_surcharge"},
    {text: "Energy Surcharge", value: "item.energy_surcharge"},
    {text: "Booking Fee", value: "item.booking_fee"},
    {text: "Container Chain Fee", value: "item.container_chain_fee"},
    {text: "Other Fee", value: "item.other_fee"},
    {text: "Total Rate Before AU gst", value: "item.total_rate_before_au_gst",width: 110},
    {text: "Total Rate After AU gst", value: "item.total_rate_after_au_gst",width: 110},
    {text: "Note", value: "item.note",width: 75},
    {text: "Supporting Documents", value: "attachments",width: 75},
    {text: "-/-", value: "operation"},
];

const searchItems = [
    {name: 'Transport Company', value: 'transport_companies.name'},
];

const routes = {
    get: 'land.transport.quote.get',
    export: '/land-transport-quote/export/excel',
};

const customTableSlots = [
    'item-operation',
    'item-item',
    'item-attachments',
    'item-item.note',

    // headers
    'header-item.total_rate_before_au_gst',
    'header-item.total_rate_after_au_gst',
];

</script>

<template>
    <Head title="Land Transport Quote"/>

    <TableComponent
        :multiselect="false"
        :table-title="`Land Transport Quote`"
        :custom-slots="customTableSlots"
        :routes="routes"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <AddNewLandTransportQuotes/>
        </template>

        <template #header-item.total_rate_before_au_gst="header">
            <div class="customize-header">Total Rate<div style="font-size: 9px">( Before AU gst )</div></div>
        </template>

        <template #header-item.total_rate_after_au_gst="header">
            <div>Total Rate<div style="font-size: 9px">( After AU gst )</div></div>
        </template>

        <template #item-item="props">
            <ItemModal v-if="props.item.item" :item="props.item"></ItemModal>
        </template>

        <template #item-item.note="props">
            <LandTransportQuoteNoteModal
                v-if="props.item.item.note"
                :note="props.item.item.note"
            />
        </template>

        <template #item-attachments="props">
            <AttachmentsModal v-if="props.item.attachments.length > 0" :attachments="props.item.attachments"></AttachmentsModal>
        </template>

        <template #item-operation="props">
            <OperationLandTransportQuoteModal :item="props.item"></OperationLandTransportQuoteModal>
        </template>
    </TableComponent>
</template>
