<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import ExportPdfButton from "@/Components/Table/Buttons/ExportPdfButton.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import UpdateCommercialInvoiceModal
    from "@/Pages/Tabs/Invoices/CommercialInvoice/Modal/UpdateCommercialInvoiceModal.vue";
import ExportExcelButton from "@/Components/Table/Buttons/ExportExcelButton.vue";
import CloneCommercialInvoiceModal from "@/Pages/Tabs/Invoices/CommercialInvoice/Modal/CloneCommercialInvoiceModal.vue";
import CertificatesModal from "@/Components/UComponent/Certificates/CertificatesModal.vue";
import UPreviewDialog from "@/Components/UComponent/Dialogs/UPreviewDialog.vue";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";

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

        <OperationItem title="Certificates">
            <CertificatesModal
                :item="item"
                :delete-route="'commercial.invoice.certificate.delete'"
                :get-certificates-route="`/commercial-invoices/certificates/get/${item.id}`"
                :get-lc-route="`/commercial-invoices/lc/get/${item.id}`"
            />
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
                        :path="'commercial-invoices/export/excel'"
                        :item-id="item.id"
                    >
                        Less Deposit Value
                    </ExportExcelButton>
                </OperationItem>

                <OperationItem title="Total Value">
                    <ExportExcelButton
                        type="general"
                        :path="'commercial-invoices/export/excel'"
                        :item-id="item.id"
                    >
                        Total Value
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

                <OperationItem title="Less Deposit Value">
                    <ExportPdfButton
                        type="deposit"
                        :path="'commercial-invoices/export/pdf'"
                        :item-id="item.id"
                    >
                        Less Deposit Value
                    </ExportPdfButton>
                </OperationItem>

                <OperationItem title="Total Value">
                    <ExportPdfButton
                        type="general"
                        :path="'commercial-invoices/export/pdf'"
                        :item-id="item.id"
                    >
                        Total Value
                    </ExportPdfButton>
                </OperationItem>
            </OperationModal>
        </OperationItem>

        <OperationItem title="Clone">
            <CloneCommercialInvoiceModal :item="item"/>
        </OperationItem>

        <OperationItem title="Update">
            <UpdateCommercialInvoiceModal :item="item"/>
        </OperationItem>

        <OperationItem title="Delete">
            <DeleteButton :id="item.id"/>
        </OperationItem>
    </OperationModal>
</template>

<style scoped>

</style>
