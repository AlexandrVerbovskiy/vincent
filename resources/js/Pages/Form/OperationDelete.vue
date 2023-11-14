<script setup>

defineProps({
    id:{
        type: Number,
        required:true,
    }
})
</script>

<template>
    <button
        @click="console.log(id)"
    >
        1
    </button>
</template>

<style scoped>

</style>
