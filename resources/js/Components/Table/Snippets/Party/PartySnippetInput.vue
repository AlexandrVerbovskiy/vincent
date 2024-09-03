<script setup>
import SelectableTableDialog from "@/Components/UComponent/Dialogs/SelectableTableDialog.vue";
import UMultipleInput from "@/Components/UComponent/Form/UMultipleInput.vue";
import OperationSnippetModal from "@/Components/Table/Parts/Operation/OperationSnippetModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import useHelpers from "@/Components/composables/helpers.js";
import useModelValue from "@/Components/composables/modelValue.js";
import useParties from "@/Components/composables/models/party.js";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";

const {getErrorKeyFromLabel} = useHelpers();
const {getPartyRawData} = useParties();

const props = defineProps({
    modelValue: [Object, undefined],
    errors: {
        type: [Array, Object, undefined],
        default: [],
    },
    checkboxesOptions: {
        type: Array,
        default: [],
    },
    label: String,
})

const headers = [
    {text: "Code", value: "code", sortable: true},
    {text: "Name", value: "name", sortable: true, width: 150},
    {text: "City", value: "city.name", sortable: true, sortBy: 'cities.name', width: 150},
    {text: "Country", value: "country.name", sortable: true, sortBy: 'countries.name', width: 150},
    {text: "Post Code", value: "post_code", sortable: true, width: 150},
    {text: "Street", value: "street_names", sortable: true, width: 150},
    {text: "Email", value: "email", sortable: true, width: 250},
    {text: "Phone", value: "phone", sortable: true, width: 150},
    {text: "Fax", value: "fax", width: 150},
    {text: "Sales Term", value: "sales_term", sortable: true, width: 150},
    {text: "Party Type", value: "type_names", sortable: true, width: 150},
];

const searchItems = [
    {name: 'Code', value: 'party.code'},
    {name: 'Name', value: 'party.name'},
    {name: 'City', value: 'city.name'},
    {name: 'Country', value: 'country.name'},
    {name: 'Post Code', value: 'party.post_code'},
    {name: 'Street', value: 'streets.name'},
    {name: 'Email', value: 'email'},
    {name: 'Phone', value: 'phone'},
    {name: 'Fax', value: 'fax'},
    {name: 'Sales term', value: 'sales_term'},
];

const customTableSlots = [
    'item-street_names',
    'item-type_names'
];

const modelValue = useModelValue(props, ['id','raw_data'])

const onSelectItem = (item) => {
    modelValue.value.raw_data = getPartyRawData(item);
    modelValue.value.id = item.id;
}

const onRemoveItem = () => {
    modelValue.value.raw_data = null;
    modelValue.value.id = null;
}
</script>

<template>
    <div>
        <UMultipleInput :label="label">
            <UInput
                class="w-full multi-input-first"
                v-model="modelValue.id"
                readonly
                without-label
                v-model:error="errors[`${getErrorKeyFromLabel(label)}.id`]"
            />

            <OperationSnippetModal>
                <!-- Look Up -->
                <OperationItem>
                    <SelectableTableDialog
                        route-get="party.get"
                        :title="label"
                        :headers="headers"
                        :custom-table-slots="customTableSlots"
                        :search-items="searchItems"
                        :checkboxes-options="checkboxesOptions"
                        @click-row="onSelectItem"
                    >
                        <template #item-street_names="{item}">
                            <div v-for="street in item.streets">{{ street.name }}</div>
                        </template>

                        <template #item-type_names="{item}">
                            <div v-for="type in item.types">{{ type.title }}</div>
                        </template>
                    </SelectableTableDialog>
                </OperationItem>

                <!-- Clear Text -->
                <OperationItem>
                    <OperationButton
                        @click.prevent="onRemoveItem"
                        icon="mdi mdi-tab-remove"
                    >
                        Clear Text
                    </OperationButton>
                </OperationItem>
            </OperationSnippetModal>
        </UMultipleInput>

        <UInput
            type="textarea"
            without-label
            v-model="modelValue.raw_data"
            v-model:error="errors[`${getErrorKeyFromLabel(label)}.raw_data`]"
        />
    </div>
</template>

<style scoped>

</style>
