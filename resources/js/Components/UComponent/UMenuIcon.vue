<script setup>

const props = defineProps({
    icon: {
        type: String,
        required: true,
    },
})
</script>

<template>
    <div class="text-center">
        <v-menu
            location="start"
            :close-on-content-click="false"
        >
            <template v-slot:activator="{ props }">
                <span
                    :class="icon"
                    v-bind="props"
                ></span>
            </template>

            <v-list>
                <v-list-item>
                    <slot></slot>
                </v-list-item>
            </v-list>
        </v-menu>
    </div>
</template>

<style scoped>

</style>
