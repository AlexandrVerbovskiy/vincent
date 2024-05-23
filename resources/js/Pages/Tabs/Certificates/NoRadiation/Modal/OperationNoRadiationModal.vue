<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import UpdateNoRadiationModal from "@/Pages/Tabs/Certificates/NoRadiation/Modal/UpdateNoRadiationModal.vue";
import CloneNoRadiationModal from "@/Pages/Tabs/Certificates/NoRadiation/Modal/CloneNoRadiationModal.vue";
import ExportPdfButton from "@/Components/Table/Buttons/ExportPdfButton.vue";
import ExportDocxButton from "@/Components/Table/Buttons/ExportDocxButton.vue";
import UPreviewDialog from "@/Components/UComponent/Dialogs/UPreviewDialog.vue";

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

<!--        <OperationItem title="Export Docx">-->
<!--            <ExportDocxButton :path="'no-radiation-certificates/export/docx'" :item-id="item.id"/>-->
<!--        </OperationItem>-->

<!--        <OperationItem title="Export Pdf">-->
<!--            <ExportPdfButton :path="'no-radiation-certificates/export/pdf'" :item-id="item.id"/>-->
<!--        </OperationItem>-->

        <OperationItem title="Clone">
            <CloneNoRadiationModal :item="item"/>
        </OperationItem>

        <OperationItem title="Update">
            <UpdateNoRadiationModal :item="item"/>
        </OperationItem>

        <OperationItem title="Delete">
            <DeleteButton :id="item.id"/>
        </OperationItem>
    </OperationModal>
</template>

<style scoped>

</style>
