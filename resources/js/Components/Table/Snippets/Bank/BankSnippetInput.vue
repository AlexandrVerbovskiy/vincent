<script setup>
import {ref, watch} from "vue";
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import EditBank from "@/Components/Table/Snippets/Bank/EditBank.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";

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
})

const modalValue = ref(props.modelValue);

watch(modalValue, (newValue) => {
    emits('update:modelValue', newValue);
}, {immediate: true, deep: true})

watch(() => props.modelValue, (newValue) => {
    modalValue.value = newValue;
});

const createButton = ref({
    title: 'Add new bank',
    icon: 'mdi mdi-plus-box-outline',
});

const updateButton = ref({
    title: 'Update bank',
});
</script>

<template>
    <USnippetInput
        v-model="modalValue"
        :items="items"
        :item-title="'title'"
        :error="error"
        :label="label"
        return-id
    >
        <template v-slot:create="{ onCreate }">
            <EditBank
                action="create"
                header-form="Create new bank"
                route-name="v1.bank.store"

                :button="createButton"
                @on:response="onCreate"
            />
        </template>

        <template v-slot:update="{ updateItemsList,itemForUpdate }">
            <EditBank
                action="update"
                header-form="Update bank"
                route-name="v1.bank.update"
                button-tooltip="Need to select item"
                :item="itemForUpdate"

                :disabled="!modalValue || (modalValue.length > 1 || modalValue.length <= 0)"
                :button="updateButton"
                @on:response="updateItemsList"
            />
        </template>

        <template v-slot:delete="{ onDelete }">
            <DeleteSnippetsButton
                route-name="v1.bank.delete"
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

