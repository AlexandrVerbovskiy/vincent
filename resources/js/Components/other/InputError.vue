<script setup>
defineProps({
    message: {
        type: String,
    },
});
</script>

<template>
    <div v-show="message">
        <p style="margin-bottom: 0px" class="text-sm text-red-600">
            {{ message }}
        </p>
    </div>
</template>
