<script setup>
import ClassicEditor from '../../composables/ckeditor/heading_ckeditor.js';
import useModelValue from "@/Components/composables/modelValue.js";

const props = defineProps({
    modelValue: [String, null,undefined],
    error: String,
});

const editor = ClassicEditor;

const value = useModelValue(props)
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
