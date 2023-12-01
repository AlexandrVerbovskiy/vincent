<script setup>
import {ref, watch} from "vue";

const emits = defineEmits([
    'closeDialog',
    'openDialog',
    'save:button'
]);

const props = defineProps({
    buttonTitle: {
        type: String,
    },
    buttonIcon: {
        type: String,
        default: 'demo-psi-add fs-5',
    },
    buttonClasses: {
        type: String,
        default: 'btn btn-primary hstack gap-2 align-self-center header-buttons',
    },
    closeDialog: Boolean,
    saveButton: {
        type: Boolean,
        default: false,
    },
    width: {
        type: String,
        default: '50%',
    },
})

const dialog = ref(false);

const close = () => {
    emits('closeDialog');
    dialog.value = false
}

watch(() => props.closeDialog, (value) => {
    if (value) {
        dialog.value = false
    }
})

const handleButtonClick = () => {
    emits("openDialog");
}
</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        :width="width"
    >
        <template v-slot:activator="{ props }">
            <button
                v-bind="props"
                style="height: 36px"
                :class="buttonClasses"
                @click.prevent="handleButtonClick"
            >
                <i :class="buttonIcon"></i>
                {{ buttonTitle }}
            </button>
        </template>

        <v-card>
            <div class="modal-create-user">
                <h1> {{ buttonTitle }}</h1>
                <v-btn
                    style="font-size: 35px"
                    class="mdi mdi-close"
                    variant="text"
                    @click="close"
                ></v-btn>
            </div>
            <slot></slot>

            <v-card-actions v-if="saveButton">
                <button
                    class="btn btn-primary btn-lg ml-auto mr-3"
                    @click.prevent="emits('save:button',true)"
                >Save
                </button>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<style scoped>

</style>
