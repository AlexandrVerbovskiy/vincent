<script setup>
import usePrinter from "@/Components/composables/printer.js";
import EditSaleOrder from "@/Pages/Tabs/Tables/Modal/EditSaleOrder.vue";
import OperationDelete from "@/Pages/Form/OperationDelete.vue";

const {doPrint} = usePrinter();

const props = defineProps({
    item: {
        type: Object,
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
                            <div @click="doPrint(`/sale-orders/export/word/${item.id}`)" style="font-size: 24px"
                                 class="mdi mdi-file-download-outline hover-item"></div>
                        </div>

                        <div class="operation-item">
                            <div style="margin-right: 11px;">Update</div>
                            <EditSaleOrder
                                :item="item"
                                :button="{
                                    headerModal:'Update Sale Order',
                                    styles:'font-size: 24px;',
                                    classes:'mdi mdi-text-box-edit-outline hover-item',
                                }"
                                :action="'update'"
                            ></EditSaleOrder>
                        </div>

<!--                        <div class="operation-item">-->
<!--                            <div style="margin-right: 11px;">Update</div>-->
<!--                            <EditSaleOrder-->
<!--                                :item="item"-->
<!--                                :button="{-->
<!--                                    headerModal:'Update Sale Order',-->
<!--                                    styles:'font-size: 24px;',-->
<!--                                    classes:'mdi mdi-text-box-edit-outline hover-item',-->
<!--                                }"-->
<!--                                :action="'update'"-->
<!--                            ></EditSaleOrder>-->
<!--                        </div>-->

                        <OperationDelete :id="item.id"></OperationDelete>
                    </div>
                </v-list-item>
            </v-list>
        </v-menu>
    </div>
</template>

<style scoped>

</style>
