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

const { createButton: createProformaInvoiceButton } = useCreateButton('Proforma Invoice', 'proformaInvoice');
const { createButton: createCommercialInvoiceButton } = useCreateButton('Commercial Invoice', 'commercialInvoice');

const props = defineProps({
    item: {
        type: Object,
    }
})

// attach sale_order_id for invoices
props.item.sale_order_id  = props.item.id;
</script>

<template>
    <OperationModal>
        <OperationItem>
            <CreateProformaInvoiceModal :item="item" :button="createProformaInvoiceButton"/>
        </OperationItem>

        <OperationItem>
            <CreateCommercialInvoiceModal :item="item" :button="createCommercialInvoiceButton"/>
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
