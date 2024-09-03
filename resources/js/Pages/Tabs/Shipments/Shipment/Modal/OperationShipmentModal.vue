<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateShipmentModal from "@/Pages/Tabs/Shipments/Shipment/Modal/UpdateShipmentModal.vue";
import CloneShipmentModal from "@/Pages/Tabs/Shipments/Shipment/Modal/CloneShipmentModal.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import CreateCommercialInvoiceModal
    from "@/Pages/Tabs/Invoices/CommercialInvoice/Modal/CreateCommercialInvoiceModal.vue";
import useCreateButton from "@/Components/composables/buttons/create.js";
import CreateSaleOrderModal from "@/Pages/Tabs/Orders/SaleOrder/Modal/CreateSaleOrderModal.vue";

const { createButton: createCommercialInvoiceButton } = useCreateButton('Commercial Invoice', 'commercialInvoice');
const { createButton: createSaleOrderButton } = useCreateButton('Sale Order', 'saleOrder');

const props = defineProps({
    item: {
        type: Object,
        default:{},
    }
})
</script>

<template>
    <OperationModal>
        <OperationItem>
            <CreateSaleOrderModal create-from="shipment" :item="item" :button="createSaleOrderButton"/>
        </OperationItem>

        <OperationItem>
            <CreateCommercialInvoiceModal :item="item" :button="createCommercialInvoiceButton"/>
        </OperationItem>

        <OperationItem title="Clone">
            <CloneShipmentModal :item="item"/>
        </OperationItem>

        <OperationItem title="Update">
            <UpdateShipmentModal :item="item"/>
        </OperationItem>

        <OperationItem title="Delete">
            <DeleteButton :id="item.id"/>
        </OperationItem>
    </OperationModal>
</template>

<style scoped>

</style>
