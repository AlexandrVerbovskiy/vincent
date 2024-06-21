<script setup>
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import useCreateButton from "@/Components/composables/buttons/create.js";
import useUpdateButton from "@/Components/composables/buttons/update.js";
import useModelValue from "@/Components/composables/modelValue.js";
import EditPaymentTerm from "@/Components/Table/Snippets/PaymentTerms/EditPaymentTerm.vue";

const props = defineProps({
    modelValue: {
        type: [Object, Number],
    },
    error: String,
    items: Array,
})

const modalValue = useModelValue(props);

const {createButton} = useCreateButton('new Payment Term');

const {updateButton} = useUpdateButton('Payment Term');
</script>

<template>
    <USnippetInput
        v-model="modalValue"
        :items="items"
        :item-title="'name'"
        :error="error"
        label="Payment Terms"
        multiple
        return-id
    >
        <!-- Add new -->
        <template v-slot:create="{ onCreate }">
            <EditPaymentTerm
                action="create"
                header-form="Create new Payment Term"
                route-name="v1.payment.term.store"

                :button="createButton"
                @on:response="onCreate"
            />
        </template>

        <!-- Update -->
        <template v-slot:update="{ updateItemsList,itemForUpdate }">
            <EditPaymentTerm
                action="update"
                header-form="Update Payment Term"
                route-name="v1.payment.term.update"
                button-tooltip="Need to select 1 item"
                :item="itemForUpdate"

                :disabled="!modalValue || (modalValue.length > 1 || modalValue.length <= 0)"
                :button="updateButton"
                @on:response="updateItemsList"
            />
        </template>

        <!-- Delete-->
        <template v-slot:delete="{ onDelete }">
            <DeleteSnippetsButton
                route-name="v1.payment.term.delete"
                tooltip="Need to select items"

                :selected-items="props.modelValue"
                :disabled="!modalValue || modalValue.length < 1"

                @on:delete="onDelete"
            />
        </template>
    </USnippetInput>
</template>

<style scoped>

</style>

