<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import UPreviewDialog from "@/Components/UComponent/Dialogs/UPreviewDialog.vue";
import UpdateBeneficiaryModal from "@/Pages/Tabs/Certificates/Beneficiary/Modal/UpdateBeneficiaryModal.vue";
import CloneBeneficiaryModal from "@/Pages/Tabs/Certificates/Beneficiary/Modal/CloneBeneficiaryModal.vue";

const props = defineProps({
    item: {
        type: Object,
    }
})
</script>

<template>
    <OperationModal>
        <OperationItem title="preview">
            <UPreviewDialog :item-id="item.id"/>
        </OperationItem>

        <OperationItem title="Clone">
            <CloneBeneficiaryModal :item="item"/>
        </OperationItem>

        <OperationItem title="Update">
            <UpdateBeneficiaryModal :item="item"/>
        </OperationItem>

        <OperationItem title="Delete">
            <DeleteButton :id="item.id"/>
        </OperationItem>
    </OperationModal>
</template>

<style scoped>

</style>
