<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import OperationShippingLineModal from "@/Pages/Tabs/LogisticQuotes/ShippingLineQuote/Modal/OperationShippingLineModal.vue";
import AddNewShippingLineQuotes
    from "@/Pages/Tabs/LogisticQuotes/ShippingLineQuote/Modal/AddNewShippingLineQuotes.vue";
import {provide} from "vue";

const headers = [
    {text: "-/-", value: "operation",props:{ disabled: true }},

    {text: "Shipping Line Сode", value: "shipping_company.code", sortable: true, sortBy: 'shipping_companies.code', width: 150},
    {text: "Shipping Line Name", value: "shipping_company.name", sortable: true, sortBy: 'shipping_companies.name', width: 150},
    {text: "Rate Start Date", value: "rate_start_date", sortable: true, width: 150},
    {text: "Rate End Date", value: "rate_end_date", sortable: true, width: 150},
    {text: "Quote Contract Reference", value: "quote_contract_reference", sortable: true, width: 150},
    {text: "Routing Party", value: "routing_party", sortable: true, width: 150},
    {text: "Commodity Type", value: "type_commodity.name",sortBy: 'typeCommodity.name', sortable: true, width: 150},
    {text: "Overall Freight Rate", value: "overall_freight_rate", sortable: true, width: 75 },
    {text: "Currency", value: "currency.code", sortable: true, sortBy: 'currencies.code', width: 150},

    {text: "Load Port", value: "load_port.name",sortable: true, sortBy: 'loadPort.name', width: 150},
    {text: "Transshipment Port", value: "transshipment_port.name", sortBy: 'transshipmentPort.name', sortable: true, width: 150},
    {text: "Destination Port", value: "destination_port.name", sortBy: 'destinationPort.name', sortable: true, width: 150},

    {text: "Container", value: "container.name", sortable: true,sortBy: 'containers.name', width: 150},
    {text: "Origin Country", value: "origin_country.name",sortBy: 'origin_country.name', sortable: true, width: 150},
    {text: "Destination Country", value: "destination_country", sortable: true, width: 150},
    {text: "Email", value: "shipping_company.email", sortable: true, sortBy: 'shipping_companies.email', width: 150},
    {text: "Phone", value: "shipping_company.phone", sortable: true, sortBy: 'shipping_companies.phone',width: 150},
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
    {name: 'Origin Country', value: 'originCountry.name'},

    {name: "Load Port", value: 'loadPort.name'},
    {name: "Transshipment Port", value: 'transshipmentPort.name'},
    {name: "Destination Port", value: 'destinationPort.Name'},

    {name: 'Destination Country', value: 'destination_country'},
    {name: 'Free Time Port of Loading', value: 'free_time_port_of_loading'},
    {name: 'Commodity', 'value': 'typeCommodity.name'},
    {name: "Container", value: 'container.name'},

    {name: 'Rate Types', value: 'rate_types'},
    {name: 'Currency', value: 'currency.code'},
];

const customTableSlots = [
    'item-operation',
];

provide('routes',{
    get: 'shipping.line.quote.get',
    update: 'shipping.line.quote.update',
    delete: 'shipping.line.quote.delete',
    store: 'shipping.line.quote.store',
    export: '/shipping-line-quotes/export/excel',
})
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
            <AddNewShippingLineQuotes/>
        </template>

        <template #item-operation="props">
            <OperationShippingLineModal :item="props.item"/>
        </template>
    </TableComponent>
</template>
