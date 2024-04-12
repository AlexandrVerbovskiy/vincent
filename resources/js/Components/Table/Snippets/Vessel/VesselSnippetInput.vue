<script setup>
import {ref, watch} from "vue";
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import EditDocument from "@/Components/Table/Snippets/Document/EditDocument.vue";
import OperationSnippetModal from "@/Components/Table/Parts/Operation/OperationSnippetModal.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import EditVessel from "@/Components/Table/Snippets/Vessel/EditVessel.vue";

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

const items = ref(props.items);

const updatedItem = ref({});

const closeFormDialog = ref(false);

const create = (item) => {
    // if multiple snippet
    if (modalValue.value && typeof modalValue.value === "object") {
        modalValue.value.push(item);
    } else {
        modalValue.value = item.id;
    }

    items.value.push(item);
}

const update = (item) => {
    // search matches
    for (let i = 0; i < props.items.length; i++) {
        if (props.items[i].id === item.id) {
            props.items[i] = item
            modalValue.value = [item];
            break;
        }
    }
}

const onDelete = (deletedItems) => {
    items.value = items.value.filter(item => !deletedItems.includes(item.id));
    modalValue.value = [];
}

watch(modalValue, (newValue) => {
    // set updated selected
    if (newValue && modalValue.value.length === 1) {
        // if multiple
        updatedItem.value = modalValue.value[0];
    } else if (newValue && typeof newValue === "object") {
        //if single
        updatedItem.value = newValue;
    }

    emits('update:modelValue', modalValue.value);
}, {immediate: true, deep: true})

watch(() => props.modelValue, (newValue) => {
    modalValue.value = newValue;
});

// update items in list
watch(() => props.items, (newItems) => {
    if (typeof modalValue.value === "number" && props.items) {
        //if just element id
        const foundItem = newItems.find(item => item.id === modalValue.value);

        updatedItem.value = foundItem ? foundItem : null;
    }

    items.value = newItems;
}, {immediate: true})

// changed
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
        :close-form-dialog="closeFormDialog"
        :error="error"
        label="Vessel"
        multiple
    >
        <OperationSnippetModal>
            <!-- Add new -->
            <OperationItem>
                <EditVessel
                    action="create"
                    header-form="Create new vessel"
                    route-name="v1.vessel.store"

                    :button="createButton"
                    @on:response="create"
                />
            </OperationItem>

            <!-- Update -->
            <OperationItem>
                <EditVessel
                    action="update"
                    header-form="Update vessel"
                    route-name="v1.vessel.update"
                    button-tooltip="Need to select item"
                    :item="updatedItem"

                    :disabled="!modalValue || (modalValue.length > 1 || modalValue.length <= 0)"
                    :button="updateButton"
                    @on:response="update"
                />
            </OperationItem>

            <!-- Delete-->
            <OperationItem>
                <DeleteSnippetsButton
                    route-name="v1.vessel.delete"
                    tooltip="Need to select item"

                    :selected-items="props.modelValue"
                    :disabled="!modalValue || modalValue.length < 1"

                    @on:delete="onDelete"
                />
            </OperationItem>
        </OperationSnippetModal>
    </USnippetInput>
</template>

<style scoped>

</style>

