<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import OperationShipmentModal from "@/Pages/Tabs/Shipments/Shipment/Modal/OperationShipmentModal.vue";
import CreateShipmentModal from "@/Pages/Tabs/Shipments/Shipment/Modal/CreateShipmentModal.vue";
import {ref,provide} from "vue";
import UMenuIcon from "@/Components/UComponent/UMenuIcon.vue";
import UDatePickerRange from "@/Components/UComponent/Form/UDatePickerRange.vue";
import TimeLineInformComponent from "@/Components/Table/Parts/TimeLineInformComponent.vue";

const headers = [
    {text: "-/-", value: "operation",props:{ disabled: true }},

    {text: "Booking Number", value: "booking_number", sortable: true},
    {text: "Shipping Line", value: "shipping_line_quote.shipping_company.name", sortable: true, sortBy: 'shipping_companies.name'}, // + quote_referance
    {text: "Container", value: "container.name", sortable: true, sortBy: 'containers.name'},
    {text: "Number of Containers", value: "containers_number", sortable: true,width: 100},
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

// name (is shown) value( 1.booking_number (column in table) 2. shippingCompany.name (model relation . table column))
const searchItems = [
    {name: "Booking Number", value: "booking_number"},
    {name: "Shipping Line", value: "shippingLineQuote.shippingCompany.name"},
    {name: "Container", value: "container.name"},
    {name: "Number of Containers", value: "containers_number"},
    {name: "Booking Status", value: "booking_status"},
    {name: "Commodity", value: "commodity.name"},

    {name: "Origin Place", value: "originPlace.name"},
    {name: "Port Loading", value: "portLoading.name"},
    {name: "First Discharge Port", value: "firstDischargePort.name"},
    {name: "Port Destination", value: "portDestination.name"},
    {name: "Terminal", value: "terminal.name"},

    {name: "Vessel Name", value: "vessel.name"},
    {name: "LLOYDS/IMO NO", value: "vessel.imo"},
    {name: "SI Cutoff", value: "si_cutoff"},
    {name: "VGM Cutoff", value: "vgm_cutoff"},
    {name: "FCL Cutoff", value: "fcl_cutoff"},
    {name: "Cargo Cutoff", value: "cargo_cutoff"},
    {name: "Estimated Departure Date", value: "estimated_departure_date"},
    {name: "Shipper", value: "shipper.name"},
    {name: "Consignee", value: "consignee.name"},
    {name: "Notify Party", value: "notifyParty.name"},
];

// specific filter columns
const filterItems = ref({
    etaRange : null,
});

const customTableSlots = [
    'item-operation',
    'item-etas',
    'item-shipping_line',
    'item-shipper',
    'item-consignee',
    'item-notify_party',

    'header-etas',
];

const selectedRow = ref(null);

provide('routes',{
    get: 'shipment.get',
    store: 'shipment.store',
    delete: 'shipment.delete',
    update: 'shipment.update',
    export: '/shipments/export/excel',
});
</script>

<template>
    <Head title="Shipments"/>

    <TableComponent
        :multiselect="false"
        :table-title="`SHIPMENTS`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
        v-model:filters="filterItems"
        @click-row="(item) => selectedRow = item"
    >
        <template #item-information>
            <TimeLineInformComponent
                :title-parts="['booking_number']"
                :current-time-line-key="'shipment_id'"
                :item="selectedRow"
            />
        </template>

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
