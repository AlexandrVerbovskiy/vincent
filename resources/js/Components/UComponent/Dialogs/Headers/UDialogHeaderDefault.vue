<script setup>
const emits = defineEmits([
    'on:close',
])

const props = defineProps({
    title:{
        type: String,
        default: 'Title',
    },
})
</script>

<template>
    <div class="u-dialog-header">
        <h1> {{ title }} </h1>
        <v-btn
            style="font-size: 35px"
            class="mdi mdi-close mr-4 mt-2"
            variant="text"
            @click.prevent="emits('on:close')"
        ></v-btn>
    </div>
</template>

<style scoped>

</style>
