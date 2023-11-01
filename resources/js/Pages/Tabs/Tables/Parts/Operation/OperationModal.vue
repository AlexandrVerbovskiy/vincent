<script setup>
import UpdateParty from "@/Pages/Tabs/Tables/Modal/Party/UpdateParty.vue";
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import InfoModal from "@/Pages/Tabs/Tables/Parts/InfoModal.vue";
import NoteModal from "@/Pages/Tabs/Tables/Parts/Notes/NoteModal.vue";
import AttachmentsModal from "@/Pages/Tabs/Tables/Parts/AttachmentsModal.vue";

defineProps({
    item: {
        type: Object,
        required: true,
    }
})

</script>

<template>
    <div class="text-center">
        <v-menu
            open-on-hover
            location="start"
        >
            <template v-slot:activator="{ props }">
                <span
                    style="font-size: 24px;"
                    class="mdi mdi-dots-vertical hover-item"
                    v-bind="props"
                ></span>
            </template>

            <v-list>

                <v-list-item>
                    <div class="operation-item-container">
                        <div class="operation-item">
                            <div style="margin-right: 11px;">Other Information</div>
                            <InfoModal :text="item.other_information"/>
                        </div>

                        <div v-if="item.note" class="operation-item">
                            <div style="margin-right: 11px;">Internal Notes</div>
                            <NoteModal
                                :note="item.note"
                                :attachments="item.attachments"
                            />
                        </div>

                        <div class="operation-item" v-if="item.attachments.length > 0">
                            <div style="margin-right: 11px;">Attachments</div>
                            <AttachmentsModal :attachments="item.attachments"></AttachmentsModal>
                        </div>

                        <div class="operation-item">
                            <div style="margin-right: 11px;">Update</div>
                            <slot name="update">
                                <UpdateParty :item="item"></UpdateParty>
                            </slot>
                        </div>

                        <div class="operation-item">
                            <div style="margin-right: 11px;">Delete</div>
                            <slot name="delete">
                                <DeleteButton :id="item.id"></DeleteButton>
                            </slot>
                        </div>

                    </div>
                </v-list-item>
            </v-list>
        </v-menu>
    </div>
</template>

<style scoped>

</style>
