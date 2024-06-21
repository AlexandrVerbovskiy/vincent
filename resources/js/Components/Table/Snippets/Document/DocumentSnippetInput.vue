<script setup>
import {ref, watch} from "vue";
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import EditDocument from "@/Components/Table/Snippets/Document/EditDocument.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import useModelValue from "@/Components/composables/modelValue.js";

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

const modalValue = useModelValue(props);

const createButton = ref({
    title: 'Add new document',
    icon: 'mdi mdi-plus-box-outline',
});

const updateButton = ref({
    title: 'Update document',
});
</script>

<template>
    <USnippetInput
        v-model="modalValue"
        :items="items"
        :item-title="'name'"
        :error="error"
        label="Documents"
        multiple
        return-id
    >
        <!-- Add new -->
        <template v-slot:create="{ onCreate }">
            <EditDocument
                action="create"
                header-form="Create new document"
                route-name="v1.document.store"

                :button="createButton"
                @on:response="onCreate"
            />
        </template>

        <!-- Update -->
        <template v-slot:update="{ updateItemsList,itemForUpdate }">
            <EditDocument
                action="update"
                header-form="Update document"
                route-name="v1.document.update"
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
                route-name="v1.document.delete"
                :selected-items="props.modelValue"
                :disabled="!modalValue || modalValue.length < 1"

                @on:delete="onDelete"
            />
        </template>
    </USnippetInput>
</template>

<style scoped>

</style>

