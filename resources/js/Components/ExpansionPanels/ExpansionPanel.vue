<script setup>
const props = defineProps({
    title:{
        type: String,
    },
    expandIcon:{
        type: String,
        default: 'mdi mdi-plus',
    },
    collapseIcon:{
        type: String,
        default: 'mdi-minus',
    }
})
</script>

<template>
    <v-expansion-panels>
        <v-expansion-panel>
            <v-expansion-panel-title
                :expand-icon="expandIcon"
                :collapse-icon="collapseIcon"
            >
                {{ title }}
            </v-expansion-panel-title>
            <v-expansion-panel-text>
                <slot></slot>
            </v-expansion-panel-text>
        </v-expansion-panel>
    </v-expansion-panels>
</template>

<style scoped>

</style>
