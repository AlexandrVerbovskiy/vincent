<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateShipmentModal from "@/Pages/Tabs/Tables/Modal/Shipment/UpdateShipmentModal.vue";
import OperationModal from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationModal.vue";
import OperationItem from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationItem.vue";
import CloneShipmentModal from "@/Pages/Tabs/Tables/Modal/Shipment/CloneShipmentModal.vue";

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
