<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateShippingLineModal from "@/Pages/Tabs/LogisticQuotes/ShippingLineQuote/Modal/UpdateShippingLineModal.vue";
import CloneShippingLineModal from "@/Pages/Tabs/LogisticQuotes/ShippingLineQuote/Modal/CloneShippingLineModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import InfoModal from "@/Components/Table/Parts/InfoModal.vue";

defineProps({
    item: {
        type: Object,
        required: true,
    },
})

</script>

<template>
    <OperationModal>
        <OperationItem title="Clone">
            <InfoModal
                v-if="item.shipping_company && item.shipping_company.description"
                :text="item.shipping_company.description"
            >
                Description
            </InfoModal>
        </OperationItem>

        <OperationItem title="Clone">
            <CloneShippingLineModal :item="item"/>
        </OperationItem>

        <OperationItem title="Update">
            <UpdateShippingLineModal :item="item"/>
        </OperationItem>

        <OperationItem title="Delete">
            <DeleteButton :id="item.id"/>
        </OperationItem>
    </OperationModal>
</template>

<style scoped>

</style>
