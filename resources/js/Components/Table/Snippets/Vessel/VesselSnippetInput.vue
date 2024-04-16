<script setup>
import {ref, watch} from "vue";
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import EditDocument from "@/Components/Table/Snippets/Document/EditDocument.vue";
import OperationSnippetModal from "@/Components/Table/Parts/Operation/OperationSnippetModal.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import EditVessel from "@/Components/Table/Snippets/Vessel/EditVessel.vue";
import EditBank from "@/Components/Table/Snippets/Bank/EditBank.vue";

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

const modalValue = ref(props.modelValue);

watch(modalValue, (newValue) => {
    emits('update:modelValue', newValue);
}, {immediate: true, deep: true})

watch(() => props.modelValue, (newValue) => {
    modalValue.value = newValue;
});

const createButton = ref({
    title: 'Add new vessel',
    icon: 'mdi mdi-plus-box-outline',
});

const updateButton = ref({
    title: 'Update vessel',
});
</script>

<template>
    <USnippetInput
        v-model="modalValue"
        :items="items"
        :item-title="'name'"
        :filter-keys="['raw.name','raw.imo','raw.code']"
        :error="error"
        label="Vessel"
        :return-id="returnId"
    >
        <!-- Add new -->
        <template v-slot:create="{ onCreate }">
            <EditVessel
                action="create"
                header-form="Create new vessel"
                route-name="v1.vessel.store"

                :button="createButton"
                @on:response="onCreate"
            />
        </template>

        <!-- Update -->
        <template v-slot:update="{ onUpdate,updatedItem }">
            <EditVessel
                action="update"
                header-form="Update vessel"
                route-name="v1.vessel.update"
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
                route-name="v1.vessel.delete"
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

