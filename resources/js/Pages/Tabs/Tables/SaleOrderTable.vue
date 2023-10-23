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
import UDialogLink from "@/Components/UComponent/UDialogLink.vue";
import UMenu from "@/Components/UComponent/UMenuIcon.vue";
import UMenuIcon from "@/Components/UComponent/UMenuIcon.vue";
import UDatePickerRange from "@/Components/Form/UDatePickerRange.vue";
import {ref, watch} from "vue";

const headers = [
    {text: "Title", value: "title", sortable: true},
    {text: "Contract Number", value: "contract_number", sortable: true},
    {text: "Buyer", value: "buyer", sortable: true, sortBy: 'buyer.name'},
    {text: "Seller", value: "seller", sortable: true, sortBy: 'seller.name'},
    {text: "Commodity", value: "commodity.name", sortable: true, sortBy: 'commodities.name'},
    {text: "Quantity", value: "quantity", sortable: true},
    {text: "Quantity Tolerance", value: "quantity_tolerance", sortable: true},
    {text: "Container", value: "container.name", sortable: true, sortBy: 'containers.name'},
    {text: "Unit Price", value: "unit_price", sortable: true},
    {text: "Currency", value: "currency.code", sortable: true, sortBy: 'currencies.code'},
    {text: "Unit Measure", value: "unit_measure.name"},
    {text: "Total Value", value: "total_value", sortable: true},
    {text: "Contract Value", value: "contract_value", sortable: true},
    {text: "Port Discharge", value: "port_discharge.name", sortable: true, sortBy: 'port_discharge.name'},
    {text: "Port Destination", value: "port_destination.name", sortable: true, sortBy: 'port_destination.name'},
    {text: "Incoterm", value: "incoterm.code", sortable: true, sortBy: 'incoterms.code'},
    {text: "Packing", value: "packing.name", width: 150, sortable: true, sortBy: 'packings.name'},
    {text: "Payment", value: "payment.name", width: 150,sortable: true, sortBy: 'payments.name'},
    {text: "Payment Term", value: "payment_term.name", width: 150,sortable: true, sortBy: 'payment_terms.name'},
    {text: "ETA", value: "etas", width: 200},
    {text: "Shipment Schedule", value: "shipment_schedule",width: 100},
    {text: "Loading Requirement", value: "loading_requirement"},
    {text: "Seller Bank", value: "seller_bank.bank_name"},
    {text: "Note", value: "note"},
    {text: "-/-", value: "operation"},
];

const searchItems = [
    {name: 'Title', value: 'sale_orders.title'},
    {name: 'Contract Number', value: 'sale_orders.contract_number'},
    {name: 'Buyer', value: 'buyer.name'},
    {name: 'Seller', value: 'seller.name'},
    {name: 'Commodity', value: 'commodities.name'},
    {name: 'Quantity', value: 'sale_orders.quantity'},
    {name: 'Quantity Tolerance', value: 'sale_orders.quantity_tolerance'},
    {name: 'Container', value: 'containers.name'},
    {name: 'Unit Price', value: 'sale_orders.unit_price'},
    {name: 'Currency', value: 'currencies.code'},
    {name: 'Total Value', value: 'sale_orders.total_Value'},
    {name: 'Port Discharge', value: 'port_discharge.name'},
    {name: 'Port Destination', value: 'port_destination.name'},
    {name: 'Incoterm', value: 'incoterms.code'},
    {name: 'Packing', value: 'packings.name'},
    {name: 'Payment', value: 'payments.name'},
    {name: 'Payment Term', value: 'payment_terms.name'},
];

const filterItems = ref({
    etaRange : null,
});

const routes = {
    get: 'sale.order.get',
    export: '/sale-orders/export/excel',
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
    <Head title="Sale Orders"/>

    <TableComponent
        :multiselect="false"
        :table-title="`SALE ORDERS`"
        :custom-slots="customTableSlots"
        :routes="routes"
        :search-items="searchItems"
        :headers="headers"
        v-model:filters="filterItems"
    >
        <template #header-table>
            <CreateSaleOrderModal/>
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
            <OperationSaleOrderModal :item="props.item"/>
        </template>
    </TableComponent>
</template>
