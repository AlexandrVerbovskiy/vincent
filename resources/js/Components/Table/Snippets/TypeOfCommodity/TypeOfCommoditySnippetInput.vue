<script setup>
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import useModelValue from "@/Components/composables/modelValue.js";
import useCreateButton from "@/Components/composables/buttons/create.js";
import useUpdateButton from "@/Components/composables/buttons/update.js";
import EditTypeOfCommodity from "@/Components/Table/Snippets/TypeOfCommodity/EditTypeOfCommodity.vue";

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

const {createButton} = useCreateButton('type of commodity', 'create');
const {updateButton} = useUpdateButton('type of commodity', 'update');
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
        <!-- Add new -->
        <template v-slot:create="{ onCreate }">
            <EditTypeOfCommodity
                action="create"
                header-form="Create new type of commodity"
                route-name="v1.type.of.commodity.store"

                :button="createButton"
                @on:response="onCreate"
            />
        </template>

        <!-- Update -->
        <template v-slot:update="{ onUpdate,updatedItem }">
            <EditTypeOfCommodity
                action="update"
                header-form="Update type of commodity"
                route-name="v1.type.of.commodity.update"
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
                route-name="v1.type.of.commodity.delete"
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

