<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateLandTransportQuoteModal
    from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/LandTransportQuote/UpdateLandTransportQuoteModal.vue";
import OperationModal from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationModal.vue";
import OperationItem from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationItem.vue";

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
