<script setup>
import {ref, watch} from "vue";
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import EditOtherTerm from "@/Components/Table/Snippets/OtherTerms/EditOtherTerm.vue";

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
        :item-title="'title'"
        :error="error"
        label="Other Term"
        multiple
        return-id
    >
        <!-- Add new -->
        <template v-slot:create="{ onCreate }">
            <EditOtherTerm
                action="create"
                header-form="Create new term"
                route-name="v1.other.term.store"

                :button="createButton"
                @on:response="onCreate"
            />
        </template>

        <!-- Update -->
        <template v-slot:update="{ updateItemsList,itemForUpdate }">
            <EditOtherTerm
                action="update"
                header-form="Update term"
                route-name="v1.other.term.update"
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
                route-name="v1.other.term.delete"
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

