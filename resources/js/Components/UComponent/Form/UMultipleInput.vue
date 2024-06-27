<script setup>

const props = defineProps({
    label: {
        type: String,
        default: 'Label',
    }
});

</script>

<template>
    <div>
        <label class="form-input-label">
            {{ label }}
        </label>
        <div class="d-flex" style="width: 100%">
            <slot/>
        </div>
    </div>
</template>

<style scoped>

</style>
