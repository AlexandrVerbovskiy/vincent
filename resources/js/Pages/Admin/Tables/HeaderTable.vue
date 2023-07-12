<script setup>
import FleshMessage from "@/Components/Notification/FleshMessage.vue";

defineProps({
    title:{
        type: String,
    }
})

</script>

<template>
    <div class="header-table">
        <h1 style="margin: 25px 0 10px 25px;text-transform: uppercase"> {{ title }} </h1>
        <div style="display: flex;">
            <slot/>
        </div>
    </div>
</template>

<style scoped>

</style>
