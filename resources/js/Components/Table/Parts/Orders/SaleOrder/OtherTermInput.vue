<script setup>
import {ref, watch} from "vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import USnippetInput from "@/Components/UComponent/Snippets/USnippetInput.vue";
import {useForm} from "@inertiajs/vue3";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationSnippetModal from "@/Components/Table/Parts/Operation/OperationSnippetModal.vue";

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

const closeFormDialog = ref(false);

const form = useForm({
    title: null,
});

const send = () => {
    form.post(route('other.term.store'), {
        onSuccess: (response) => {
            value.value.push(response.props.data);
            props.items.push(response.props.data);
            form.reset();

            closeFormDialog.value = true;

            //
            setTimeout(function (){
                closeFormDialog.value = false;
            },1000)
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
        :close-form-dialog="closeFormDialog"
        :error="error"
        title-modal="Add other term"
        label="Other Terms"
        @save:button="send"
        @close:dialog="close"
        multiple
    >
        <OperationSnippetModal>
<!--            <UInput-->
<!--                v-model="form.title"-->
<!--                class="pl-5 pr-5"-->
<!--                :error="form.errors.title"-->
<!--            >-->
<!--                Other Term-->
<!--            </UInput>-->
        </OperationSnippetModal>
    </USnippetInput>
</template>

<style scoped>

</style>
