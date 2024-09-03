<script setup>

const variables = defineProps({
    icon: {
        type: String,
        default: 'mdi mdi-text-box-edit-outline',
    },
    class: {
        type: String,
        default:'btn btn-light operation-btn mb-2'
    },
    disabled:{
        type:Boolean,
        default: false,
    },
    tooltip:{
        type:String,
        default: 'Some Tooltip',
    },
});
</script>

<template>
    <v-tooltip
        v-if="disabled"
        location="start"
        :disabled="!disabled"
    >
        <template v-slot:activator="{ props }">
            <div v-bind="props">
                <button
                    @click.prevent
                    :class="variables.class"
                    :disabled="disabled"
                >
                    <slot></slot>
                    <span :class="`${icon} operation-btn-img`"></span>
                </button>
            </div>
        </template>
        <span>{{ tooltip }}</span>
    </v-tooltip>

    <button
        @click.prevent
        v-else
        :class="variables.class"
        :disabled="disabled"
    >
        <slot></slot>
        <span :class="`${icon} operation-btn-img`"></span>
    </button>
</template>

<style scoped>

</style>
