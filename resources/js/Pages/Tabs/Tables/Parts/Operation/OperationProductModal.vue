<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import InfoModal from "@/Pages/Tabs/Tables/Parts/InfoModal.vue";
import UpdateProduct from "@/Pages/Tabs/Tables/Modal/Product/UpdateProduct.vue";
import AttachmentsModal from "@/Pages/Tabs/Tables/Parts/AttachmentsModal.vue";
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
        <OperationItem title="Product Description" v-if="item.product_description">
            <InfoModal
                :title="'Product Description'"
                :text="item.product_description"
            >
                Product Description
            </InfoModal>
        </OperationItem>

        <OperationItem title="Vendor Product Description" v-if="item.vendor_product_description">
            <InfoModal
                :title="'Vendor Product Description'"
                :text="item.vendor_product_description"
            >
                Vendor Product Description
            </InfoModal>
        </OperationItem>

        <OperationItem title="Attachments" v-if="item.attachments.length > 0">
            <AttachmentsModal :attachments="item.attachments"/>
        </OperationItem>

        <OperationItem title="Update">
            <UpdateProduct :item="item"/>
        </OperationItem>

        <OperationItem title="Delete">
            <DeleteButton :id="item.id"/>
        </OperationItem>
    </OperationModal>
</template>

<style scoped>

</style>
