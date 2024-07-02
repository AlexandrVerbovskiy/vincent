<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import UpdateProformaInvoiceModal from "@/Pages/Tabs/Invoices/ProformaInvoice/Modal/UpdateProformaInvoiceModal.vue";
import CloneProformaInvoiceModal from "@/Pages/Tabs/Invoices/ProformaInvoice/Modal/CloneProformaInvoiceModal.vue";
import ExportPdfButton from "@/Components/Table/Buttons/ExportPdfButton.vue";
import ExportExcelButton from "@/Components/Table/Buttons/ExportExcelButton.vue";
import CreateCommercialInvoiceModal
    from "@/Pages/Tabs/Invoices/CommercialInvoice/Modal/CreateCommercialInvoiceModal.vue";
import useCreateButton from "@/Components/composables/buttons/create.js";
import UPreviewDialog from "@/Components/UComponent/Dialogs/UPreviewDialog.vue";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";

const { createButton: createCommercialInvoiceButton } = useCreateButton('Commercial Invoice', 'commercialInvoice');

const props = defineProps({
    item: {
        type: Object,
    }
})

// attach proforma_invoice_id for invoices
props.item.proforma_invoice_id  = props.item.id;
</script>

<template>
    <OperationModal>
        <OperationItem title="preview">
            <UPreviewDialog :item-id="item.id"/>
        </OperationItem>

        <OperationItem>
            <CreateCommercialInvoiceModal :item="item" :button="createCommercialInvoiceButton"/>
        </OperationItem>

        <OperationItem title="Export Excel">
            <OperationModal location="end" :open-on-hover="false">
                <template #activator="{props}">
                    <OperationButton
                        icon="mdi mdi-file-excel-box"
                        v-bind="props"
                    >
                        Export Excel
                    </OperationButton>
                </template>

                <OperationItem title="As it is">
                    <ExportExcelButton
                        type="deposit"
                        :path="'proforma-invoices/export/excel'"
                        :item-id="item.id"
                    >
                        As it is
                    </ExportExcelButton>
                </OperationItem>

                <OperationItem title="General">
                    <ExportExcelButton
                        type="general"
                        :path="'proforma-invoices/export/excel'"
                        :item-id="item.id"
                    >
                        General
                    </ExportExcelButton>
                </OperationItem>
            </OperationModal>
        </OperationItem>

        <OperationItem title="Export Pdf">
            <OperationModal location="end" :open-on-hover="false">
                <template #activator="{props}">
                    <OperationButton
                        icon="mdi mdi-file-pdf-box"
                        v-bind="props"
                    >
                        Export PDF
                    </OperationButton>
                </template>

                <OperationItem title="As it is">
                    <ExportPdfButton
                        type="deposit"
                        :path="'proforma-invoices/export/pdf'"
                        :item-id="item.id"
                    >
                        As it is
                    </ExportPdfButton>
                </OperationItem>

                <OperationItem title="General">
                    <ExportPdfButton
                        type="general"
                        :path="'proforma-invoices/export/pdf'"
                        :item-id="item.id"
                    >
                        General
                    </ExportPdfButton>
                </OperationItem>
            </OperationModal>
        </OperationItem>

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
