<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import OperationLandTransportQuoteModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationLandTransportQuoteModal.vue";
import CreateLandTransportQuoteModal from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/LandTransportQuote/CreateLandTransportQuoteModal.vue";
import ItemModal from "@/Pages/Tabs/Tables/Parts/ItemModal.vue";
import AttachmentsModal from "@/Pages/Tabs/Tables/Parts/AttachmentsModal.vue";
import OperationShippingLineModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationShippingLineModal.vue";
import CreateShippingLineModal from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/ShippingLine/CreateShippingLineModal.vue";
import RateInformationModal from "@/Pages/Tabs/Tables/Parts/RateInformationModal.vue";

const headers = [
    {text: "Shipping Line Сode", value: "shipping_line_code", sortable: true},
    {text: "Shipping Line Name", value: "shipping_line_name", sortable: true},
    {text: "Email", value: "email", sortable: true},
    {text: "Phone", value: "phone", sortable: true},
    {text: "Description", value: "description"},
    {text: "Rate Information", value: "information",width: 75},
    {text: "-/-", value: "operation"},
];

const searchItems = [
    {name: 'Shipping Line Сode', value: 'shipping_lines.shipping_line_code'},
    {name: 'Shipping Line Name', value: 'shipping_lines.shipping_line_name'},
    {name: 'Email', value: 'shipping_lines.email'},
    {name: 'Phone', value: 'shipping_lines.phone'},
];

const routes = {
    get: 'shipping.line.quote.get',
    export: '/shipping-line-quotes/export/excel',
};

const customTableSlots = [
    'item-operation',
    'item-information',
];

</script>

<template>
    <Head title="Shipping Line"/>

    <TableComponent
        :table-title="`Shipping Line`"
        :custom-slots="customTableSlots"
        :routes="routes"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <CreateShippingLineModal></CreateShippingLineModal>
        </template>

        <template #item-information="props">
            <RateInformationModal :rate_information="props.item.rate_information"></RateInformationModal>
        </template>

        <template #item-operation="props">
            <OperationShippingLineModal :item="props.item"></OperationShippingLineModal>
        </template>
    </TableComponent>
</template>
