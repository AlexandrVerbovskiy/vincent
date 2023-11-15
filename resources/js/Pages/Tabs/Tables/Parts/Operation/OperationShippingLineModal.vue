<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateShippingLineModal from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/ShippingLineQuote/UpdateShippingLineModal.vue";
import CloneShippingLineModal from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/ShippingLineQuote/CloneShippingLineModal.vue";
import OperationModal from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationModal.vue";
import OperationItem from "@/Pages/Tabs/Tables/Parts/Operation/Parts/OperationItem.vue";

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
