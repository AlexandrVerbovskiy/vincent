<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import CreatePurchaseOrderModal from "@/Pages/Tabs/Orders/PurchaseOrder/Modal/CreatePurchaseOrderModal.vue";
import OperationPurchaseOrderModal from "@/Pages/Tabs/Orders/PurchaseOrder/Modal/OperationPurchaseOrderModal.vue";
import UMenuIcon from "@/Components/UComponent/UMenuIcon.vue";
import UDatePickerRange from "@/Components/UComponent/Form/UDatePickerRange.vue";
import {provide, ref} from "vue";
import TimeLineInformComponent from "@/Components/Table/Parts/TimeLineInformComponent.vue";

const headers = [
    {text: "-/-", value: "operation",props:{ disabled: true }},

    {text: "PO Number", value: "po_number", sortable: true,width: 150},
    {text: "Contract Date", value: "contract_date", sortable: true,width: 150},
    {text: "Buyer", value: "buyer", sortable: true, sortBy: 'buyer.name',width: 150},
    {text: "Seller", value: "seller", sortable: true, sortBy: 'seller.name',width: 150},
    {text: "Commodity", value: "products", sortable: true, sortBy: 'products.name',width: 150},
    {text: "Type Of Commodity", value: "type-of-commodity", sortable: true, sortBy: 'typeOfCommodity.name',width: 150},
    {text: "Quantity", value: "quantity",sortable: true,sortBy: 'order_products.quantity',width: 150},
    {text: "Quantity Tolerance (%)", value: "quantity_tolerance", sortable: true,width: 150},
    {text: "Currency", value: "currency.code", sortable: true, sortBy: 'currencies.code',width: 150},
    {text: "Unit Price", value: "unit-price",sortBy: 'order_products.unit_price', sortable: true,width: 150},
    {text: "Unit of Measure", value: "unit_measure.name",width: 150,sortable: true, sortBy: 'unit_measures.name'},
    {text: "Port Loading", value: "port_loading.name", sortable: true, sortBy: 'port_loading.name',width: 150},
    {text: "Latest Date Shipment", value: "latest_date_shipment", sortable: true,width: 150},
    {text: "Origin Country", value: "origin_country.name", sortable: true,sortBy: 'countries.name',width: 150},
    {text: "Loading Requirement", value: "loading", sortable: true,width: 150},
    {text: "Incoterm", value: "incoterm.title", sortable: true, sortBy: 'incoterms.title'},
    {text: "Packing", value: "packing.name", sortable: true, sortBy: 'packings.name', width: 150},
    {text: "Payment", value: "payment.name",sortable: true, sortBy: 'payments.name', width: 150},
    {text: "ETA", value: "etas", width: 200},
];

const searchItems = [
    {name: 'PO Number', value: 'po_number'},
    {name: 'Contract Date', value: 'contract_date'},
    {name: 'Buyer', value: 'buyer.name'},
    {name: 'Seller', value: 'seller.name'},
    {name: 'Commodity', value: 'products.commodity.name'},
    {name: 'Type Of Commodity', value: 'products.typeOfCommodity.name'},
    {name: 'Quantity', value: 'products.quantity'},
    {name: 'Quantity Tolerance', value: 'quantity_tolerance'},
    {name: 'Currency', value: 'currency.code'},

    {name: 'Unit Price', value: 'products.unit_price'},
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

const customTableSlots = [
    'item-operation',

    'item-buyer',
    'item-seller',
    'item-etas',
    'item-products',
    'item-type-of-commodity',
    'item-quantity',
    'item-unit-price',
    'header-etas'
];

const selectedRow = ref(null);

provide('routes',{
    get: 'purchase.order.get',
    store: 'purchase.order.store',
    delete: 'purchase.order.delete',
    update: 'purchase.order.update',
    export: '/purchase-orders/export/excel',
});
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
        @click-row="(item) => selectedRow = item"
    >
        <template #item-information>
            <TimeLineInformComponent
                :title-parts="['po_number']"
                :current-time-line-key="'purchase_order_id'"
                :item="selectedRow"
            />
        </template>

        <template #header-table>
            <CreatePurchaseOrderModal />
        </template>

        <template #item-buyer="props">
            <div v-if="props.item.buyer"> {{ props.item.buyer.name }}</div>
        </template>

        <template #item-seller="props">
            <div v-if="props.item.seller"> {{ props.item.seller.name }}</div>
        </template>

        <template #item-products="props">
            <div v-for="product in props.item.products">
                {{ product.commodity ? product.commodity.name : null }}
            </div>
        </template>

        <template #item-type-of-commodity="props">
            <div v-for="product in props.item.products">
                {{ product.type_of_commodity ? product.type_of_commodity.name : null }}
            </div>
        </template>

        <template #item-quantity="props">
            <div v-for="product in props.item.products">
                {{ product.quantity }}
            </div>
        </template>

        <template #item-unit-price="props">
            <div v-for="product in props.item.products">
                {{ product.unit_price }}
            </div>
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
