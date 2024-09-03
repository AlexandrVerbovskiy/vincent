<script setup>
import {ref, watch} from 'vue';
import UEditDialog from "@/Components/UComponent/UEditDialog.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UForm from "@/Components/UComponent/Form/UForm.vue";
import {useForm} from "@inertiajs/vue3";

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

const prepareForm = () => {
    if (props.item) {
        form.code = props.item.code;
        form.name = props.item.name;
        form.imo = props.item.imo;
    }
}

watch(dialog, (open) => {
    if (open) {
        prepareForm();
    }
})

// change form
const form = useForm({
    code: null,
    name: null,
    imo: null,
});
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
            <!-- Code -->
            <UInput
                class="col-sm-12"
                v-model="form.code"
                v-model:error="errors['code']"
            >
                Code
            </UInput>

            <!-- Name -->
            <UInput
                class="col-sm-12"
                v-model="form.name"
                v-model:error="errors['name']"
            >
                Name
            </UInput>

            <!-- IMO / NO -->
            <UInput
                class="col-sm-12"
                v-model="form.imo"
                v-model:error="errors['imo']"
            >
                IMO / NO
            </UInput>
        </UForm>
    </UEditDialog>
</template>

<style scoped>

</style>
