<script setup>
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
        default: 'mdi mdi-file-excel-box',
    },
    class: {
        type: String,
        default:'btn btn-light operation-btn mb-2'
    }
})
</script>

<template>
    <a
        :class="props.class"
        :href="path + '/' + itemId"
    >
        <slot>Export Excel</slot>
        <span :class="`${icon} operation-btn-img`"></span>
    </a>
</template>

<style scoped>

</style>
