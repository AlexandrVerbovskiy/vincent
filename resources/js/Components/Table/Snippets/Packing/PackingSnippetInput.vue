<script setup>
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import useCreateButton from "@/Components/composables/buttons/create.js";
import useUpdateButton from "@/Components/composables/buttons/update.js";
import useModelValue from "@/Components/composables/modelValue.js";
import EditContainer from "@/Components/Table/Snippets/Container/EditContainer.vue";
import EditPacking from "@/Components/Table/Snippets/Packing/EditPacking.vue";

const props = defineProps({
    modelValue: {
        type: [Object, Number],
    },
    error: String,
    items: Array,
    label: String,
})

const modalValue = useModelValue(props);

const {createButton} = useCreateButton('New Packing');
const {updateButton} = useUpdateButton('Packing');
</script>

<template>
    <USnippetInput
        v-model="modalValue"
        :items="items"
        :item-title="'name'"
        :error="error"
        label="Packing"
        return-id
    >
        <!-- Add new -->
        <template v-slot:create="{ onCreate }">
            <EditPacking
                action="create"
                header-form="Create new Packing"
                route-name="v1.packing.store"

                :button="createButton"
                @on:response="onCreate"
            />
        </template>

        <!-- Update -->
        <template v-slot:update="{ updateItemsList,itemForUpdate }">
            <EditPacking
                action="update"
                header-form="Update Packing"
                route-name="v1.packing.update"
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
                route-name="v1.packing.delete"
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

