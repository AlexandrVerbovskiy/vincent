<script setup>
import usePrinter from "@/Components/composables/printer.js";

const {doPrint} = usePrinter();

const props = defineProps({
    itemId: {
        type: Number,
        required: true,
    },
    path: {
        type: String,
        required: true,
    },
    icon: {
        type: String,
        default: 'mdi mdi-file-pdf-box',
    },
    class: {
        type: String,
        default:'btn btn-light operation-btn mb-2'
    }
})
</script>

<template>
    <button
        :class="props.class"
        @click="doPrint(path + '/' + itemId)"
    >
        <slot>Export PDF</slot>
        <span :class="`${icon} operation-btn-img`"></span>
    </button>
</template>

<style scoped>

</style>
