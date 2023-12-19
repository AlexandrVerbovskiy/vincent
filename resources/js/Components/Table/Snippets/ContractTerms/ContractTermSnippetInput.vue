<script setup>
import {ref, watch} from "vue";
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import OperationSnippetModal from "@/Components/Table/Parts/Operation/OperationSnippetModal.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import EditVessel from "@/Components/Table/Snippets/Vessel/EditVessel.vue";
import EditOtherTerm from "@/Components/Table/Snippets/OtherTerms/EditOtherTerm.vue";
import EditContractTerm from "@/Components/Table/Snippets/ContractTerms/EditContractTerm.vue";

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
    title: 'Add new term',
    icon: 'mdi mdi-plus-box-outline',
});

const updateButton = ref({
    title: 'Update term',
});
</script>

<template>
    <USnippetInput
        v-model="modalValue"
        :items="items"
        :item-title="'term'"
        :close-form-dialog="closeFormDialog"
        :error="error"
        label="Contract Terms"
        multiple
    >
        <OperationSnippetModal>
            <!-- Add new -->
            <OperationItem>
                <EditContractTerm
                    action="create"
                    header-form="Create new term"
                    route-name="v1.contract.term.store"

                    :button="createButton"
                    @on:response="create"
                />
            </OperationItem>

            <!-- Update -->
            <OperationItem>
                <EditContractTerm
                    action="update"
                    header-form="Update term"
                    route-name="v1.contract.term.update"
                    button-tooltip="Need to select 1 item"
                    :item="updatedItem"

                    :disabled="!modalValue || (modalValue.length > 1 || modalValue.length <= 0)"
                    :button="updateButton"
                    @on:response="update"
                />
            </OperationItem>

            <!-- Delete-->
            <OperationItem>
                <DeleteSnippetsButton
                    route-name="v1.contract.term.delete"
                    tooltip="Need to select items"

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

