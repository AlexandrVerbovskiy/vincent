<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateLandTransportQuoteModal
    from "@/Pages/Tabs/LogisticQuotes/LandTransportQuote/Modal/UpdateLandTransportQuoteModal.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";

defineProps({
    item: {
        type: Object,
        required: true,
    }
})

</script>

<template>
    <OperationModal>
        <OperationItem title="Update">
            <UpdateLandTransportQuoteModal :item="item"/>
        </OperationItem>

        <OperationItem title="Delete">
            <DeleteButton :id="item.id"/>
        </OperationItem>
    </OperationModal>
</template>

<style scoped>

</style>
