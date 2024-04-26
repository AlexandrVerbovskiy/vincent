<script setup>
import {ref, watch} from "vue";
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import EditDocumentHeading from "@/Components/Table/Snippets/DocumentHeading/EditDocumentHeading.vue";
import useCreateButton from "@/Components/composables/buttons/create.js";
import useUpdateButton from "@/Components/composables/buttons/update.js";
import EditNoRadiationTitle from "@/Components/Table/Snippets/Certificates/NoRadiation/Title/EditNoRadiationTitle.vue";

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

const {createButton} = useCreateButton('title');
const {updateButton} = useUpdateButton('title');
</script>

<template>
    <USnippetInput
        v-model="modalValue"
        :items="items"
        :item-title="'title'"
        :error="error"
        label="Title"
        return-id
    >
        <!-- Add new -->
        <template v-slot:create="{ onCreate }">
            <EditNoRadiationTitle
                action="create"
                header-form="Create new title"
                route-name="v1.no.radiation.title.store"

                :button="createButton"
                @on:response="onCreate"
            />
        </template>

        <!-- Update -->
        <template v-slot:update="{ onUpdate,updatedItem }">
            <EditNoRadiationTitle
                action="update"
                header-form="Update title"
                route-name="v1.no.radiation.title.update"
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
                route-name="v1.no.radiation.title.delete"
                :selected-items="props.modelValue"
                :disabled="!modalValue || modalValue.length < 1"

                @on:delete="onDelete"
            />
        </template>
    </USnippetInput>
</template>

<style scoped>

</style>

