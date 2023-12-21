<script setup>
import InputError from "@/Components/other/InputError.vue";

const props = defineProps({
    error: String,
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
        <div class="input-group" style="width: 100%">
            <slot/>
        </div>
    </div>
</template>

<style scoped>

</style>
