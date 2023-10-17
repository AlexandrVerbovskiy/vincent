<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdatePurchaseOrderModal from "@/Pages/Tabs/Tables/Modal/Orders/PurchaseOrder/UpdatePurchaseOrderModal.vue";
import AttachmentsModal from "@/Pages/Tabs/Tables/Parts/AttachmentsModal.vue";
import usePrinter from "@/Components/composables/printer.js";

const {doPrint} = usePrinter();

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

                        <div class="operation-item" v-if="item.attachments.length > 0">
                            <div style="margin-right: 11px;">Attachments</div>
                            <AttachmentsModal :attachments="item.attachments"></AttachmentsModal>
                        </div>

                        <div class="operation-item">
                            <div style="margin-right: 11px;">Export</div>
<!--                            <a :href="`/purchase-orders/export/word/${item.id}`" style="font-size: 24px" class="mdi mdi-file-download-outline"></a>-->
                            <div @click="doPrint(`/purchase-orders/export/word/${item.id}`)" style="font-size: 24px" class="mdi mdi-file-download-outline"></div>
                        </div>

                        <div class="operation-item">
                            <div style="margin-right: 11px;">Update</div>
                            <UpdatePurchaseOrderModal :item="item"/>
                        </div>

                        <div class="operation-item">
                            <div style="margin-right: 11px;">Delete</div>
                            <slot name="delete">
                                <DeleteButton :path="`purchase.order.delete`" :id="item.id"/>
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
