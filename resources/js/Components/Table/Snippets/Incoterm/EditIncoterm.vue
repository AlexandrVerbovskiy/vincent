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
        form.title = props.item.title;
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
    title: null,
    code: null,
    description: null,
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
            <!-- Title -->
            <UInput
                class="col-sm-12"
                v-model="form.title"
                v-model:error="errors['title']"
            >
                Title
            </UInput>

            <!-- Code -->
            <UInput
                class="col-sm-12"
                v-model="form.code"
                v-model:error="errors['code']"
            >
                Code
            </UInput>

            <!-- Description -->
            <UInput
                class="col-sm-12"
                v-model="form.description"
                v-model:error="errors['description']"
            >
                Description
            </UInput>
        </UForm>
    </UEditDialog>
</template>

<style scoped>

</style>
