<script setup>
import usePrinter from "@/Components/composables/printer.js";

const {doPrint} = usePrinter();

defineProps({
    itemId: {
        type: Number,
        required: true,
    },
    path: {
        type: String,
        required: true,
    }
})
</script>

<template>
    <div
        @click="doPrint(path + '/' + itemId)"
        style="font-size: 24px"
        class="mdi mdi-file-download-outline hover-item">
    </div>
</template>

<style scoped>

</style>
