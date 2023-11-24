<script setup>

const props = defineProps({
    icon: {
        type: String,
        default: 'mdi mdi-text-box-edit-outline',
    },
    class: {
        type: String,
        default:'btn btn-light operation-btn'
    }
});
</script>

<template>
    <button
        :class="props.class"
    >
        <slot></slot>
        <span :class="`${icon} operation-btn-img`"></span>
    </button>
</template>

<style scoped>

</style>
