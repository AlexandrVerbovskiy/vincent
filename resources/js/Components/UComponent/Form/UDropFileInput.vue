<script setup>
import {ref, watch} from 'vue';

const emits = defineEmits([
    'on:load',
])

const props = defineProps({
    error: {
        type: [String, undefined],
    }
})

const fileInput = ref(null);
const isDragover = ref(false);
const file = ref(null);

const onClick = () => {
    if (!file.value) {
        fileInput.value.click();
    }
};

const onDragOver = () => {
    if (!file.value) {
        isDragover.value = true;
    }
};

const onDragLeave = () => {
    isDragover.value = false;
};

const onDrop = (event) => {
    isDragover.value = false;
    file.value = event.dataTransfer.files[0];
};

const getFileType = () => {
    if (file.value.type.startsWith('application/pdf')) {
        return 'PDF';
    }

    return 'FILE';
}

const deleteFile = () => {
    file.value = null;
}

watch(file, () => {
    emits('on:load', file.value)
})
</script>

<template>
    <div class="w-full d-flex justify-center align-center flex-column">
        <div
            class="dropzone"
            @click="onClick"
            @dragover.prevent="onDragOver"
            @dragleave="onDragLeave"
            @drop.prevent="onDrop"
            :class="{ dragover: isDragover, renderError: error }"
        >
            <p
                style="min-width: 100%"
                v-if="!file"
            >
                Drag and drop a file here or click to select a file
            </p>
            <v-file-input
                v-model="file"
                ref="fileInput"
                prepend-icon=""
                accept="application/pdf"
                hide-details
                hide-input
                hide-spin-buttons
            />
            <div v-if="file" class="file-preview">
                <div class="file-icon">{{ getFileType() }}</div>
                <span class="filename">{{ file.name }}</span>
                <button @click.stop="deleteFile" class="btn btn-outline-danger mt-2">Remove</button>
            </div>
        </div>

        <div v-if="error" class="mt-4" style="color: red"> {{ error }}</div>
    </div>

</template>

<style>
.renderError{
    border: 2px dashed red !important;
}

.dropzone {
    width: 50%;
    height: 200px;
    border: 2px dashed #cccccc;
    border-radius: 10px;
    background-color: #ffffff;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    cursor: pointer;
    transition: background-color 0.3s, border-color 0.3s;
}

.dropzone p {
    margin: 0;
    color: #888888;
}

.dropzone input[type="file"] {
    display: none;
}

.dropzone.dragover {
    background-color: #f9f9f9;
    border-color: #3b82f6;
}

.dropzone.dragover p {
    color: #3b82f6;
}

.file-preview {
    display: flex;
    width: 100%;
    flex-direction: column;
    align-content: center;
    align-items: center;
}

.file-icon {
    width: 100px;
    height: 100px;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #eee;
    border-radius: 5px;
    font-size: 24px;
    color: #555;
    border: 1px solid #ccc;
}

.filename {
    display: block;
    margin-top: 5px;
    font-size: 12px;
    color: #555555;
}

.delete-button {
    margin-top: 5px;
    font-size: 12px;
    color: #ff0000;
    border: none;
    background: none;
    cursor: pointer;
}
</style>
