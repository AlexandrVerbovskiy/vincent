<script setup>
import UpdatePurchaseOrderModal from "@/Pages/Tabs/Orders/PurchaseOrder/Modal/UpdatePurchaseOrderModal.vue";
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import ExportPdfButton from "@/Components/Table/Buttons/ExportPdfButton.vue";
import ClonePurchaseOrderModal from "@/Pages/Tabs/Orders/PurchaseOrder/Modal/ClonePurchaseOrderModal.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import AttachmentsModal from "@/Components/Table/Parts/AttachmentsModal.vue";
import InfoModal from "@/Components/Table/Parts/InfoModal.vue";
import CreateCommercialInvoiceModal
    from "@/Pages/Tabs/Invoices/CommercialInvoice/Modal/CreateCommercialInvoiceModal.vue";
import CreateSaleOrderModal from "@/Pages/Tabs/Orders/SaleOrder/Modal/CreateSaleOrderModal.vue";
import useCreateButton from "@/Components/composables/buttons/create.js";
import {onMounted, provide} from "vue";

const { createButton: createSaleOrderButton } = useCreateButton('Sale Order', 'saleOrder');

const props = defineProps({
    item: {
        type: Object,
        required: true,
    }
})
</script>

<template>
    <OperationModal>
        <OperationItem>
            <CreateSaleOrderModal create-from="purchase_order" :item="item" :button="createSaleOrderButton"/>
        </OperationItem>

        <OperationItem v-if="item.note">
            <InfoModal :text="item.note.other_note">Note</InfoModal>
        </OperationItem>

        <OperationItem title="Attachments" v-if="item.attachments.length > 0">
            <AttachmentsModal :attachments="item.attachments"/>
        </OperationItem>

        <OperationItem title="Clone">
            <ClonePurchaseOrderModal :item="item"/>
        </OperationItem>

        <OperationItem title="Export">
            <ExportPdfButton :path="'/purchase-orders/export/pdf'" :item-id="item.id"/>
        </OperationItem>

        <OperationItem title="Update">
            <UpdatePurchaseOrderModal :item="item"/>
        </OperationItem>

        <OperationItem title="Delete">
            <DeleteButton :id="item.id"/>
        </OperationItem>
    </OperationModal>
</template>

<style scoped>

</style>
