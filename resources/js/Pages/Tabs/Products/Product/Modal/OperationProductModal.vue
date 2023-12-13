<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateProduct from "@/Pages/Tabs/Products/Product/Modal/UpdateProduct.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import InfoModal from "@/Components/Table/Parts/InfoModal.vue";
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
