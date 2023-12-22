<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import CreateSaleOrderModal from "@/Pages/Tabs/Orders/SaleOrder/Modal/CreateSaleOrderModal.vue";
import OperationSaleOrderModal from "@/Pages/Tabs/Orders/SaleOrder/Modal/OperationSaleOrderModal.vue";
import UMenuIcon from "@/Components/UComponent/UMenuIcon.vue";
import UDatePickerRange from "@/Components/UComponent/Form/UDatePickerRange.vue";
import {ref,provide} from "vue";
import CreateCommercialInvoiceModal
    from "@/Pages/Tabs/Invoices/CommercialInvoice/Modal/CreateCommercialInvoiceModal.vue";
import OperationCommercialInvoiceModal
    from "@/Pages/Tabs/Invoices/CommercialInvoice/Modal/OperationCommercialInvoiceModal.vue";

const headers = [
    {text: "-/-", value: "operation",props:{ disabled: true }},

    { text: "Title", value: "title", sortable: true, width: 150 },
    { text: "Invoice Number", value: "invoice_number", sortable: true, width: 150 },
    { text: "Invoice Issue Date", value: "invoice_issue_date", sortable: true, width: 200 },
    { text: "Contract Number", value: "contract_number", sortable: true, width: 150 },

    { text: "Buyer", value: "buyer.name", sortable: true, width: 150 },
    { text: "Exporter", value: "exporter.name", sortable: true, width: 150 },
    { text: "Consignee", value: "consignee.name", sortable: true, width: 150 },
    { text: "Notify Party", value: "notify_party.name", sortable: true, width: 150 },
    { text: "Shipping Company", value: "shipping_company.name", sortable: true, width: 200 },

    { text: "Origin Country", value: "origin_country.name", sortable: true, width: 200 },
    { text: "Destination Country", value: "destination_country.name", sortable: true, width: 200 },
    { text: "Incoterm", value: "incoterm.id", sortable: true, width: 150 },
    { text: "Vessel", value: "vessel_id", sortable: true, width: 150 },
    { text: "Port Loading", value: "port_loading.name", sortable: true, width: 150 },
    { text: "Port Discharge", value: "port_discharge.name", sortable: true, width: 150 },
    { text: "Port Destination", value: "port_destination.name", sortable: true, width: 150 },

    { text: "Insured Value", value: "insured_value", sortable: true, width: 150 },
    { text: "Mark", value: "mark", sortable: true, width: 150 },
    { text: "Number of Packing", value: "number_of_packing", sortable: true, width: 150 },

    { text: "Unit Measure", value: "unit_measure.name", sortable: true, width: 150 },

    { text: "Description of Goods", value: "description_of_goods", sortable: true, width: 150 },
    { text: "Net Cargo Weight", value: "net_cargo_weight", sortable: true, width: 150 },
    { text: "Unit Price", value: "unit_price", sortable: true, width: 150 },
    { text: "Total Value", value: "total_value", sortable: true, width: 150 },
    { text: "Deposit Paid", value: "deposit_paid", sortable: true, width: 150 },
    { text: "Balance Due", value: "balance_due", sortable: true, width: 150 },

    {text: "ETA", value: "etas", width: 200 },
    { text: "Bank", value: "bank.bank_name", sortable: true, width: 150 },

    { text: "Additional Information", value: "additional_information", sortable: true, width: 150 },
    { text: "LC Number", value: "lc_number", sortable: true, width: 150 },

    // {text: "Port Destination", value: "port_destination.name", sortable: true, sortBy: 'port_destination.name',width: 150},
];

const searchItems = [
    {name: 'Title', value: 'title'},
    {name: 'Invoice Number', value: 'invoice_number'},
    {name: 'Contract Number', value: 'contract_number'},

    {name: 'Buyer', value: 'buyer.name'},
    {name: 'Exporter', value: 'exporter.name'},
    {name: 'Consignee', value: 'consignee.name'},
    {name: 'Notify Party', value: 'notify_party.name'},
    {name: 'Shipping Company', value: 'shipping_company.name'},

    {name: 'Origin Country', value: 'origin_country.name'},

    // {name: 'Commodity', value: 'commodity.name'},
    // {name: 'Quantity', value: 'quantity'},
    // {name: 'Quantity Tolerance', value: 'quantity_tolerance'},
    // {name: 'Container', value: 'container.name'},
    // {name: 'Unit Price', value: 'unit_price'},
    // {name: 'Currency', value: 'currency.code'},
    // {name: 'Unit Measure', value: 'unitMeasure.name'},
    // {name: 'Contract Value', value: 'contract_value'},

    {name: 'Port Discharge', value: 'portDischarge.name'},
    {name: 'Port Destination', value: 'portDestination.name'},
    {name: 'Port Loading', value: 'portLoading.name'},
    // {name: 'Incoterm', value: 'incoterm.code'},
    // {name: 'Packing', value: 'packing.name'},
    // {name: 'Payment', value: 'payment.name'},
    //
    // {name: 'Shipment Schedule', value: 'shipment_schedule'},
    // {name: 'Loading Requirement', value: 'loading_requirement'},
    {name: 'Seller Bank', value: 'sellerBank.bank_name'},
];

const filterItems = ref({
    etaRange : null,
});

const routes = {
    get: 'commercial.invoice.get',
    store: 'commercial.invoice.store',
    delete: 'commercial.invoice.delete',
    update: 'commercial.invoice.update',
    export: '/commercial-invoices/export/excel',
};

const customTableSlots = [
    'item-operation',

    'item-etas',
    'header-etas'
];

provide('routes',routes);
</script>

<template>
    <Head title="Commercial Invoice"/>

    <TableComponent
        :multiselect="false"
        :table-title="`COMMERCIAL INVOICES`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
        v-model:filters="filterItems"
    >
        <template #header-table>
            <CreateCommercialInvoiceModal/>
        </template>

        <template #item-buyer="props" >
            <div v-if="props.item.buyer">{{ props.item.buyer.name }}</div>
        </template>

        <template #item-seller="props">
            <div  v-if="props.item.seller">{{ props.item.seller.name }}</div>
        </template>

        <template #item-etas="props">
            <div v-for="eta in props.item.etas" class="d-flex justify-space-around">
                <div>{{eta.quantity}} {{ props.item.unit_measure.name }} </div>
                <div>{{eta.date}}</div>
            </div>
        </template>

        <template #header-etas="header">
            <div class="filter-column">
                <div class="filter-column-header">
                    <div>
                        ETA
                    </div>

                    <UMenuIcon :icon="'mdi mdi-filter-settings-outline filter-icon'">
                        <UDatePickerRange
                            v-model="filterItems.etaRange"
                            with-header
                        >
                            Select Date Range
                        </UDatePickerRange>
                    </UMenuIcon>
                </div>

            </div>
        </template>

        <template #item-operation="props">
            <OperationCommercialInvoiceModal :item="props.item"/>
        </template>
    </TableComponent>
</template>
