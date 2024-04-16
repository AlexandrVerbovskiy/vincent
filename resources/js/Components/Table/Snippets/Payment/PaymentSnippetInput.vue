<script setup>
import {ref, watch} from "vue";
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import OperationSnippetModal from "@/Components/Table/Parts/Operation/OperationSnippetModal.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import EditPort from "@/Components/Table/Snippets/Ports/EditPort.vue";
import EditCommodity from "@/Components/Table/Snippets/Commodity/EditCommodity.vue";
import EditBank from "@/Components/Table/Snippets/Bank/EditBank.vue";
import EditPayment from "@/Components/Table/Snippets/Payment/EditPayment.vue";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    modelValue: {
        type: [Object, Number],
    },
    error: String,
    items: Array,
    label: String,
    returnId: {
        type: Boolean,
        default: false,
    }
})

const modalValue = ref(props.modelValue);

watch(modalValue, (newValue) => {
    emits('update:modelValue', newValue);
}, {immediate: true, deep: true})

watch(() => props.modelValue, (newValue) => {
    modalValue.value = newValue;
});

const createButton = ref({
    title: 'Add new payment',
    icon: 'mdi mdi-plus-box-outline',
});

const updateButton = ref({
    title: 'Update payment',
});
</script>

<template>
    <USnippetInput
        v-model="modalValue"
        :items="items"
        :item-title="'name'"
        :error="error"
        :label="label"
        :return-id="returnId"
    >
        <template v-slot:create="{ onCreate }">
            <EditPayment
                action="create"
                header-form="Create new payment"
                route-name="v1.payment.store"

                :button="createButton"
                @on:response="onCreate"
            />
        </template>

        <template v-slot:update="{ onUpdate,updatedItem }">
            <EditPayment
                action="update"
                header-form="Update payment"
                route-name="v1.payment.update"
                button-tooltip="Need to select item"
                :item="updatedItem"

                :disabled="!modalValue || (modalValue.length > 1 || modalValue.length <= 0)"
                :button="updateButton"
                @on:response="onUpdate"
            />
        </template>

        <template v-slot:delete="{ onDelete }">
            <DeleteSnippetsButton
                route-name="v1.payment.delete"
                tooltip="Need to select item"

                :selected-items="modalValue"
                :disabled="!modalValue || modalValue.length < 1"

                @on:delete="onDelete"
            />
        </template>
    </USnippetInput>
</template>

<style scoped>

</style>

