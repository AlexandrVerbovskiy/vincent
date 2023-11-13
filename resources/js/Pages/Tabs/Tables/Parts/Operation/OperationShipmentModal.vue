<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateSaleOrderModal from "@/Pages/Tabs/Tables/Modal/Orders/SaleOrder/UpdateSaleOrderModal.vue";
import UpdatePurchaseOrderModal from "@/Pages/Tabs/Tables/Modal/Orders/PurchaseOrder/UpdatePurchaseOrderModal.vue";
import AttachmentsModal from "@/Pages/Tabs/Tables/Parts/AttachmentsModal.vue";
import UpdateShippingLineModal from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/ShippingLineQuote/UpdateShippingLineModal.vue";
import UpdateShipmentModal from "@/Pages/Tabs/Tables/Modal/Shipment/UpdateShipmentModal.vue";

const props = defineProps({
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

                        <div class="operation-item">
                            <div style="margin-right: 11px;">Update</div>
                            <UpdateShipmentModal :item="props.item"/>
                        </div>

                        <div class="operation-item">
                            <div style="margin-right: 11px;">Delete</div>
                            <slot name="delete">
                                <DeleteButton :id="props.item.id"/>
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
