<script setup>
defineProps({
    title:{
        type: String,
    }
})

</script>

<template>
    <div class="header-table" style="width: 100%">
        <h1 style=" margin: 15px 0 10px 25px;text-transform: uppercase;width: 30%"> {{ title }} </h1>
        <div style="display: flex;width: 70%;margin-right: 17px">
            <slot/>
        </div>
    </div>
</template>

<style scoped>

</style>
