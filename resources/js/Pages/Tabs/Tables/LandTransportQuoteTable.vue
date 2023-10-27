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
import {provide} from "vue";

const headers = [
    {text: "-/-", value: "operation"},

    {text: "Quote Number", value: "id"},
    {text: "Transport Company", value: "transport_company_name", sortable: true,width: 150},
    {text: "Rate Start Date", value: "rate_start_date", sortable: true,width: 100},
    {text: "Rate End Date", value: "rate_end_date", sortable: true,width: 100},
    {text: "Site", value: "site"},
    {text: "Suburb", value: "suburb"},
    {text: "Equipment", value: "equipment"},
    {text: "Transport Rate", value: "transport_rate"},
    {text: "Wharf Fee", value: "wharf_fee"},
    {text: "Fuel Surcharge", value: "fuel_surcharge"},
    {text: "Energy Surcharge", value: "energy_surcharge"},
    {text: "Booking Fee", value: "booking_fee"},
    {text: "Container Chain Fee", value: "container_chain_fee"},
    {text: "Other Fee", value: "other_fee"},
    {text: "Total Rate Before AU gst", value: "total_rate_before_au_gst",width: 110},
    {text: "Total Rate After AU gst", value: "total_rate_after_au_gst",width: 110},
    {text: "Note", value: "note",width: 75},
    {text: "Supporting Document", value: "attachments",width: 75},
];

const searchItems = [
    {name: 'Transport Company', value: 'transport_companies.name'},
];

const routes = {
    get: 'land.transport.quote.get',
    store: 'land.transport.quote.store',
    delete: 'land.transport.quote.delete',
    update: 'land.transport.quote.update',
    import: 'land.transport.quote.import',
    export: '/land-transport-quote/export/excel',
};

const customTableSlots = [
    'item-operation',
    'item-note',
    'item-attachments',

    // headers
    'header-item.total_rate_before_au_gst',
    'header-item.total_rate_after_au_gst',
];

provide('routes',routes)
</script>

<template>
    <Head title="Land Transport Quote"/>

    <TableComponent
        :multiselect="false"
        :table-title="`Land Transport Quote`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <AddNewLandTransportQuotes/>
        </template>

        <template #header-total_rate_before_au_gst="header">
            <div class="customize-header">Total Rate<div style="font-size: 9px">( Before AU gst )</div></div>
        </template>

        <template #header-total_rate_after_au_gst="header">
            <div>Total Rate<div style="font-size: 9px">( After AU gst )</div></div>
        </template>

        <template #item-note="props">
            <LandTransportQuoteNoteModal
                v-if="props.item.note"
                :note="props.item.note"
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
