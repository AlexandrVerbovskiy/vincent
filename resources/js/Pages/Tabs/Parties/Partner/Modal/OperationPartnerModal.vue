<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdatePartner from "@/Pages/Tabs/Parties/Partner/Modal/Partner/UpdatePartner.vue";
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
        <OperationItem title="Other Information" v-if="item.other_information">
            <InfoModal :text="item.other_information">Other Information</InfoModal>
        </OperationItem>

        <OperationItem title="Internal Notes" v-if="item.note">
            <NoteModal
                :note="item.note"
                :attachments="item.attachments"
            >
                Internal Notes
            </NoteModal>
        </OperationItem>

        <OperationItem title="Attachments" v-if="item.attachments.length > 0" >
            <AttachmentsModal :attachments="item.attachments"/>
        </OperationItem>

        <OperationItem title="Update">
            <UpdatePartner :item="item"/>
        </OperationItem>

        <OperationItem title="Delete">
            <DeleteButton :id="item.id"/>
        </OperationItem>
    </OperationModal>
</template>

<style scoped>

</style>
