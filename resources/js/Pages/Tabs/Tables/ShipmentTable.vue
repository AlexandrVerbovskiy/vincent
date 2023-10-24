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
import UDialogPersistent from "@/Components/Dialogs/UDialogPersistent.vue";
import UDialogLink from "@/Components/UComponent/UDialogLink.vue";
import OperationShipmentModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationShipmentModal.vue";
import CreateShipmentModal from "@/Pages/Tabs/Tables/Modal/Shipment/CreateShipmentModal.vue";
import {ref} from "vue";
import UMenuIcon from "@/Components/UComponent/UMenuIcon.vue";
import UDatePickerRange from "@/Components/Form/UDatePickerRange.vue";

const headers = [
    {text: "-/-", value: "operation"},

    {text: "Booking Number", value: "booking_number", sortable: true},
    {text: "Shipping Line", value: "shipping_line_quote.shipping_company.name", sortable: true, sortBy: 'shipping_companies.name'}, // + quote_referance
    {text: "Container", value: "container.name", sortable: true, sortBy: 'containers.name'},
    {text: "Booking Status", value: "booking_status", sortable: true},
    {text: "Commodity", value: "commodity.name", sortable: true, sortBy: 'commodities.name'},
    {text: "Estimated Departure Date", value: "estimated_departure_date", sortable: true,width: 100},
    {text: "ETA", value: "etas", width: 200},
    {text: "Origin Place", value: "origin_place.name", sortable: true,sortBy: 'countries.name'},
    {text: "Port Loading", value: "port_loading.name", sortable: true, sortBy: 'port_loading.name'},
    {text: "First Discharge Port", value: "first_discharge_port.name",sortable: true, sortBy: 'first_discharge_port.name'},
    {text: "Port Destination", value: "port_destination.name", sortable: true, sortBy: 'port_destination.name'},
    {text: "Empty Depot", value: "empty_depot.name", sortable: true,sortBy: 'depots.name'},
    {text: "Terminal", value: "terminal.name", sortable: true,sortBy: 'terminals.name'},
    {text: "Vessel Name", value: "vessel.name", sortable: true, sortBy: 'vessels.name'},
    {text: "LLOYDS/IMO NO", value: "vessel.imo", sortable: true, sortBy: 'vessels.imo'},
    {text: "SI Cutoff", value: "si_cutoff", sortable: true,width: 100},
    {text: "VGM Cutoff", value: "vgm_cutoff", sortable: true,width: 100},
    {text: "FCL Cutoff", value: "fcl_cutoff", sortable: true,width: 100},
    {text: "Cargo Cutoff", value: "cargo_cutoff", sortable: true,width: 100},

    {text: "Rate", value: "shipping_line.rate_information.amount", width: 100,sortable: true, sortBy: 'rate_informations.amount'},

    {text: "Shipper", value: "shipper", width: 100,sortable: true, sortBy: 'shipper.name'},
    {text: "Consignee", value: "consignee", width: 100,sortable: true, sortBy: 'consignee.name'},
    {text: "Notify Party", value: "notify_party", width: 100,sortable: true, sortBy: 'notify_party.name'},

];

const searchItems = [
    {name: "Booking Number", value: "booking_number"},
    {name: "Shipping Line", value: "shipping_companies.name"},
    {name: "Container", value: "containers.name"},
    {name: "Containers Number", value: "containers_number"},
    {name: "Booking Status", value: "booking_status"},
    {name: "Commodity", value: "commodities.name"},

    {name: "Origin Place", value: "origin_place.name"},
    {name: "Port Loading", value: "ports.name"},
    {name: "First Discharge Port", value: "ports.name"},
    {name: "Port Destination", value: "ports.name"},
    {name: "Empty Depot", value: "depots.name"},
    {name: "Terminal", value: "terminals.name"},

    {name: "Vessel Name", value: "vessel_code_liners.name"},
    {name: "LLOYDS/IMO NO", value: "vessel_code_liners.imo"},
    {name: "SI Cutoff", value: "si_cutoff"},
    {name: "VGM Cutoff", value: "vgm_cutoff"},
    {name: "FCL Cutoff", value: "fcl_cutoff"},
    {name: "Cargo Cutoff", value: "cargo_cutoff"},
    {name: "Estimated Departure Date", value: "estimated_departure_date"},
    {name: "Shipper", value: "shipper.name"},
    {name: "Consignee", value: "consignee.name"},
    {name: "Notify Party", value: "notify_party.name"},
];

const filterItems = ref({
    etaRange : null,
});

const routes = {
    get: 'shipment.get',
    export: '/shipments/export/excel',
};

const customTableSlots = [
    'item-operation',
    'item-etas',
    'item-shipping_line',
    'item-shipper',
    'item-consignee',
    'item-notify_party',

    'header-etas',
];

</script>

<template>
    <Head title="Shipments"/>

    <TableComponent
        :multiselect="false"
        :table-title="`SHIPMENTS`"
        :custom-slots="customTableSlots"
        :routes="routes"
        :search-items="searchItems"
        :headers="headers"
        v-model:filters="filterItems"
    >
        <template #header-table>
            <CreateShipmentModal/>
        </template>

        <template #item-shipping_line="props">
            <div v-if="props.item.shipping_line">
                {{props.item.shipping_line.shipping_company.name}}
            </div>
<!--            <UDialogLink-->
<!--                :title="props.item.shipping_line.shipping_company.name"-->
<!--            >-->
<!--                {{props.item.shipping_line.shipping_company}}-->
<!--            </UDialogLink>-->
        </template>

        <template #item-shipper="props">
            <div v-if="props.item.shipper">
                {{props.item.shipper.name}}
            </div>

<!--            <UDialogLink-->
<!--                :title="props.item.shipper.name"-->
<!--            >-->
<!--                {{props.item.shipper}}-->
<!--            </UDialogLink>-->
        </template>

        <template #item-consignee="props">
            <div v-if="props.item.consignee">
                {{props.item.consignee.name}}
            </div>

<!--            <UDialogLink-->
<!--                :title="props.item.consignee.name"-->
<!--            >-->
<!--                {{props.item.consignee}}-->
<!--            </UDialogLink>-->
        </template>

        <template #item-notify_party="props">
            <div v-if="props.item.notify_party">
                {{props.item.notify_party.name}}
            </div>

<!--            <UDialogLink-->
<!--                :title="props.item.notify_party.name"-->
<!--            >-->
<!--                {{props.item.notify_party}}-->
<!--            </UDialogLink>-->
        </template>

        <template #item-etas="props">
            <div v-for="eta in props.item.etas" class="d-flex justify-space-around">
                <div>{{eta.quantity}}</div>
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
            <OperationShipmentModal :item="props.item"/>
        </template>
    </TableComponent>
</template>
