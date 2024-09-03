<script setup>
import {ref, watch} from 'vue';
import UEditDialog from "@/Components/UComponent/UEditDialog.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UForm from "@/Components/UComponent/Form/UForm.vue";
import {useForm} from "@inertiajs/vue3";
import HeadingEditor from "@/Components/UComponent/CKEditor/HeadingEditor.vue";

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
        form.heading.title = props.item.title;
        form.heading.template = props.item.template;
    }
}

watch(dialog, (open) => {
    if (open) {
        prepareForm();
    }
})

const form = useForm({
    heading: {
        title: null,
        template: '',
    },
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
            <!-- Name of template -->
            <UInput
                class="pl-5 pr-5"
                v-model="form.heading.title"
                v-model:error="form.errors['heading.title']"
            >
                Name of template
            </UInput>

            <!--  Template -->
            <HeadingEditor
                v-model="form.heading.template"
                class="pl-5 pr-5"
            >
                Template
            </HeadingEditor>
        </UForm>
    </UEditDialog>
</template>

<style scoped>

</style>
