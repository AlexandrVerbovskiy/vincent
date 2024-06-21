<script setup>
import {ref} from "vue";
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import EditContractTerm from "@/Components/Table/Snippets/ContractTerms/EditContractTerm.vue";
import useModelValue from "@/Components/composables/modelValue.js";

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

const modalValue = useModelValue(props)

const createButton = ref({
    title: 'Add new term',
    icon: 'mdi mdi-plus-box-outline',
});

const updateButton = ref({
    title: 'Update term',
});
</script>

<template>
    <USnippetInput
        v-model="modalValue"
        :items="items"
        :item-title="'term'"
        :error="error"
        label="Contract Terms"
        multiple
        return-id
    >
        <!-- Add new -->
        <template v-slot:create="{ onCreate }">
            <EditContractTerm
                action="create"
                header-form="Create new term"
                route-name="v1.contract.term.store"

                :button="createButton"
                @on:response="onCreate"
            />
        </template>

        <!-- Update -->
        <template v-slot:update="{ updateItemsList,itemForUpdate }">
            <EditContractTerm
                action="update"
                header-form="Update term"
                route-name="v1.contract.term.update"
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
                route-name="v1.contract.term.delete"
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

