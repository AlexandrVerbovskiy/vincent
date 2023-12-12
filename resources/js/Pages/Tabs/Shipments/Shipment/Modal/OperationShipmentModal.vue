<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateShipmentModal from "@/Pages/Tabs/Shipments/Shipment/Modal/UpdateShipmentModal.vue";
import CloneShipmentModal from "@/Pages/Tabs/Shipments/Shipment/Modal/CloneShipmentModal.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";

defineProps({
    item: {
        type: Object,
        default:{},
    }
})

</script>

<template>
    <OperationModal>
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
