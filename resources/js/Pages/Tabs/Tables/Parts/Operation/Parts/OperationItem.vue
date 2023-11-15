<script setup>

defineProps({
    title:{
        type: String,
        required: true,
        default: 'Title',
    }
})
</script>

<template>
    <div class="operation-item">
        <div style="margin-right: 11px;">{{ title }}</div>
        <slot></slot>
    </div>
</template>

<style scoped>

</style>
