<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import InfoModal from "@/Pages/Tabs/Tables/Parts/InfoModal.vue";
import UpdateProduct from "@/Pages/Tabs/Tables/Modal/Product/UpdateProduct.vue";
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
                        <div class="operation-item" v-if="item.product_description">
                            <div style="margin-right: 11px;">Product Description</div>
                            <InfoModal :title="'Product Description'" :text="item.product_description"/>
                        </div>

                        <div class="operation-item" v-if="item.vendor_product_description">
                            <div style="margin-right: 11px;">Vendor Product Description</div>
                            <InfoModal :title="'Vendor Product Description'" :text="item.vendor_product_description"/>
                        </div>

                        <div class="operation-item" v-if="item.attachments.length > 0">
                            <div style="margin-right: 11px;">Attachments</div>
                            <AttachmentsModal :attachments="item.attachments"></AttachmentsModal>
                        </div>

                        <div class="operation-item">
                            <div style="margin-right: 11px;">Update</div>
                            <slot name="update">
                                <UpdateProduct :item="item"></UpdateProduct>
                            </slot>
                        </div>

                        <div class="operation-item">
                            <div style="margin-right: 11px;">Delete</div>
                            <slot name="delete">
                                <DeleteButton :path="`product.delete`" :id="item.id"></DeleteButton>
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
