<script setup>
import UMultipleInput from "@/Components/UComponent/Form/Inputs/UMultipleInput.vue";
import HeadingEditor from "@/Components/UComponent/CKEditor/HeadingEditor.vue";
import UDialogPersistent from "@/Components/UComponent/Dialogs/UDialogPersistent.vue";
import {ref, watch} from "vue";
import {useForm} from "@inertiajs/vue3";
import UInput from "@/Components/UComponent/Form/UInput.vue";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    modelValue: [Object],
    error: String,
    items: Array,
})

const value = ref(props.modelValue);

watch(value, () => {
    emits('update:modelValue', value.value);
})

watch(() => props.modelValue, (newValue) => {
    value.value = newValue;
});

const form = useForm({
    heading: {
        title: null,
        template: null,
    },
})

const closeDialog = ref(false)

const saveHeading = () => {
    form.post(route('document.title.store'), {
        onSuccess: (response) => {
            value.value = response.props.data;
            props.items.push(response.props.data);
            form.reset();
            closeDialog.value = true;
        }
    });
};

const reset = () => {
    form.reset();
    form.errors = {};
}
</script>

<template>
    <UMultipleInput
        label="Heading"
        :error="error"
    >
        <!-- select -->
        <v-autocomplete
            class="nifty-autocomplete multi-input-first"
            v-model="value"
            :items="items"
            :item-title="'title'"
            variant="outlined"
            hide-details
            clearable
            hide-selected
            return-object
        />

        <!-- add new-->
        <UDialogPersistent
            @save:button="saveHeading()"
            @close-dialog="reset"
            :close-dialog="closeDialog"
            save-button
            width="70%"
            button-icon="mdi mdi-plus"
            button-classes="btn btn-secondary create-input-btn"
        >
            <UInput
                class="pl-5 pr-5"
                v-model="form.heading.title"
                :error="form.errors['heading.title']"
            >
                Name of template
            </UInput>

            <HeadingEditor
                v-model="form.heading.template"
                class="p-5"
            >
                Template
            </HeadingEditor>
        </UDialogPersistent>
    </UMultipleInput>
</template>

<style scoped>

</style>
