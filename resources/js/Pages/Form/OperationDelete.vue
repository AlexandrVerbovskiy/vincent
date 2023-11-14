<script setup>

const props = defineProps({
    id:{
        type: Number,
        required:true,
    }
})
</script>

<template>
    <div>
        <button
            @click="console.log(id)"
        >
            1
        </button>
    </div>
</template>

<style scoped>

</style>
