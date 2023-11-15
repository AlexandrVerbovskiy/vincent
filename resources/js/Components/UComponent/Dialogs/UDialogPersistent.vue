<script setup>
import {ref, watch} from "vue";

const emit = defineEmits();

const props = defineProps({
    buttonTitle:{
      type: String,
      default: 'title',
    },
    buttonIcon:{
        type: String,
        default: 'demo-psi-add fs-5',
    },
    buttonClasses:{
        type: String,
        default: 'btn btn-primary hstack gap-2 align-self-center header-buttons',
    },
    closeDialog: Boolean,
})

const dialog = ref(false);

const close = () => {
    emit('closeDialog');
    dialog.value = false
}

watch(() => props.closeDialog, (value) => {
    if (value){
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
        persistent
        width="1000px"
    >
        <template v-slot:activator="{ props }">
            <button
                v-bind="props"
                style="height: 36px"
                :class="buttonClasses"
                @click="handleButtonClick"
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
        </v-card>
    </v-dialog>
</template>

<style scoped>

</style>
