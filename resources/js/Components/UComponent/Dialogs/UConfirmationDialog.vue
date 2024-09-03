<script setup>
import useModelValue from "@/Components/composables/modelValue.js";

const emits = defineEmits([
    'on:skip',
    'on:confirm',
    'update:modelValue',
])

const props = defineProps({
    modelValue: Boolean,
    prependIcon: {
        type: String,
        default: 'mdi-alert-outline'
    },
    title: {
        type: String,
        default: 'Confirmation of Replacement'
    },
    text: {
        type: String,
        default: 'Do you want to replace the form based on this entity or continue without changes?'
    },
})

const dialog = useModelValue(props)

const onSkip = () => {
    dialog.value = false;
    emits('on:skip')
}

const onConfirm = () => {
    dialog.value = false;
    emits('on:confirm')
}
</script>

<template>
    <v-dialog
        v-model="dialog"
        max-width="400"
        persistent
    >
        <v-card
            :prepend-icon="prependIcon"
            :text="text"
            :title="title"
        >
            <template v-slot:actions>
                <v-spacer></v-spacer>

                <v-btn @click="onSkip">
                    Skip
                </v-btn>

                <v-btn @click="onConfirm">
                    Confirm Replacement
                </v-btn>
            </template>
        </v-card>
    </v-dialog>
</template>

<style scoped>

</style>
