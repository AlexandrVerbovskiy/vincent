<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import {provide, ref} from "vue";
import OperationProformaInvoiceModal
    from "@/Pages/Tabs/Invoices/ProformaInvoice/Modal/OperationProformaInvoiceModal.vue";
import CreateProformaInvoiceModal from "@/Pages/Tabs/Invoices/ProformaInvoice/Modal/CreateProformaInvoiceModal.vue";
import TimeLineInformComponent from "@/Components/Table/Parts/TimeLineInformComponent.vue";

const headers = [
    {text: "-/-", value: "operation", props: {disabled: true}},

    // Row 1
    {text: 'Invoice Number', value: 'invoice-number', sortBy: 'invoice_number', sortable: true, width: 150},
    {text: 'Invoice Issue Date', value: 'invoice_issue_date', sortable: true, width: 150},

    {text: 'Export Beneficiary', value: 'export_beneficiary.name', sortable: true, width: 150},
    {text: 'Phone', value: 'phone', sortable: true, width: 150},
    {text: 'Fax', value: 'fax', sortable: true, width: 150},
    {text: 'Export Declaration Number', value: 'export_declaration_number', sortable: true, width: 150},
    {text: 'Import Permit Number', value: 'import_permit_number', sortable: true, width: 150},
    {text: 'Contract Number', value: 'contract_number', sortable: true, width: 150},
    {text: 'Agent Reference', value: 'agent_reference', sortable: true, width: 150},
    {text: 'SS CO BKG', value: 'ss_co_bkg', sortable: true, width: 150},

    // Row 2
    {text: 'Consignee', value: 'consignee.name', sortable: true, width: 150},
    {text: 'Buyer', value: 'buyer.name', sortable: true, width: 150},
    {text: 'Shipping Company', value: 'shipping_company.name', sortable: true, width: 150},

    // Row 3
    {text: 'Notify Party', value: 'notify_party.name', sortable: true, width: 150},
    {text: 'Vessel', value: 'vessel.name', sortable: true, width: 150},
    {text: 'Port Loading', value: 'port_loading.name', sortable: true, width: 150},
    {text: 'Port Discharge', value: 'port_discharge.name', sortable: true, width: 150},
    {text: 'Origin Country', value: 'origin_country.name', sortable: true, width: 150},
    {text: 'Destination Country', value: 'destination_country.name', sortable: true, width: 150},
    {text: 'BL MAWB Number', value: 'bl_mawb_number', sortable: true, width: 150},
    {text: 'Terms of Delivery & Payment', value: 'terms_delivery_payment', sortable: true, width: 150},

    // Row 4
    {text: 'Final Destination', value: 'final_destination.name', sortable: true, width: 150},
    {text: 'Insured Value', value: 'insured_value', sortable: true, width: 150},
    {text: 'Invoice Value', value: 'invoice_value', sortable: true, width: 150},

    // Row 5
    {text: 'Shipping Mark', value: 'shipping_mark', sortable: true, width: 150},
    {text: 'Packages', value: 'packages', sortable: true, width: 150},
    {text: 'Incoterm', value: 'incoterm.code',sortBy: 'incoterms.code', sortable: true, width: 150},

    // Row 6
    {text: 'Unit Measure', value: 'unit_measure.name', sortable: true, width: 150},
    {text: "Commodity", value: "products", sortable: true, sortBy: 'products.name',width: 150},
    {text: 'Payment', value: 'payment.name', sortable: true, width: 150},
    {text: 'Deposit Term', value: 'deposit_term.name', sortable: true, width: 150},
    {text: "Unit Price", value: "unit-price",sortBy: 'invoice_products.unit_price', sortable: true,width: 150},
    {text: 'Total Weight', value: 'total_weight', sortable: true, width: 150},

    // Row 7
    {text: 'GST', value: 'gst', sortable: true, width: 150},

    // Row 8
    {text: 'Bank', value: 'bank.title', sortable: true, width: 150}
];

