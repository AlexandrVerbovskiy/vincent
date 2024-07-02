<script setup>

const props = defineProps({
    openOnHover: {
        type: Boolean,
        default: true,
    },
    location:{
        type: String,
        default: 'start',
    }
});
</script>

<template>
    <div>
        <v-menu
            :open-on-hover="openOnHover"
            :location="location"
        >
            <template v-slot:activator="{ props }">
                <slot name="activator" :props="props">
                    <span
                        style="font-size: 24px;"
                        class="mdi mdi-dots-vertical hover-item"
                        v-bind="props"
                    ></span>
                </slot>
            </template>

            <v-list>
                <v-list-item>
                    <div class="operation-item-container">
                        <slot></slot>
                    </div>
                </v-list-item>
            </v-list>
        </v-menu>
    </div>
</template>

<style scoped>

</style>
