<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import OperationShippingLineModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationShippingLineModal.vue";
import CreateShippingLineModal from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/ShippingLineQuote/CreateShippingLineModal.vue";
import RateInformationModal from "@/Pages/Tabs/Tables/Parts/RateInformationModal.vue";
import InfoModal from "@/Pages/Tabs/Tables/Parts/InfoModal.vue";
import AddNewShippingLineQuotes
    from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/ShippingLineQuote/AddNewShippingLineQuotes.vue";
import {provide} from "vue";

const headers = [
    {text: "-/-", value: "operation",props:{ disabled: true }},

    {text: "Shipping Line Сode", value: "shipping_company.code", sortable: true, sortBy: 'shipping_companies.code', width: 150},
    {text: "Shipping Line Name", value: "shipping_company.name", sortable: true, sortBy: 'shipping_companies.name', width: 150},
    {text: "Rate Start Date", value: "rate_start_date", sortable: true,sortBy: 'countries.name', width: 150},
    {text: "Rate End Date", value: "rate_end_date", sortable: true,sortBy: 'countries.name', width: 150},
    {text: "Quote Contract Reference", value: "quote_contract_reference", sortable: true, width: 150},
    {text: "Routing Party", value: "routing_party", sortable: true, width: 150},
    {text: "Commodity", value: "commodity", sortable: true, width: 150},
    {text: "Overall Freight Rate", value: "overall_freight_rate", sortable: true, width: 75 },
    {text: "Currency", value: "currency.code", sortable: true, sortBy: 'currencies.code', width: 150},

    {text: "Load Port", value: "load_port.name",sortable: true, sortBy: 'loadPort.name', width: 150},
    {text: "Transshipment Port", value: "transshipment_port.name", sortBy: 'transshipmentPort.name', sortable: true, width: 150},
    {text: "Destination Port", value: "destination_port.name", sortBy: 'destinationPort.name', sortable: true, width: 150},

    {text: "Container Size", value: "container_size", sortable: true, width: 150},
    {text: "Container Type", value: "container_type", sortable: true, width: 150},
    {text: "Origin Country", value: "origin_country", sortable: true, width: 150},
    {text: "Destination Country", value: "destination_country", sortable: true, width: 150},
    {text: "Email", value: "shipping_company.email", sortable: true, sortBy: 'shipping_companies.email', width: 150},
    {text: "Phone", value: "shipping_company.phone", sortable: true, sortBy: 'shipping_companies.phone',width: 150},

    // {text: "SEA", value: "sea.value", sortable: true, width: 75 },
    // {text: "Bunker", value: "bunker.value", sortable: true, width: 75 },
    // {text: "OTHC", value: "othc.value", sortable: true, width: 75 },
    // {text: "Carrier Security Fee", value: "carrier_security_fee.value", sortable: true, width: 75 },
    // {text: "EMS/SCC", value: "ems_scc.value", sortable: true, width: 75 },
    // {text: "Destination Land Freight", value: "destination_land_freight.value", sortable: true, width: 75 },
    // {text: "Document Fee", value: "document_fee.value", sortable: true, width: 75 },
    // {text: "Destination THC", value: "destination_thc.value", sortable: true, width: 75 },
    // {text: "Destination Doc Fee", value: "destination_doc_fee.value", sortable: true, width: 75 },
    // {text: "Equipment Maintenance Fee", value: "equipment_maintenance_fee.value", sortable: true, width: 75 },
    // {text: "Cleaning Charge Destination", value: "cleaning_charge_destination.value", sortable: true, width: 75 },
    // {text: "Customs Doc Fee Destination", value: "customs_doc_fee_destination.value", sortable: true, width: 75 },
    // {text: "Local Supplementary Charge Dest", value: "local_supplementary_charge_dest.value", sortable: true, width: 75 },
    // {text: "Cargo Release Fee", value: "cargo_release_fee.value", sortable: true, width: 75 },
    // {text: "Sealing Charge Destination", value: "sealing_charge_destination.value", sortable: true, width: 75 },
    // {text: "Tax Import", value: "tax_import.value", sortable: true, width: 75 },

    {text: "Description", value: 'description'},
];

const searchItems = [
    {name: 'Shipping Line Сode', value: 'shippingCompany.code'},
    {name: 'Shipping Line Name', value: 'shippingCompany.name'},
    {name: 'Email', value: 'shippingCompany.email'},
    {name: 'Phone', value: 'shippingCompany.phone'},

    {name: 'Rate Start Date', value: 'rate_start_date'},
    {name: 'Rate End Date', value: 'rate_end_date'},

    {name: 'Quote Contract Reference', value: 'quote_contract_reference'},
    {name: 'Routing Party', value: 'routing_party'},
    {name: 'Origin Country', value: 'origin_country'},

    {name: "Load Port", value: 'loadPort.name'},
    {name: "Transshipment Port", value: 'transshipmentPort.name'},
    {name: "Destination Port", value: 'destinationPort.Name'},

    {name: 'Destination Country', value: 'destination_country'},
    {name: 'Free Time Port of Loading', value: 'free_time_port_of_loading'},
    {name: 'Commodity', value: 'commodity'},
    {name: 'Container Size', value: 'container_size'},
    {name: "Container Type", value: 'container_type'},

    {name: 'Rate Types', value: 'rate_types'},
    {name: 'Currency', value: 'currency.code'},
];

const routes = {
    get: 'shipping.line.quote.get',
    update: 'shipping.line.quote.update',
    delete: 'shipping.line.quote.delete',
    store: 'shipping.line.quote.store',
    export: '/shipping-line-quotes/export/excel',
};

const customTableSlots = [
    'item-operation',
    'item-description'
];

provide('routes',routes)
</script>

<template>
    <Head title="Shipping Line Quote"/>

    <TableComponent
        :multiselect="false"
        :table-title="`Shipping Line Quote`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
<!--            <CreateShippingLineModal/>-->
            <AddNewShippingLineQuotes/>
        </template>

        <template #item-description="props">
            <InfoModal
                v-if="props.item.shipping_company && props.item.shipping_company.description"
                :text="props.item.shipping_company.description"
                :title="`Description`"
            />
        </template>

        <template #item-operation="props">
            <OperationShippingLineModal :item="props.item"/>
        </template>
    </TableComponent>
</template>