const searchItems = [
    {'name': 'Invoice Number', 'value': ['prefix_invoice_number','invoice_number','suffix_invoice_number']},
    {'name': 'Invoice Issue Date', 'value': 'invoice_issue_date'},

    {'name': 'Export Beneficiary', 'value': 'exportBeneficiary.name'},
    {'name': 'Phone', 'value': 'phone'},
    {'name': 'Fax', 'value': 'fax'},
    {'name': 'Export Declaration Number', 'value': 'export_declaration_number'},
    {'name': 'Import Permit Number', 'value': 'import_permit_number'},
    {'name': 'Contract Number', 'value': 'contract_number'},
    {'name': 'Agent Reference', 'value': 'agent_reference'},
    {'name': 'SS CO BKG', 'value': 'ss_co_bkg'},
    {'name': 'Consignee', 'value': 'consignee.name'},
    {'name': 'Buyer', 'value': 'buyer.name'},
    {'name': 'Shipping Company', 'value': 'shippingCompany.name'},
    {'name': 'Notify Party', 'value': 'notifyParty.name'},
    {'name': 'Vessel', 'value': 'vessel.name'},
    {'name': 'Port Loading', 'value': 'portLoading.name'},
    {'name': 'Port Discharge', 'value': 'portDischarge.name'},
    {'name': 'Origin Country', 'value': 'originCountry.name'},
    {'name': 'Destination Country', 'value': 'destinationCountry.name'},
    {'name': 'BL MAWB Number', 'value': 'bl_mawb_number'},
    {'name': 'Terms of Delivery & Payment', 'value': 'terms_delivery_payment'},
    {'name': 'Final Destination', 'value': 'finalDestination.name'},
    {'name': 'Insured Value', 'value': 'insured_value'},
    {'name': 'Invoice Value', 'value': 'invoice_value'},
    {'name': 'Shipping Mark', 'value': 'shipping_mark'},
    {'name': 'Packages', 'value': 'packages'},
    {'name': 'Incoterm', 'value': 'incoterm.code'},
    {'name': 'Unit Measure', 'value': 'unitMeasure.name'},
    {'name': 'Commodity', 'value': 'products.commodity.name'},
    {'name': 'Payment', 'value': 'payment.name'},
    {'name': 'Deposit Term', 'value': 'depositTerm.name'},
    {'name': 'Unit Price', 'value': 'products.unit_price'},
    {'name': 'Total Weight', 'value': 'total_weight'},
    {'name': 'GST', 'value': 'gst'},
    {'name': 'Bank', 'value': 'bank.title'}
];

const customTableSlots = [
    'item-operation',
    'item-products',
    'item-unit-price',
    'item-invoice-number',
];

const selectedRow = ref(null);

const timeLineParts = [
    {
        title: 'Sale Order',
        value: 'sale_order_id'
    },
]

provide('routes', {
    get: 'proforma.invoice.get',
    store: 'proforma.invoice.store',
    delete: 'proforma.invoice.delete',
    update: 'proforma.invoice.update',
    export: '/proforma-invoices/export/list/excel',
});
</script>

<template>
    <Head title="Proforma Invoice"/>

    <TableComponent
        :multiselect="false"
        :table-title="`PROFORMA INVOICES`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
        @click-row="(item) => selectedRow = item"
    >
        <template #item-information>
            <TimeLineInformComponent
                :title-parts="['prefix_invoice_number','invoice_number','suffix_invoice_number']"
                :time-line-parts="timeLineParts"
                :item="selectedRow"
            />
        </template>

        <template #header-table>
            <CreateProformaInvoiceModal/>
        </template>

        <template #item-invoice-number="props">
            <div>
                {{ props.item.prefix_invoice_number }}{{ props.item.invoice_number }}{{ props.item.suffix_invoice_number }}
            </div>
        </template>

        <template #item-products="props">
            <div v-for="product in props.item.products">
                {{ product.commodity ? product.commodity.name : null }}
            </div>
        </template>

        <template #item-unit-price="props">
            <div v-for="product in props.item.products">
                {{ product.unit_price }}
            </div>
        </template>

        <template #item-operation="props">
            <OperationProformaInvoiceModal :item="props.item"/>
        </template>
    </TableComponent>
</template>
