<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import UpdateProformaInvoiceModal from "@/Pages/Tabs/Invoices/ProformaInvoice/Modal/UpdateProformaInvoiceModal.vue";
import CloneProformaInvoiceModal from "@/Pages/Tabs/Invoices/ProformaInvoice/Modal/CloneProformaInvoiceModal.vue";

const props = defineProps({
    item: {
        type: Object,
    }
})
</script>

<template>
    <OperationModal>
        <OperationItem title="Clone">
            <CloneProformaInvoiceModal :item="item"/>
        </OperationItem>

        <OperationItem title="Update">
            <UpdateProformaInvoiceModal :item="item"/>
        </OperationItem>

        <OperationItem title="Delete">
            <DeleteButton :id="item.id"/>
        </OperationItem>
    </OperationModal>
</template>

<style scoped>

</style>
