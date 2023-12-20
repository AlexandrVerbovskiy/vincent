<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateLandTransportQuoteModal
    from "@/Pages/Tabs/LogisticQuotes/LandTransportQuote/Modal/UpdateLandTransportQuoteModal.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import AttachmentsModal from "@/Components/Table/Parts/AttachmentsModal.vue";
import InfoModal from "@/Components/Table/Parts/InfoModal.vue";

defineProps({
    item: {
        type: Object,
        required: true,
    }
})

</script>

<template>
    <OperationModal>
        <OperationItem v-if="item.note">
            <InfoModal :text="item.note.other_note">Note</InfoModal>
        </OperationItem>

        <OperationItem
            v-if="item.attachments.length > 0"
        >
            <AttachmentsModal
                :attachments="item.attachments"/>
        </OperationItem>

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
