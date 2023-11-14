<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import UpdateLandTransportQuoteModal
    from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/LandTransportQuote/UpdateLandTransportQuoteModal.vue";
import UpdateShippingLineModal from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/ShippingLineQuote/UpdateShippingLineModal.vue";
import CloneShippingLineModal from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/ShippingLineQuote/CloneShippingLineModal.vue";
import OperationDelete from "@/Pages/Form/OperationDelete.vue";

defineProps({
    item: {
        type: Object,
        required: true,
    },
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
                            <div style="margin-right: 11px;">Clone</div>
                            <CloneShippingLineModal :item="item"></CloneShippingLineModal>
                        </div>

<!--                        <div class="operation-item">-->
<!--                            <div style="margin-right: 11px;">Update</div>-->
<!--                            <UpdateShippingLineModal :item="item"></UpdateShippingLineModal>-->
<!--                        </div>-->

<!--                        <OperationDelete :id="item.id"></OperationDelete>-->
                    </div>
                </v-list-item>
            </v-list>
        </v-menu>
    </div>
</template>

<style scoped>

</style>
