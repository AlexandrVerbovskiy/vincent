<script setup>
import {ref, watch} from "vue";
import ClassicEditor from '../../composables/ckeditor/heading_ckeditor.js';
import UInput from "@/Components/UComponent/Form/UInput.vue";

const emits = defineEmits([
    'update:modelValue',
    'update:data',
]);

const props = defineProps({
    modelValue: String,
    error: String,
});

const editor = ClassicEditor;

const value = ref('');

watch(() => props.modelValue, (newValue) => {
    value.value = newValue;
},{immediate:true});

watch(value, () => {
    emits('update:modelValue',value.value)
}, {deep: true})
</script>

<template>
    <div>
        <div class="form-input-label">
            <slot></slot>
        </div>
        <ckeditor :editor="editor" v-model="value"></ckeditor>
    </div>
</template>

<style scoped>

</style>
