<script setup>
import {ref, watch} from "vue";
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import OperationSnippetModal from "@/Components/Table/Parts/Operation/OperationSnippetModal.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import EditPort from "@/Components/Table/Snippets/Ports/EditPort.vue";
import EditCommodity from "@/Components/Table/Snippets/Commodity/EditCommodity.vue";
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
    title: 'Add new commodity',
    icon: 'mdi mdi-plus-box-outline',
});

const updateButton = ref({
    title: 'Update commodity',
});
</script>

<template>
    <USnippetInput
        v-model="modalValue"
        :items="items"
        :item-title="'name'"
        :filter-keys="['raw.name']"
        :error="error"
        :label="label"
        :return-id="returnId"
    >
        <template v-slot:create="{ onCreate }">
            <EditCommodity
                action="create"
                header-form="Create new commodity"
                route-name="v1.commodity.store"

                :button="createButton"
                @on:response="onCreate"
            />
        </template>

        <template v-slot:update="{ onUpdate,updatedItem }">
            <EditCommodity
                action="update"
                header-form="Update commodity"
                route-name="v1.commodity.update"
                button-tooltip="Need to select item"
                :item="updatedItem"

                :disabled="!modalValue || (modalValue.length > 1 || modalValue.length <= 0)"
                :button="updateButton"
                @on:response="onUpdate"
            />
        </template>

        <template v-slot:delete="{ onDelete }">
            <DeleteSnippetsButton
                route-name="v1.commodity.delete"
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

