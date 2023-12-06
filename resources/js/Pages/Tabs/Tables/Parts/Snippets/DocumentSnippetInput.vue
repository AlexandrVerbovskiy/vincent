<script setup>
import {ref, watch} from "vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import {useForm} from "@inertiajs/vue3";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    modelValue: Object,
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

const closeFormDialog = ref(false);

const form = useForm({
    name: null,
});

const send = () => {
    form.post(route('document.store'), {
        onSuccess: (response) => {
            if (value.value.length){
                value.value.push(response.props.data);
            }else {
                value.value[0] = response.props.data;
            }

            props.items.push(response.props.data);
            form.reset();

            closeFormDialog.value = true;

            //
            setTimeout(function () {
                closeFormDialog.value = false;
            }, 1000)
        }
    });
}

const close = () => {
    form.reset();
    form.errors = {};
}
</script>

<template>
    <USnippetInput
        v-model="value"
        :items="items"
        :item-title="'name'"
        :close-form-dialog="closeFormDialog"
        :error="error"
        title-modal="Add new document"
        label="Documents"
        @save:button="send"
        @close:dialog="close"
        multiple
    >
        <UInput
            v-model="form.name"
            class="pl-5 pr-5"
            :error="form.errors.name"
        >
            Name
        </UInput>
    </USnippetInput>
</template>

<style scoped>

</style>

