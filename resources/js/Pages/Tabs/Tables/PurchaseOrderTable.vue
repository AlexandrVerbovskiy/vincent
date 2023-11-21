<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import LandTransportQuoteNoteModal from "@/Pages/Tabs/Tables/Parts/Notes/LandTransportQuoteNoteModal.vue";
import CreatePurchaseOrderModal from "@/Pages/Tabs/Tables/Modal/Orders/PurchaseOrder/CreatePurchaseOrderModal.vue";
import OperationPurchaseOrderModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationPurchaseOrderModal.vue";
import UMenuIcon from "@/Components/UComponent/UMenuIcon.vue";
import UDatePickerRange from "@/Components/UComponent/Form/UDatePickerRange.vue";
import {provide, ref, watch} from "vue";

const headers = [
    {text: "-/-", value: "operation",props:{ disabled: true }},

    {text: "PO Number", value: "po_number", sortable: true,width: 150},
    {text: "Contract Date", value: "contract_date", sortable: true,width: 150},
    {text: "Buyer", value: "buyer", sortable: true, sortBy: 'buyer.name',width: 150},
    {text: "Seller", value: "seller", sortable: true, sortBy: 'seller.name',width: 150},
    {text: "Commodity", value: "commodity.name", sortable: true, sortBy: 'commodities.name',width: 150},
    {text: "Quantity", value: "quantity", sortable: true,width: 150},
    {text: "Quantity Tolerance (%)", value: "quantity_tolerance", sortable: true,width: 150},
    {text: "Currency", value: "currency.code", sortable: true, sortBy: 'currencies.code',width: 150},
    {text: "Unit Price", value: "unit_price",width: 150,sortable: true},
    {text: "Unit of Measure", value: "unit_measure.name",width: 150,sortable: true, sortBy: 'unit_measures.name'},
    {text: "Port Loading", value: "port_loading.name", sortable: true, sortBy: 'port_loading.name',width: 150},
    {text: "Latest Date Shipment", value: "latest_date_shipment", sortable: true,width: 150},
    {text: "Origin Country", value: "origin_country.name", sortable: true,sortBy: 'countries.name',width: 150},
    {text: "Loading Requirement", value: "loading", sortable: true,width: 150},
    {text: "Incoterm", value: "incoterm.title", sortable: true, sortBy: 'incoterms.title'},
    {text: "Packing", value: "packing.name", sortable: true, sortBy: 'packings.name', width: 150},
    {text: "Payment", value: "payment.name",sortable: true, sortBy: 'payments.name', width: 150},
    {text: "ETA", value: "etas", width: 200},
    {text: "Note", value: "note"},
];

const searchItems = [
    {name: 'PO Number', value: 'po_number'},
    {name: 'Contract Date', value: 'contract_date'},
    {name: 'Buyer', value: 'buyer.name'},
    {name: 'Seller', value: 'seller.name'},
    {name: 'Commodity', value: 'commodity.name'},
    {name: 'Quantity', value: 'quantity'},
    {name: 'Quantity Tolerance', value: 'quantity_tolerance'},
    {name: 'Currency', value: 'currency.code'},

    {name: 'Unit Price', value: 'unit_price'},
    {name: 'Unit Measure', value: 'unitMeasure.name'},

    {name: 'Port Loadind', value: 'portLoading.name'},
    {name: 'Latest Date Shipment', value: 'latest_date_shipment'},
    {name: "Origin Country", value: "originCountry.name"},
    {name: "Loading Requirement", value: "loading"},

    {name: 'Incoterm', value: 'incoterm.title'},
    {name: 'Packing', value: 'packing.name'},
    {name: 'Payment', value: 'payment.name'},
];

const filterItems = ref({
    etaRange : null,
});

const routes = {
    get: 'purchase.order.get',
    store: 'purchase.order.store',
    delete: 'purchase.order.delete',
    update: 'purchase.order.update',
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

provide('routes',routes);
</script>

<template>
    <Head title="Purchase Orders"/>

    <TableComponent
        :multiselect="false"
        :table-title="`PURCHASE ORDERS`"
        :custom-slots="customTableSlots"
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
            <div v-if="props.item.buyer"> {{ props.item.buyer.name }}</div>
        </template>

        <template #item-seller="props">
            <div v-if="props.item.seller"> {{ props.item.seller.name }}</div>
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
            <OperationPurchaseOrderModal :item="props.item"/>
        </template>
    </TableComponent>
</template>
