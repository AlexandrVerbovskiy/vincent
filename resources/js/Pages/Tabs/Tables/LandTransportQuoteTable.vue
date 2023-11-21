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
    {text: "-/-", value: "operation",props:{ disabled: true }},

    {text: "Quote Number", value: "quote_number"},
    {text: "Transport Company", value: "transport_company.name", sortable: true, sortBy: 'transport_companies.name', width: 150},
    {text: "Rate Start Date", value: "rate_start_date", sortable: true,width: 100},
    {text: "Rate End Date", value: "rate_end_date", sortable: true,width: 100},
    {text: "Site", value: "site",sortable: true},
    {text: "Suburb", value: "suburb",sortable: true},
    {text: "Equipment", value: "equipment",sortable: true},
    {text: "Total Rate Before AU gst", value: "total_rate_before_au_gst",sortable: true,width: 110},
    {text: "Total Rate After AU gst", value: "total_rate_after_au_gst",sortable: true,width: 110},
    {text: "Transport Rate", value: "transport_rate",sortable: true},
    {text: "Wharf Fee", value: "wharf_fee",sortable: true},
    {text: "Fuel Surcharge", value: "fuel_surcharge",sortable: true},
    {text: "Energy Surcharge", value: "energy_surcharge",sortable: true},
    {text: "Booking Fee", value: "booking_fee",sortable: true},
    {text: "Container Chain Fee", value: "container_chain_fee",sortable: true},
    {text: "Other Fee", value: "other_fee",sortable: true},
    {text: "Note", value: "note",width: 75},
    {text: "Supporting Document", value: "attachments",width: 75},
];

const searchItems = [
    {name: 'Quote Number', value: 'quote_number'},
    {name: 'Transport Company', value: 'transportCompany.name'},

    {name: 'Rate Start Date', value: 'rate_start_date'},
    {name: 'Rate End Date', value: 'rate_end_date'},
    {name: 'Site', value: 'site'},
    {name: 'Suburb', value: 'suburb'},
    {name: 'Equipment', value: 'equipment'},
    {name: 'Transport Rate', value: 'transport_rate'},
    {name: 'Wharf Fee', value: 'wharf_fee'},
    {name: 'Fuel Surcharge', value: 'fuel_surcharge'},
    {name: 'Energy Surcharge', value: 'energy_surcharge'},
    {name: 'Booking Fee', value: 'booking_fee'},
    {name: 'Container Chain Fee', value: 'container_chain_fee'},
    {name: 'Other Fee', value: 'other_fee'},
    {name: 'Total Rate Before AU gst', value: 'total_rate_before_au_gst'},
    {name: 'Total Rate After AU gst', value: 'total_rate_after_au_gst'},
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
