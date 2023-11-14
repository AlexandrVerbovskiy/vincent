<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import LandTransportQuoteNoteModal from "@/Pages/Tabs/Tables/Parts/Notes/LandTransportQuoteNoteModal.vue";
import CreateSaleOrderModal from "@/Pages/Tabs/Tables/Modal/Orders/SaleOrder/CreateSaleOrderModal.vue";
import OperationSaleOrderModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationSaleOrderModal.vue";
import UMenuIcon from "@/Components/UComponent/UMenuIcon.vue";
import UDatePickerRange from "@/Components/Form/UDatePickerRange.vue";
import {ref,provide} from "vue";
import usePrinter from "@/Components/composables/printer.js";
import UpdateSaleOrderModal from "@/Pages/Tabs/Tables/Modal/Orders/SaleOrder/UpdateSaleOrderModal.vue";
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";

const headers = [
    {text: "-/-", value: "operation"},

    {text: "Title", value: "title", sortable: true,width: 150},
    {text: "Contract Number", value: "contract_number", sortable: true,width: 150},
    {text: "Contract Date", value: "contract_date", sortable: true,width: 150},
    {text: "Buyer", value: "buyer", sortable: true, sortBy: 'buyer.name',width: 150},
    {text: "Seller", value: "seller", sortable: true, sortBy: 'seller.name',width: 150},
    {text: "Commodity", value: "commodity.name", sortable: true, sortBy: 'commodities.name',width: 150},
    {text: "Quantity", value: "quantity", sortable: true,width: 150},
    {text: "Quantity Tolerance (%)", value: "quantity_tolerance", sortable: true,width: 150},
    {text: "Container", value: "container.name", sortable: true, sortBy: 'containers.name',width: 150},
    {text: "Unit Price", value: "unit_price", sortable: true,width: 150},
    {text: "Currency", value: "currency.code", sortable: true, sortBy: 'currencies.code',width: 150},
    {text: "Unit of Measure", value: "unit_measure.name", sortable: true,sortBy: 'unit_measures.name',width: 150},
    {text: "Contract Value", value: "contract_value", sortable: true,width: 150},
    {text: "Port Destination", value: "port_destination.name", sortable: true, sortBy: 'port_destination.name',width: 150},
    {text: "Port Loading", value: "port_loading.name", sortable: true, sortBy: 'port_loading.name',width: 150},
    {text: "Incoterm", value: "incoterm.code", sortable: true, sortBy: 'incoterms.code'},
    {text: "Packing", value: "packing.name", sortable: true, sortBy: 'packings.name', width: 150,},
    {text: "Payment", value: "payment.name",sortable: true, sortBy: 'payments.name', width: 150,},
    {text: "ETA", value: "etas", width: 200 },
    {text: "Shipment Schedule", value: "shipment_schedule", sortable: true,width: 100},
    {text: "Loading Requirement", value: "loading_requirement", sortable: true,width: 150},
    {text: "Seller Bank", value: "seller_bank.bank_name", sortable: true,width: 150},
    {text: "Note", value: "note"},
];

const searchItems = [
    {name: 'Title', value: 'saleOrder.title'},
    {name: 'Contract Number', value: 'contract_number'},
    {name: 'Buyer', value: 'buyer.name'},
    {name: 'Seller', value: 'seller.name'},
    {name: 'Commodity', value: 'commodity.name'},
    {name: 'Quantity', value: 'quantity'},
    {name: 'Quantity Tolerance', value: 'quantity_tolerance'},
    {name: 'Container', value: 'container.name'},
    {name: 'Unit Price', value: 'unit_price'},
    {name: 'Currency', value: 'currency.code'},
    {name: 'Unit Measure', value: 'unitMeasure.name'},
    {name: 'Contract Value', value: 'contract_value'},

    {name: 'Port Destination', value: 'portDestination.name'},
    {name: 'Port Loading', value: 'portLoading.name'},
    {name: 'Incoterm', value: 'incoterm.code'},
    {name: 'Packing', value: 'packing.name'},
    {name: 'Payment', value: 'payment.name'},

    {name: 'Shipment Schedule', value: 'shipment_schedule'},
    {name: 'Loading Requirement', value: 'loading_requirement'},
    {name: 'Seller Bank', value: 'sellerBank.bank_name'},
];

const filterItems = ref({
    etaRange : null,
});

const routes = {
    get: 'sale.order.get',
    store: 'sale.order.store',
    delete: 'sale.order.delete',
    update: 'sale.order.update',
    export: '/sale-orders/export/excel',
};

const {doPrint} = usePrinter();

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
    <Head title="Sale Orders"/>

    <TableComponent
        :multiselect="false"
        :table-title="`SALE ORDERS`"
        :custom-slots="customTableSlots"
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
            <div class="text-center">
                <v-menu
                    open-on-hover
                    location="start"
                >
                    <template v-slot:activator="{ activator }">
                <span
                    style="font-size: 24px;"
                    class="mdi mdi-dots-vertical hover-item"
                    v-bind="activator"
                ></span>
                    </template>

                    <v-list>

                        <v-list-item>
                            <div class="operation-item-container">

                                <div class="operation-item">
                                    <div style="margin-right: 11px;">Export</div>
                                                                <div @click="doPrint(`/sale-orders/export/word/${props.item.id}`)" style="font-size: 24px" class="mdi mdi-file-download-outline hover-item"></div>
                                </div>

                                <div class="operation-item">
                                    <div style="margin-right: 11px;">Update</div>
                                                                <UpdateSaleOrderModal :item="props.item"/>
                                </div>

                                <div class="operation-item">
                                    <div style="margin-right: 11px;">Delete</div>
                                                                <DeleteButton :id="props.item.id"/>
                                </div>
                            </div>
                        </v-list-item>
                    </v-list>
                </v-menu>
            </div>
        </template>
    </TableComponent>
</template>
