<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateParty from "@/Pages/Tabs/Parties/Party/Modal/UpdateParty.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import InfoModal from "@/Components/Table/Parts/InfoModal.vue";
import NoteModal from "@/Components/Table/Parts/Notes/NoteModal.vue";
import AttachmentsModal from "@/Components/Table/Parts/AttachmentsModal.vue";

defineProps({
    item: {
        type: Object,
        required: true,
    }
})

</script>

<template>
    <OperationModal>
        <OperationItem v-if="item.other_information">
            <InfoModal :text="item.other_information">Other Information</InfoModal>
        </OperationItem>

        <OperationItem v-if="item.note">
            <NoteModal
                :note="item.note"
                :attachments="item.attachments"
            >
                Internal Notes
            </NoteModal>
        </OperationItem>

        <OperationItem v-if="item.attachments.length > 0" >
            <AttachmentsModal :attachments="item.attachments">Attachments</AttachmentsModal>
        </OperationItem>

        <OperationItem >
            <UpdateParty :item="item"/>
        </OperationItem>

        <OperationItem >
            <DeleteButton :id="item.id"/>
        </OperationItem>
    </OperationModal>
</template>

<style scoped>

</style>
