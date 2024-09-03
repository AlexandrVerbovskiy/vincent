<script setup>
import {ref, watch} from 'vue';
import UEditDialog from "@/Components/UComponent/UEditDialog.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UForm from "@/Components/UComponent/Form/UForm.vue";
import {useForm} from "@inertiajs/vue3";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import useModels from "@/Components/composables/models/models.js";
import ULazyAutocompleteInput from "@/Components/UComponent/Form/ULazyAutocompleteInput.vue";

const {models, getModels} = useModels();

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
        prepareForm();
    }
})

// changed
const form = useForm({
    name: null,
    un_code: null,
    country:null,
});

const prepareForm = () => {

    getModels(['Country']);

    if (props.item) {
        form.name = props.item.name;
        form.un_code = props.item.un_code;
        form.country = props.item.country;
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
            <!-- Name -->
            <UInput
                class="col-sm-12"
                v-model="form.name"
                v-model:error="errors['name']"
            >
                Name
            </UInput>

            <!-- UN Code -->
            <UInput
                class="col-sm-12"
                v-model="form.un_code"
                v-model:error="errors['un_code']"
            >
                UN Code
            </UInput>

            <!-- Country -->
            <ULazyAutocompleteInput
                class="col-sm-12"
                v-model="form.country"
                api-route-name="countries.get"
                :items="models.countries"
                v-model:error="errors['country']"
            >
                Country
            </ULazyAutocompleteInput>

        </UForm>
    </UEditDialog>
</template>

<style scoped>

</style>
