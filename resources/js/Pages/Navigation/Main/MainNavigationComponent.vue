<script setup>
defineProps({
    title: {
        type: String,
    },
});
</script>

<template>
    <div class="mainnav__categoriy py-3">
        <h6 class="mainnav__caption mt-0 px-3 fw-bold" style="font-size: 17px">{{ title }}</h6>
        <ul class="mainnav__menu nav flex-column">
            <slot/>
        </ul>
    </div>
</template>

<style scoped>

</style>
