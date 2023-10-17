<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import OperationShippingLineModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationShippingLineModal.vue";
import CreateShippingLineModal from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/ShippingLine/CreateShippingLineModal.vue";
import RateInformationModal from "@/Pages/Tabs/Tables/Parts/RateInformationModal.vue";
import InfoModal from "@/Pages/Tabs/Tables/Parts/InfoModal.vue";

const headers = [
    {text: "Shipping Line Сode", value: "shipping_company.code", sortable: true, sortBy: 'shipping_companies.name'},
    {text: "Shipping Line Name", value: "shipping_company.name", sortable: true, sortBy: 'shipping_companies.name', width: 150},
    {text: "Email", value: "shipping_company.email", sortable: true, sortBy: 'shipping_companies.email'},
    {text: "Phone", value: "shipping_company.phone", sortable: true, sortBy: 'shipping_companies.phone'},

    {text: "Rate Start Date", value: "rate_information.rate_start_date", width: 150},
    {text: "Rate End Date", value: "rate_information.rate_end_date", width: 150},
    {text: "Quote Contract Reference", value: "rate_information.quote_contract_reference"},
    {text: "Routing Party", value: "rate_information.routing_party"},

    {text: "Origin Country", value: "rate_information.origin_country"},
    {text: "Load Port Code", value: "rate_information.load_port_code",sortable: true,sortBy: 'rate_informations.load_port_code'},
    {text: "Load Port Name", value: "rate_information.load_port_name",sortable: true,sortBy: 'rate_informations.load_port_name'},
    {text: "Transshipment Port Code", value: "rate_information.transshipment_port_code",sortable: true,sortBy: 'rate_informations.transshipment_port_code'},
    {text: "Transshipment Port Name", value: "rate_information.transshipment_port_name",sortable: true,sortBy: 'rate_informations.transshipment_port_name'},
    {text: "Destination Port Code", value: "rate_information.destination_port_code"},
    {text: "Destination Country", value: "rate_information.destination_country"},
    {text: "Free Time Port of Loading", value: "rate_information.free_time_port_of_loading"},
    {text: "Commodity", value: "rate_information.commodity.name"},
    {text: "Container Size", value: "rate_information.container_size"},
    {text: "Container Type", value: "rate_information.container_type", sortable: true,sortBy: 'rate_informations.container_type'},
    {text: "Rate Types", value: "rate_information.rate_types"},
    {text: "Per Container Shipment", value: "rate_information.per_container_shipment"},
    {text: "Currency", value: "rate_information.currency"},
    {text: "Amount", value: "rate_information.amount"},
    {text: "Description", value: 'description'},
    {text: "-/-", value: "operation"},
];

const searchItems = [
    {name: 'Shipping Line Сode', value: 'shipping_companies.code'},
    {name: 'Shipping Line Name', value: 'shipping_companies.name'},
    {name: 'Email', value: 'shipping_companies.email'},
    {name: 'Phone', value: 'shipping_companies.phone'},

    {name: "Load Port Code", value: 'rate_informations.load_port_code'},
    {name: "Load Port Name", value: 'rate_informations.load_port_name'},
    {name: "Transshipment Port Code", value: 'rate_informations.transshipment_port_code'},
    {name: "Transshipment Port Name", value: 'rate_informations.transshipment_port_name'},
    {name: "Container Type", value: 'rate_informations.container_type'},
];

const routes = {
    get: 'shipping.line.quote.get',
    export: '/shipping-line-quotes/export/excel',
};

const customTableSlots = [
    'item-operation',
    'item-description'
];

</script>

<template>
    <Head title="Shipping Line"/>

    <TableComponent
        :multiselect="false"
        :table-title="`Shipping Line`"
        :custom-slots="customTableSlots"
        :routes="routes"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <CreateShippingLineModal></CreateShippingLineModal>
        </template>

        <template #item-description="props">
            <InfoModal v-if="props.item.shipping_company.description" :text="props.item.shipping_company.description"
                       :title="`Description`"></InfoModal>
        </template>

        <template #item-operation="props">
            <OperationShippingLineModal :item="props.item"></OperationShippingLineModal>
        </template>
    </TableComponent>
</template>
