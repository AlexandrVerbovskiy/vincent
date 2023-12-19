<script setup>
import {ref, watch} from "vue";
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import OperationSnippetModal from "@/Components/Table/Parts/Operation/OperationSnippetModal.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import EditDocumentHeading from "@/Components/Table/Snippets/DocumentHeading/EditDocumentHeading.vue";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    modelValue: {
        type: Object,
        default: [],
    },
    error: String,
    items: Array,
})

const modalValue = ref(props.modelValue);

const items = ref(props.items);

const updatedItem = ref({});

const closeFormDialog = ref(false);

const create = (item) => {
    // if multiple snippet
    if (modalValue.value) {
        modalValue.value.push(item);
    } else {
        modalValue.value = [item];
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
    }else if(newValue){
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
    items.value = newItems;
}, {immediate: true})

// changed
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
        :close-form-dialog="closeFormDialog"
        :error="error"
        label="Heading"
    >
        <OperationSnippetModal>
            <!-- Add new -->
            <OperationItem>
                <EditDocumentHeading
                    action="create"
                    header-form="Create new heading template"
                    route-name="v1.document.heading.store"

                    :button="createButton"
                    @on:response="create"
                />
            </OperationItem>

            <!-- Update -->
            <OperationItem>
                <EditDocumentHeading
                    action="update"
                    header-form="Update heading template"
                    route-name="v1.document.heading.update"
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
                    route-name="v1.document.heading.delete"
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

