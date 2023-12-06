<script setup>
import HeadingEditor from "@/Components/UComponent/CKEditor/HeadingEditor.vue";
import UMultipleInput from "@/Components/UComponent/Form/Inputs/UMultipleInput.vue";
import UDialogPersistent from "@/Components/UComponent/Dialogs/UDialogPersistent.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import {ref, watch} from "vue";
import {useForm} from "@inertiajs/vue3";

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
    code: null,
    name: null,
    imo: null,
})

const closeDialog = ref(false)

const saveResponse = () => {
    form.post(route('vessel.store'), {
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
        label="Vessel"
        :error="error"
    >

        <!-- select -->
        <v-autocomplete
            class="nifty-autocomplete multi-input-first"
            v-model="value"
            :items="items"
            :item-title="'name'"
            variant="outlined"
            :filter-keys="['raw.name','raw.imo','raw.code']"
            hide-details
            clearable
            hide-selected
            return-object
        />

        <!-- add new-->
        <UDialogPersistent
            @save:button="saveResponse()"
            @close-dialog="reset"
            :close-dialog="closeDialog"
            save-button
            width="70%"
            button-icon="mdi mdi-plus"
            button-classes="btn btn-secondary create-input-btn"
        >
            <!-- Code -->
            <UInput
                class="pl-5 pr-5 mb-2"
                v-model="form.code"
                :error="form.errors.code"
            >
                Code
            </UInput>

            <!-- Name -->
            <UInput
                class="pl-5 pr-5 mb-2"
                v-model="form.name"
                :error="form.errors.name"
            >
                Name
            </UInput>

            <!-- Imo -->
            <UInput
                class="pl-5 pr-5"
                v-model="form.imo"
                :error="form.errors.imo"
            >
                IMO
            </UInput>
        </UDialogPersistent>
    </UMultipleInput>
</template>

<style scoped>

</style>
