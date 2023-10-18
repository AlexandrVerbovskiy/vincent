<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateSaleOrderModal from "@/Pages/Tabs/Tables/Modal/Orders/SaleOrder/UpdateSaleOrderModal.vue";
import usePrinter from "@/Components/composables/printer.js";

const {doPrint} = usePrinter();

defineProps({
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
                            <div style="margin-right: 11px;">Export</div>
                            <div @click="doPrint(`/sale-orders/export/word/${item.id}`)" style="font-size: 24px" class="mdi mdi-file-download-outline hover-item"></div>
<!--                            <a :href="`/sale-orders/export/word/${item.id}`" style="font-size: 24px" class="mdi mdi-file-download-outline"></a>-->
                        </div>

                        <div class="operation-item">
                            <div style="margin-right: 11px;">Update</div>
                            <UpdateSaleOrderModal :item="item"/>
                        </div>

                        <div class="operation-item">
                            <div style="margin-right: 11px;">Delete</div>
                            <slot name="delete">
                                <DeleteButton :path="`sale.order.delete`" :id="item.id"/>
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
