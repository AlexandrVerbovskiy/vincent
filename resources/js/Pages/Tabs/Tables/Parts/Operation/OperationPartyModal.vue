<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import InfoModal from "@/Pages/Tabs/Tables/Parts/InfoModal.vue";
import AttachmentsModal from "@/Pages/Tabs/Tables/Parts/AttachmentsModal.vue";
import OperationModal from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationModal.vue";
import OperationItem from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationItem.vue";
import UpdateParty from "@/Pages/Tabs/Tables/Modal/Party/UpdateParty.vue";
import NoteModal from "@/Pages/Tabs/Tables/Parts/Notes/NoteModal.vue";
import OperationButton from "@/Components/Buttons/OperationButton.vue";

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
