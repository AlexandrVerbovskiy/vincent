<script setup>

const props = defineProps({
    type: {
        type: String,
        default: 'warning',
    },
    variant: {
        type: String,
        default: 'tonal',
    },
    fontSize:{
        type: Number,
        default: 14,
    }
});
</script>

<template>
    <v-alert :type="type" :variant="variant" :style="{ fontSize: fontSize + 'px' }">
        <slot></slot>
    </v-alert>
</template>

<style scoped>

</style>
