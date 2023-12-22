<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateSaleOrderModal from "@/Pages/Tabs/Orders/SaleOrder/Modal/UpdateSaleOrderModal.vue";
import ExportPdfButton from "@/Components/Table/Buttons/ExportPdfButton.vue";
import CloneSaleOrderModal from "@/Pages/Tabs/Orders/SaleOrder/Modal/CloneSaleOrderModal.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import InfoModal from "@/Components/Table/Parts/InfoModal.vue";
import UpdateCommercialInvoiceModal
    from "@/Pages/Tabs/Invoices/CommercialInvoice/Modal/UpdateCommercialInvoiceModal.vue";

const props = defineProps({
    item: {
        type: Object,
    }
})
</script>

<template>
    <OperationModal>
        <OperationItem title="Update">
            <UpdateCommercialInvoiceModal :item="item"/>
        </OperationItem>

        <OperationItem title="Delete">
            <DeleteButton :id="item.id"/>
        </OperationItem>
    </OperationModal>
</template>

<style scoped>

</style>
