<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import InfoModal from "@/Pages/Tabs/Tables/Parts/InfoModal.vue";
import UpdateProduct from "@/Pages/Tabs/Tables/Modal/Product/UpdateProduct.vue";
import AttachmentsModal from "@/Pages/Tabs/Tables/Parts/AttachmentsModal.vue";
import OperationModal from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationModal.vue";
import OperationItem from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationItem.vue";
import UpdateParty from "@/Pages/Tabs/Tables/Modal/Party/UpdateParty.vue";
import NoteModal from "@/Pages/Tabs/Tables/Parts/Notes/NoteModal.vue";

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
            <InfoModal :text="item.other_information"/>
        </OperationItem>

        <OperationItem title="Internal Notes" v-if="item.note">
            <NoteModal
                :note="item.note"
                :attachments="item.attachments"
            />
        </OperationItem>

        <OperationItem title="Attachments" v-if="item.attachments.length > 0" >
            <AttachmentsModal :attachments="item.attachments"/>
        </OperationItem>

        <OperationItem title="Update">
            <UpdateParty :item="item"/>
        </OperationItem>

        <OperationItem title="Delete">
            <DeleteButton :id="item.id"/>
        </OperationItem>
    </OperationModal>
</template>

<style scoped>

</style>
