<script setup>
import {ref, watch} from 'vue';
import UEditDialog from "@/Components/UComponent/UEditDialog.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UForm from "@/Components/UComponent/Form/UForm.vue";
import {useForm} from "@inertiajs/vue3";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import useModels from "@/Components/composables/models/models.js";
import ULazyAutocompleteInput from "@/Components/UComponent/Form/ULazyAutocompleteInput.vue";
import UCombobox from "@/Components/UComponent/Form/UCombobox.vue";

const {getModels} = useModels();

const emits = defineEmits([
    'on:response',
])

const props = defineProps({
    item: {
        type: Object,
    },
    action: {
        type: String,
        required: true,
    },
    headerForm: {
        type: String,
        required: true,
    },
    routeName: {
        type: String,
        required: true,
    },
    button: {
        title: {
            type: String,
        },
        icon: {
            type: String,
            default: 'mdi mdi-text-box-edit-outline',
        },
    },
    disabled: Boolean,
    buttonTooltip: String,
});

const dialog = ref(false);

const errors = ref({});

const getErrors = (value) => {
    errors.value = value;
}

const getResponse = (response) => {
    emits('on:response', response);
}

watch(dialog, (open) => {
    if (open) {
        getModels(['SellerBank'])
        prepareForm();
    }
})

// changed
const form = useForm({
    title: null,
    bank_name: null,
    account_number: null,
    swift_code: null,
    address: null,
});

const prepareForm = () => {
    if (props.item) {
        form.title = props.item.title;
        form.bank_name = props.item.bank_name;
        form.account_number = props.item.account_number;
        form.swift_code = props.item.swift_code;
        form.address = props.item.address;
    }
}
</script>

<template>
    <UEditDialog
        v-model:dialog="dialog"
        :button="button"
        :disabled="disabled"
        :button-tooltip="buttonTooltip"
    >
        <UForm
            :action="action"
            :header-form="headerForm"
            :route-name="routeName"
            :item="item"

            v-model:form="form"
            @on:errors="getErrors"
            @on:response="getResponse"
            @close:form="dialog = false"
        >
            <!-- Bank Title -->
            <UInput
                class="col-sm-12"
                v-model="form.title"
                v-model:error="form.errors.title"
            >
                Bank Title
            </UInput>

            <!-- Bank Name -->
            <UInput
                class="col-sm-12"
                v-model="form.bank_name"
                v-model:error="form.errors.bank_name"
            >
                Bank Name
            </UInput>

            <!-- Account Number -->
            <UInput
                class="col-sm-12"
                v-model="form.account_number"
                v-model:error="form.errors.account_number"
            >
                Account Number
            </UInput>

            <!-- Swift Code -->
            <UInput
                class="col-sm-12"
                v-model="form.swift_code"
                v-model:error="form.errors.swift_code"
            >
                Swift Code
            </UInput>

            <!-- Address -->
            <UInput
                class="col-sm-12"
                v-model="form.address"
                v-model:error="form.errors.address"
            >
                Address
            </UInput>
        </UForm>
    </UEditDialog>
</template>

<style scoped>

</style>
