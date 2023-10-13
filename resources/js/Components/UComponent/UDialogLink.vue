<script setup>
import {ref, watch} from "vue";

const emit = defineEmits();

const props = defineProps({
    title:{
      type: String,
      required: true,
    },
    closeDialog: Boolean,
})

const dialog = ref(false);

const close = () => {
    emit('closeDialog');
    dialog.value = false
}

watch(() => props.closeDialog, (value) => {
    if (value) {
        dialog.value = false
    }
})

const handleButtonClick = () => {
    emit("openDialog");
}
</script>

<template>
    <v-dialog
        v-model="dialog"
        width="1000px"
    >
        <template v-slot:activator="{ props }">
            <button
                class="button-link"
                v-bind="props"
                @click="handleButtonClick"
            >
                {{ title }}
            </button>
        </template>

        <v-card
            min-height="500"
        >
            <slot></slot>
        </v-card>
    </v-dialog>
</template>

<style scoped>

</style>
