<script setup>
import UpdatePurchaseOrderModal from "@/Pages/Tabs/Tables/Modal/Orders/PurchaseOrder/UpdatePurchaseOrderModal.vue";
import AttachmentsModal from "@/Pages/Tabs/Tables/Parts/AttachmentsModal.vue";
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import OperationModal from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationModal.vue";
import OperationItem from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationItem.vue";
import ExportPdfButton from "@/Components/Table/Buttons/ExportPdfButton.vue";
import ClonePurchaseOrderModal from "@/Pages/Tabs/Tables/Modal/Orders/PurchaseOrder/ClonePurchaseOrderModal.vue";

const props = defineProps({
    item: {
        type: Object,
        required: true,
    }
})
</script>

<template>
    <OperationModal>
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
