<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateSaleOrderModal from "@/Pages/Tabs/Orders/SaleOrder/Modal/UpdateSaleOrderModal.vue";
import ExportPdfButton from "@/Components/Table/Buttons/ExportPdfButton.vue";
import CloneSaleOrderModal from "@/Pages/Tabs/Orders/SaleOrder/Modal/CloneSaleOrderModal.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import InfoModal from "@/Components/Table/Parts/InfoModal.vue";
import useCreateButton from "@/Components/composables/buttons/create.js";
import CreateProformaInvoiceModal from "@/Pages/Tabs/Invoices/ProformaInvoice/Modal/CreateProformaInvoiceModal.vue";
import CreateCommercialInvoiceModal
    from "@/Pages/Tabs/Invoices/CommercialInvoice/Modal/CreateCommercialInvoiceModal.vue";
import CreatePurchaseOrderModal from "@/Pages/Tabs/Orders/PurchaseOrder/Modal/CreatePurchaseOrderModal.vue";
import CreateShipmentModal from "@/Pages/Tabs/Shipments/Shipment/Modal/CreateShipmentModal.vue";

const { createButton: createProformaInvoiceButton } = useCreateButton('Proforma Invoice', 'proformaInvoice');
const { createButton: createCommercialInvoiceButton } = useCreateButton('Commercial Invoice', 'commercialInvoice');
const { createButton: createPurchaseOrderButton } = useCreateButton('Purchase Order', 'purchaseOrder');
const { createButton: createShipmentButton } = useCreateButton('Shipment', 'shipment');

const props = defineProps({
    item: {
        type: Object,
    }
})
</script>

<template>
    <OperationModal>
        <OperationItem>
            <CreateShipmentModal create-from="sale_order" :item="item" :button="createShipmentButton"/>
        </OperationItem>

        <OperationItem>
            <CreatePurchaseOrderModal create-from="sale_order" :item="item" :button="createPurchaseOrderButton"/>
        </OperationItem>

        <OperationItem>
            <CreateProformaInvoiceModal create-from="sale_order" :item="item" :button="createProformaInvoiceButton"/>
        </OperationItem>

        <OperationItem>
            <CreateCommercialInvoiceModal create-from="sale_order" :item="item" :button="createCommercialInvoiceButton"/>
        </OperationItem>

        <OperationItem v-if="item.note">
            <InfoModal :text="item.note.other_note">Note</InfoModal>
        </OperationItem>

        <OperationItem title="Export">
            <ExportPdfButton :path="'/sale-orders/export/pdf'" :item-id="item.id"/>
        </OperationItem>

        <OperationItem title="Clone">
            <CloneSaleOrderModal :item="item"/>
        </OperationItem>

        <OperationItem title="Update">
            <UpdateSaleOrderModal :item="item"/>
        </OperationItem>

        <OperationItem title="Delete">
            <DeleteButton :id="item.id"/>
        </OperationItem>
    </OperationModal>
</template>

<style scoped>

</style>
