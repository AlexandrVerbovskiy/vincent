<script setup>
import SelectableTableDialog from "@/Components/UComponent/Dialogs/SelectableTableDialog.vue";
import UMultipleInput from "@/Components/UComponent/Form/UMultipleInput.vue";
import OperationSnippetModal from "@/Components/Table/Parts/Operation/OperationSnippetModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import useModelValue from "@/Components/composables/modelValue.js";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import {computed, onMounted, ref} from "vue";
import UConfirmationDialog from "@/Components/UComponent/Dialogs/UConfirmationDialog.vue";

const emits = defineEmits([
    'on:replace',
    'update:modelValue',
])

const props = defineProps({
    modelValue: [Number, Object, null],
    error: {
        type: [String, undefined],
        default: '',
    },
    checkboxesOptions: {
        type: Array,
        default: [],
    },
    label: String,
})

const headers = [
    {text: "-/-", value: "operation", props: {disabled: true}},

    {
        text: "Shipping Line Сode",
        value: "shipping_company.code",
        sortable: true,
        sortBy: 'shipping_companies.code',
        width: 150
    },
    {
        text: "Shipping Line Name",
        value: "shipping_company.name",
        sortable: true,
        sortBy: 'shipping_companies.name',
        width: 150
    },
    {text: "Rate Start Date", value: "rate_start_date", sortable: true, width: 150},
    {text: "Rate End Date", value: "rate_end_date", sortable: true, width: 150},
    {text: "Quote Contract Reference", value: "quote_contract_reference", sortable: true, width: 150},
    {text: "Routing Party", value: "routing_party", sortable: true, width: 150},
    {text: "Commodity Type", value: "type_commodity.name", sortBy: 'typeCommodity.name', sortable: true, width: 150},
    {text: "Overall Freight Rate", value: "overall_freight_rate", sortable: true, width: 75},
    {text: "Currency", value: "currency.code", sortable: true, sortBy: 'currencies.code', width: 150},

    {text: "Load Port", value: "load_port.name", sortable: true, sortBy: 'loadPort.name', width: 150},
    {
        text: "Transshipment Port",
        value: "transshipment_port.name",
        sortBy: 'transshipmentPort.name',
        sortable: true,
        width: 150
    },
    {
        text: "Destination Port",
        value: "destination_port.name",
        sortBy: 'destinationPort.name',
        sortable: true,
        width: 150
    },

    {text: "Container", value: "container.name", sortable: true, sortBy: 'containers.name', width: 150},
    {text: "Origin Country", value: "origin_country.name", sortBy: 'origin_country.name', sortable: true, width: 150},
    {text: "Destination Country", value: "destination_country", sortable: true, width: 150},
    {text: "Email", value: "shipping_company.email", sortable: true, sortBy: 'shipping_companies.email', width: 150},
    {text: "Phone", value: "shipping_company.phone", sortable: true, sortBy: 'shipping_companies.phone', width: 150},
];

const searchItems = [
    {name: 'Shipping Line Сode', value: 'shippingCompany.code'},
    {name: 'Shipping Line Name', value: 'shippingCompany.name'},
    {name: 'Email', value: 'shippingCompany.email'},
    {name: 'Phone', value: 'shippingCompany.phone'},

    {name: 'Rate Start Date', value: 'rate_start_date'},
    {name: 'Rate End Date', value: 'rate_end_date'},

    {name: 'Quote Contract Reference', value: 'quote_contract_reference'},
    {name: 'Routing Party', value: 'routing_party'},
    {name: 'Origin Country', value: 'originCountry.name'},

    {name: "Load Port", value: 'loadPort.name'},
    {name: "Transshipment Port", value: 'transshipmentPort.name'},
    {name: "Destination Port", value: 'destinationPort.Name'},

    {name: 'Destination Country', value: 'destination_country'},
    {name: 'Free Time Port of Loading', value: 'free_time_port_of_loading'},
    {name: 'Commodity', 'value': 'typeCommodity.name'},
    {name: "Container", value: 'container.name'},

    {name: 'Rate Types', value: 'rate_types'},
    {name: 'Currency', value: 'currency.code'},
];

const modelValue = useModelValue(props);

const selectedItem = ref(null);

const dialog = ref(false);

const onSelectItem = (item) => {
    modelValue.value = item.id;
    selectedItem.value = item;

    dialog.value = true;
}
</script>

<template>
    <div>
        <UMultipleInput :label="label">
            <UInput
                class="w-full multi-input-first"
                v-model="modelValue"
                readonly
                without-label
                :error="error"
            />

            <OperationSnippetModal>
                <!-- Look Up -->
                <OperationItem>
                    <SelectableTableDialog
                        route-get="shipping.line.quote.get"
                        :title="label"
                        :headers="headers"
                        :search-items="searchItems"
                        :checkboxes-options="checkboxesOptions"
                        @click-row="onSelectItem"
                    />
                </OperationItem>

                <!-- Clear Text -->
                <OperationItem>
                    <OperationButton
                        @click.prevent="modelValue.value = null;"
                        icon="mdi mdi-tab-remove"
                    >
                        Clear Text
                    </OperationButton>
                </OperationItem>
            </OperationSnippetModal>
        </UMultipleInput>

       <u-confirmation-dialog
           v-model="dialog"
           @on:confirm="emits('on:replace', selectedItem)"
       />
    </div>
</template>

<style scoped>

</style>
