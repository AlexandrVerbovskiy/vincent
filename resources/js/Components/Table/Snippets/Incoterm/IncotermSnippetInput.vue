<script setup>
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import EditVessel from "@/Components/Table/Snippets/Vessel/EditVessel.vue";
import useCreateButton from "@/Components/composables/buttons/create.js";
import useUpdateButton from "@/Components/composables/buttons/update.js";
import useModelValue from "@/Components/composables/modelValue.js";
import EditIncoterm from "@/Components/Table/Snippets/Incoterm/EditIncoterm.vue";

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

const {createButton} = useCreateButton('New Incoterm');
const {updateButton} = useUpdateButton('Incoterm');
</script>

<template>
    <USnippetInput
        v-model="modalValue"
        :items="items"
        :item-title="'title'"
        :filter-keys="['raw.title','raw.code']"
        :error="error"
        label="Incoterm"
        :return-id="returnId"
    >
        <!-- Add new -->
        <template v-slot:create="{ onCreate }">
            <EditIncoterm
                action="create"
                header-form="Create new incoterm"
                route-name="v1.incoterm.store"

                :button="createButton"
                @on:response="onCreate"
            />
        </template>

        <!-- Update -->
        <template v-slot:update="{ onUpdate,updatedItem }">
            <EditIncoterm
                action="update"
                header-form="Update Incoterm"
                route-name="v1.incoterm.update"
                button-tooltip="Need to select item"
                :item="updatedItem"

                :disabled="!modalValue || (modalValue.length > 1 || modalValue.length <= 0)"
                :button="updateButton"
                @on:response="onUpdate"
            />
        </template>

        <!-- Delete-->
        <template v-slot:delete="{ onDelete }">
            <DeleteSnippetsButton
                route-name="v1.incoterm.delete"
                tooltip="Need to select item"

                :selected-items="props.modelValue"
                :disabled="!modalValue || modalValue.length < 1"

                @on:delete="onDelete"
            />
        </template>
    </USnippetInput>
</template>

<style scoped>

</style>

