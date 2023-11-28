<script setup>
import OperationModal from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationModal.vue";
import OperationItem from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationItem.vue";
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateSaleOrderModal from "@/Pages/Tabs/Tables/Modal/Orders/SaleOrder/UpdateSaleOrderModal.vue";
import ExportPdfButton from "@/Components/Table/Buttons/ExportPdfButton.vue";
import CloneShippingLineModal
    from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/ShippingLineQuote/CloneShippingLineModal.vue";
import CloneSaleOrderModal from "@/Pages/Tabs/Tables/Modal/Orders/SaleOrder/CloneSaleOrderModal.vue";

const props = defineProps({
    item: {
        type: Object,
    }
})
</script>

<template>
    <OperationModal>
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
