<script setup>
import {ref} from "vue";
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import EditDocumentHeading from "@/Components/Table/Snippets/DocumentHeading/EditDocumentHeading.vue";
import useModelValue from "@/Components/composables/modelValue.js";

const props = defineProps({
    modelValue: {
        type: [Object, Number],
    },
    error: String,
    items: Array,
    label: String,
})

const modalValue = useModelValue(props);

const createButton = ref({
    title: 'Add new heading template',
    icon: 'mdi mdi-plus-box-outline',
});

const updateButton = ref({
    title: 'Update heading template',
});
</script>

<template>
    <USnippetInput
        v-model="modalValue"
        :items="items"
        :item-title="'title'"
        :error="error"
        label="Heading"
        return-id
    >
        <!-- Add new -->
        <template v-slot:create="{ onCreate }">
            <EditDocumentHeading
                action="create"
                header-form="Create new heading template"
                route-name="v1.document.heading.store"

                :button="createButton"
                @on:response="onCreate"
            />
        </template>

        <!-- Update -->
        <template v-slot:update="{ updateItemsList,itemForUpdate }">
            <EditDocumentHeading
                action="update"
                header-form="Update heading template"
                route-name="v1.document.heading.update"
                button-tooltip="Need to select item"
                :item="itemForUpdate"

                :disabled="!modalValue || (modalValue.length > 1 || modalValue.length <= 0)"
                :button="updateButton"
                @on:response="updateItemsList"
            />
        </template>

        <!-- Delete-->
        <template v-slot:delete="{ onDelete }">
            <DeleteSnippetsButton
                route-name="v1.document.heading.delete"
                :selected-items="props.modelValue"
                :disabled="!modalValue || modalValue.length < 1"

                @on:delete="onDelete"
            />
        </template>
    </USnippetInput>
</template>

<style scoped>

</style>

