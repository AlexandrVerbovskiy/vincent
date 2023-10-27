<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import CreatePartyModal from "@/Pages/Tabs/Tables/Modal/Party/CreatePartyModal.vue";
import OperationModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationModal.vue";
import CreateProductModal from "@/Pages/Tabs/Tables/Modal/Product/CreateProductModal.vue";
import OperationProductModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationProductModal.vue";
import {provide} from "vue";

const headers = [
    {text: "-/-", value: "operation"},

    {text: "Type Commodity", value: "type_commodity", sortable: true},
    {text: "Product Code", value: "product_code", sortable: true},
    {text: "Vendor Product Code", value: "vendor_product_code", sortable: true},
    {text: "Origin Country", value: "country_name", sortable: true,width: 200},
    {text: "Suppliers", value: "suppliers", sortable: true},
    {text: "HS Code", value: "hs_code", sortable: true},
    {text: "Weight (uom)", value: "weight_uom", sortable: true},
    {text: "Packing (uom)", value: "packing_uom"},
    {text: "Prices", value: "prices", sortable: true},
    {text: "Unit Net Weight", value: "unit_net_weight", sortable: true},
    {text: "Unit Gross Weight", value: "unit_gross_weight", sortable: true},
    {text: "Purchasing Currency", value: "purchasing_currency.code"},
    {text: "Selling Currency", value: "selling_currency.code"},
];

const searchItems = [
    {name: 'Type Commodity', value: 'products.type_commodity'},
    {name: 'Product Code', value: 'products.product_code'},
    {name: 'Vendor Product Code', value: 'products.vendor_product_code'},
    {name: 'Origin Country', value: 'countries.name'},
    {name: 'Suppliers', value: 'products.suppliers'},
    {name: 'HS Code', value: 'products.hs_code'},
    {name: 'Weight (uom)', value: 'products.weight_uom'},
    {name: 'Packing (uom)', value: 'products.packing_uom'},
    {name: 'Unit Net Weight', value: 'products.unit_net_weight'},
    {name: 'Unit Gross Weight', value: 'products.unit_gross_weight'},
];

const routes = {
    get: 'product.get',
    store: 'product.store',
    delete: 'product.delete',
    update: 'product.update',
    export: '/products/export/excel',
};

const customTableSlots = [
    'item-operation',
];

provide('routes',routes);
</script>

<template>
    <Head title="Products"/>

    <TableComponent
        :multiselect="false"
        :table-title="`Products`"
        :custom-slots="customTableSlots"
        :search-items="searchItems"
        :headers="headers"
    >
        <template #header-table>
            <CreateProductModal/>
        </template>

        <template #item-operation="item">
            <OperationProductModal :item="item.item"></OperationProductModal>
        </template>
    </TableComponent>
</template>
