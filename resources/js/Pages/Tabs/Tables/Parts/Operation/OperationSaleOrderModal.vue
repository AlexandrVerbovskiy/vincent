<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import usePrinter from "@/Components/composables/printer.js";
import UpdateSaleOrderModal from "@/Pages/Tabs/Tables/Modal/Orders/SaleOrder/UpdateSaleOrderModal.vue";
import {inject, onMounted} from "vue";
import OperationDelete from "@/Pages/Form/OperationDelete.vue";
import {useForm} from "@inertiajs/vue3";
import OperationShipmentModal from "@/Pages/Tabs/Tables/Parts/Operation/OperationShipmentModal.vue";
import EditSaleOrder from "@/Pages/Tabs/Tables/Modal/EditSaleOrder.vue";

const {doPrint} = usePrinter();

const props = defineProps({
    item: {
        type: Object,
    }
})

const loadFromServer = inject("loadFromServer");
const routes = inject('routes');

let form = useForm({
    id: props.item.id,
});

const destroy = (id) => {
    if (confirm("Are you sure you want to Delete")) {
        form.delete(route(routes.delete, {id}), {
            onSuccess: () => {
                loadFromServer();
            }
        })
    }
}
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

                        <div class="operation-item">
                            <div style="margin-right: 11px;">Delete</div>
                            <button
                                class="mdi mdi-trash-can-outline hover-item"
                                style="font-size: 25px"
                                @click="destroy(item.id)"
                            >
                            </button>
                        </div>
                    </div>
                </v-list-item>
            </v-list>
        </v-menu>
    </div>
</template>

<style scoped>

</style>
