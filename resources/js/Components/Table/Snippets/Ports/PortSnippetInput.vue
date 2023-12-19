<script setup>
import {ref, watch} from "vue";
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import OperationSnippetModal from "@/Components/Table/Parts/Operation/OperationSnippetModal.vue";
import DeleteSnippetsButton from "@/Components/Table/Buttons/DeleteSnippetsButton.vue";
import EditVessel from "@/Components/Table/Snippets/Vessel/EditVessel.vue";
import EditOtherTerm from "@/Components/Table/Snippets/OtherTerms/EditOtherTerm.vue";
import EditContractTerm from "@/Components/Table/Snippets/ContractTerms/EditContractTerm.vue";
import ULazyAutocompleteInput from "@/Components/UComponent/Form/ULazyAutocompleteInput.vue";
import EditPort from "@/Components/Table/Snippets/Ports/EditPort.vue";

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
    label: String,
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
    title: 'Add new port',
    icon: 'mdi mdi-plus-box-outline',
});

const updateButton = ref({
    title: 'Update port',
});
</script>

<template>
    <USnippetInput
        v-model="modalValue"
        :items="items"
        :item-title="'port_country_name'"
        :filter-keys="['raw.port_country_name','raw.un_code']"
        :close-form-dialog="closeFormDialog"
        :error="error"
        :label="label"
    >
        <OperationSnippetModal>
            <!-- Add new -->
            <OperationItem>
                <EditPort
                    action="create"
                    header-form="Create new port"
                    route-name="v1.port.store"

                    :button="createButton"
                    @on:response="create"
                />
            </OperationItem>

            <!-- Update -->
            <OperationItem>
                <EditPort
                    action="update"
                    header-form="Update port"
                    route-name="v1.port.update"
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
                    route-name="v1.port.delete"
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

