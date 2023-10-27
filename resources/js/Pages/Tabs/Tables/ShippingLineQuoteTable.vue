<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import OperationShippingLineModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationShippingLineModal.vue";
import CreateShippingLineModal from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/ShippingLine/CreateShippingLineModal.vue";
import RateInformationModal from "@/Pages/Tabs/Tables/Parts/RateInformationModal.vue";
import InfoModal from "@/Pages/Tabs/Tables/Parts/InfoModal.vue";
import AddNewShippingLineQuotes
    from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/ShippingLine/AddNewShippingLineQuotes.vue";
import {provide} from "vue";

const headers = [
    {text: "-/-", value: "operation"},

    {text: "Shipping Line Сode", value: "shipping_company.code", sortable: true, sortBy: 'shipping_companies.name'},
    {text: "Shipping Line Name", value: "shipping_company.name", sortable: true, sortBy: 'shipping_companies.name', width: 150},
    {text: "Email", value: "shipping_company.email", sortable: true, sortBy: 'shipping_companies.email'},
    {text: "Phone", value: "shipping_company.phone", sortable: true, sortBy: 'shipping_companies.phone',width: 150},

    {text: "Rate Start Date", value: "rate_start_date", width: 150},
    {text: "Rate End Date", value: "rate_end_date", width: 150},
    {text: "Quote Contract Reference", value: "quote_contract_reference"},
    {text: "Routing Party", value: "routing_party"},

    {text: "Origin Country", value: "origin_country"},
    {text: "Load Port Code", value: "load_port_code",sortable: true},
    {text: "Load Port Name", value: "load_port_name",sortable: true},
    {text: "Transshipment Port Code", value: "transshipment_port_code",sortable: true},
    {text: "Transshipment Port Name", value: "transshipment_port_name",sortable: true},
    {text: "Destination Port Code", value: "destination_port_code"},
    {text: "Destination Port Name", value: "destination_port_name"},
    {text: "Destination Country", value: "destination_country"},
    {text: "Free Time Port of Loading", value: "free_time_port_of_loading"},
    {text: "Commodity", value: "commodity"},
    {text: "Container Size", value: "container_size"},
    {text: "Container Type", value: "container_type", sortable: true},
    {text: "Rate Types", value: "rate_types"},
    {text: "Per Container Shipment", value: "per_container_shipment"},
    {text: "Currency", value: "currency"},
    {text: "Amount", value: "amount"},
    {text: "Description", value: 'description'},
];

const searchItems = [
    {name: 'Shipping Line Сode', value: 'shipping_companies.code'},
    {name: 'Shipping Line Name', value: 'shipping_companies.name'},
    {name: 'Email', value: 'shipping_companies.email'},
    {name: 'Phone', value: 'shipping_companies.phone'},

    {name: "Load Port Code", value: 'shipping_line_quotes.load_port_code'},
    {name: "Load Port Name", value: 'shipping_line_quotes.load_port_name'},
    {name: "Transshipment Port Code", value: 'shipping_line_quotes.transshipment_port_code'},
    {name: "Transshipment Port Name", value: 'shipping_line_quotes.transshipment_port_name'},
    {name: "Container Type", value: 'shipping_line_quotes.container_type'},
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
            <OperationShippingLineModal
                :routes="routes"
                :item="props.item"
            />
        </template>
    </TableComponent>
</template>
