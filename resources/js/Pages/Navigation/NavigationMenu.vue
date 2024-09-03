<script setup>
import MainNavigationComponent from "@/Pages/Navigation/Main/MainNavigationComponent.vue";

defineProps({
    title: {
        type: String,
        required: true,
    }
})
</script>

<template>
    <div class="mainnav__categoriy pt-3">
        <MainNavigationComponent :title="title">
            <slot/>
        </MainNavigationComponent>
    </div>
</template>

<style scoped>

</style>
