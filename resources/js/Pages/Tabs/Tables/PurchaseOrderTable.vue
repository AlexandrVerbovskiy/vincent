<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import OperationLandTransportQuoteModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationLandTransportQuoteModal.vue";
import CreateLandTransportQuoteModal
    from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/LandTransportQuote/CreateLandTransportQuoteModal.vue";
import ItemModal from "@/Pages/Tabs/Tables/Parts/ItemModal.vue";
import AttachmentsModal from "@/Pages/Tabs/Tables/Parts/AttachmentsModal.vue";
import LandTransportQuoteNoteModal from "@/Pages/Tabs/Tables/Parts/Notes/LandTransportQuoteNoteModal.vue";
import ImportLandTransportQuotes
    from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/LandTransportQuote/ImportLandTransportQuotes.vue";
import AddNewLandTransportQuotes
    from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/LandTransportQuote/AddNewLandTransportQuotes.vue";
import CreateSaleOrderModal from "@/Pages/Tabs/Tables/Modal/Orders/SaleOrder/CreateSaleOrderModal.vue";
import OperationSaleOrderModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationSaleOrderModal.vue";
import CreatePurchaseOrderModal from "@/Pages/Tabs/Tables/Modal/Orders/PurchaseOrder/CreatePurchaseOrderModal.vue";
import OperationPurchaseOrderModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationPurchaseOrderModal.vue";
import UMenuIcon from "@/Components/UComponent/UMenuIcon.vue";
import UDatePickerRange from "@/Components/Form/UDatePickerRange.vue";
import {ref} from "vue";

const headers = [
    {text: "-/-", value: "operation"},

    {text: "PO Number", value: "po_number", sortable: true},
    {text: "Contract Date", value: "contract_date", sortable: true},
    {text: "Buyer", value: "buyer", sortable: true, sortBy: 'buyer.name'},
    {text: "Seller", value: "seller", sortable: true, sortBy: 'seller.name'},
    {text: "Commodity", value: "commodity.name", sortable: true, sortBy: 'commodities.name'},
    {text: "Quantity", value: "quantity", sortable: true},
    {text: "Quantity Tolerance", value: "quantity_tolerance", sortable: true},
    {text: "Currency", value: "currency.code", sortable: true, sortBy: 'currencies.code'},
    {text: "Unit Price", value: "unit_price"},
    {text: "Unit Measure", value: "unit_measure.name"},
    {text: "Port Loading", value: "port_loading.name", sortable: true, sortBy: 'port_loading.name'},
    {text: "Latest Date Shipment", value: "latest_date_shipment", sortable: true},
    {text: "Origin Country", value: "origin_country.name", sortable: true,sortBy: 'countries.name'},
    {text: "Loading Requirement", value: "loading", sortable: true},
    {text: "Incoterm", value: "incoterm.title", sortable: true, sortBy: 'incoterms.title'},
    {text: "Packing", value: "packing.name", width: 150, sortable: true, sortBy: 'packings.name'},
    {text: "Payment", value: "payment.name", width: 150,sortable: true, sortBy: 'payments.name'},
    {text: "Payment Term", value: "payment_term.name", width: 150,sortable: true, sortBy: 'payment_terms.name'},
    {text: "ETA", value: "etas", width: 200},
    {text: "Note", value: "note"},
];

const searchItems = [
    {name: 'Contract Date', value: 'purchase_orders.contract_number'},
    {name: 'Buyer', value: 'buyer.name'},
    {name: 'Seller', value: 'seller.name'},
    {name: 'Commodity', value: 'commodities.name'},
    {name: 'Quantity', value: 'purchase_orders.quantity'},
    {name: 'Quantity Tolerance', value: 'purchase_orders.quantity_tolerance'},
    {name: 'Currency', value: 'currencies.code'},
    {name: 'Port Loadind', value: 'port_loading.name'},
    {name: "Origin Country", value: "countries.name"},
    {name: 'Incoterm', value: 'incoterms.code'},
    {name: 'Packing', value: 'packings.name'},
    {name: 'Payment', value: 'payments.name'},
    {name: 'Payment Term', value: 'payment_terms.name'},
];

const filterItems = ref({
    etaRange : null,
});

const routes = {
    get: 'purchase.order.get',
    export: '/purchase-orders/export/excel',
};

const customTableSlots = [
    'item-operation',
    'item-note',

    'item-buyer',
    'item-seller',
    'item-etas',
    'header-etas'
];
</script>

<template>
    <Head title="Purchase Orders"/>

    <TableComponent
        :multiselect="false"
        :table-title="`PURCHASE ORDERS`"
        :custom-slots="customTableSlots"
        :routes="routes"
        :search-items="searchItems"
        :headers="headers"
        v-model:filters="filterItems"
    >
        <template #header-table>
            <CreatePurchaseOrderModal />
        </template>

        <template #item-note="props">
            <LandTransportQuoteNoteModal
                v-if="props.item.note"
                :note="props.item.note"
            />
        </template>

        <template #item-buyer="props">
            {{ props.item.buyer.name }}
        </template>

        <template #item-seller="props">
            {{ props.item.seller.name }}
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
                        >
                            Select Date Range
                        </UDatePickerRange>
                    </UMenuIcon>
                </div>

            </div>
        </template>

        <template #item-operation="props">
            <OperationPurchaseOrderModal :item="props.item"/>
        </template>
    </TableComponent>
</template>
