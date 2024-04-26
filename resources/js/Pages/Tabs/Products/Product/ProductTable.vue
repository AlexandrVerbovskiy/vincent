<script setup>
import TableComponent from "@/Components/Table/TableComponent.vue";
import {Head} from "@inertiajs/vue3";
import CreateProductModal from "@/Pages/Tabs/Products/Product/Modal/CreateProductModal.vue";
import OperationProductModal from "@/Pages/Tabs/Products/Product/Modal/OperationProductModal.vue";
import {provide} from "vue";

const headers = [
    {text: "-/-", value: "operation",props:{ disabled: true }},

    {text: "Product Name", value: "name", sortable: true,width: 150},
    {text: "Type Commodity", value: "type_of_commodity.name",sortBy: 'type_of_commodities.name', sortable: true,width: 150},
    {text: "Product Code", value: "product_code", sortable: true,width: 150},
    {text: "Vendor Product Code", value: "vendor_product_code", sortable: true,width: 150},
    {text: "Origin Country", value: "country.name", sortable: true, sortBy: 'countries.name', width: 200},
    {text: "Suppliers", value: "supplier.name",sortBy: 'partners.name', sortable: true,width: 150},
    {text: "HS Code", value: "hs_code", sortable: true,width: 150},
    {text: "Unit Measure", value: "unit_measure.name",sortBy: 'unit_measures.name', sortable: true,width: 150},
    {text: "Weight (uom)", value: "weight_uom", sortable: true,width: 150},
    {text: "Packing (uom)", value: "packing_uom",sortable: true,width: 150},
    {text: "Price", value: "price", sortable: true,width: 150},
    {text: "Unit Net Weight", value: "unit_net_weight", sortable: true,width: 150},
    {text: "Unit Gross Weight", value: "unit_gross_weight", sortable: true,width: 150},
    {text: "Purchasing Currency", value: "purchasing_currency.code",sortable: true, sortBy: 'purchase_currency.code', width: 150},
    {text: "Selling Currency", value: "selling_currency.code",sortable: true, sortBy: 'sale_currency.code', width: 150},
];

const searchItems = [
    {name: 'Product Name', value: 'name'},
    {name: 'Type Commodity', value: 'typeOfCommodity.name'},
    {name: 'Product Code', value: 'product_code'},
    {name: 'Vendor Product Code', value: 'vendor_product_code'},
    {name: 'Origin Country', value: 'country.name'},
    {name: 'Supplier', value: 'supplier.name'},
    {name: 'HS Code', value: 'hs_code'},
    {name: 'Unit Measure', value: 'unitMeasure.name'},
    {name: 'Weight (uom)', value: 'weight_uom'},
    {name: 'Packing (uom)', value: 'packing_uom'},
    {name: 'Price', value: 'price'},
    {name: 'Unit Net Weight', value: 'unit_net_weight'},
    {name: 'Unit Gross Weight', value: 'unit_gross_weight'},
    {name: 'Purchasing Currency', value: 'purchasingCurrency.code'},
    {name: 'Selling Currency', value: 'sellingCurrency.code'},
];

const customTableSlots = [
    'item-operation',
];

provide('routes',{
    get: 'product.get',
    store: 'product.store',
    delete: 'product.delete',
    update: 'product.update',
    export: '/products/export/excel',
});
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
