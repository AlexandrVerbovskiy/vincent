<script setup>
import {ref, watch} from "vue";
import USnippetInput from "@/Components/Table/Snippets/USnippetInput.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import EditPayment from "@/Components/Table/Snippets/Payment/EditPayment.vue";
import EditPaymentType from "@/Components/Table/Snippets/PaymentType/EditPaymentType.vue";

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
        label="Payment"
    >
        <template v-slot:create="{ onCreate }">
            <EditPaymentType
                action="create"
                header-form="Create new payment type"
                route-name="v1.payment.type.store"

                :button="createButton"
                @on:response="onCreate"
            />
        </template>

        <template v-slot:update="{ onUpdateItemsList,itemForUpdate }">
            <EditPaymentType
                action="update"
                header-form="Update payment type"
                route-name="v1.payment.type.update"
                button-tooltip="Need to select item"
                :item="itemForUpdate"

                :disabled="!modalValue || (modalValue.length > 1 || modalValue.length <= 0)"
                :button="updateButton"
                @on:response="onUpdateItemsList"
            />
        </template>

        <template v-slot:delete="{ onDelete }">
            <DeleteSnippetsButton
                route-name="v1.payment.type.delete"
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

