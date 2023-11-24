<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import InfoModal from "@/Pages/Tabs/Tables/Parts/InfoModal.vue";
import AttachmentsModal from "@/Pages/Tabs/Tables/Parts/AttachmentsModal.vue";
import OperationModal from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationModal.vue";
import OperationItem from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationItem.vue";
import NoteModal from "@/Pages/Tabs/Tables/Parts/Notes/NoteModal.vue";
import UpdatePartner from "@/Pages/Tabs/Tables/Modal/Partner/UpdatePartner.vue";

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
