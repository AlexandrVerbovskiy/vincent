<script setup>

import {router} from "@inertiajs/vue3";
import {ref} from "vue";

const emits = defineEmits([
    'delete:item'
])

const props = defineProps({
    src: [String],
    index: [Number,String],
    modelId: {
        type: Number,
        required: true,
    }
});

const deleteFile = (src) => {
    if (confirm("Are you sure you want to Delete")) {
        router.delete(`/delete/sale-order/quality-photo/${props.modelId}`, {
            data: {
                file_name: src,
            },
            onSuccess: () => {
                visible.value = false;
                emits('delete:item', props.index)
            }
        });
    }
}

const visible = ref(true);
const imageLoaded = ref(false);

const  fullScreenDialog = ref(false);

const closeFullScreenImage = () => {
    fullScreenDialog.value = false;
};
</script>

<template>
    <div v-if="visible">
        <v-hover
            v-slot="{ isHovering,props}"
            open-delay="200"
        >
            <v-card
                :elevation="isHovering ? 16 : 2"
                :class="{ 'on-hover': isHovering }"
                v-bind="props"
                @click="fullScreenDialog = true"
                style="height: 250px;width: 250px"
            >
                <v-skeleton-loader
                    class="skeleton-image"
                    v-if="!imageLoaded"
                    type="image"
                    style="height: 250px"
                ></v-skeleton-loader>

                <v-img
                    class="expand-transition-end"
                    :src="src"
                    alt="Image"
                    aspect-ratio="4/3"
                    @load="imageLoaded = true"
                    cover
                >
                    <v-expand-x-transition
                        v-if="imageLoaded"
                        @click.stop
                    >
                        <button
                            v-if="isHovering"
                            class="mdi mdi-trash-can-outline expand-delete-button"
                            @click.prevent="deleteFile(src)"
                        />
                    </v-expand-x-transition>
                </v-img>

                <!-- modal for full screen image -->
                <v-dialog
                    v-model="fullScreenDialog"
                    fullscreen
                    hide-overlay
                >
                    <v-img
                        class="expand-transition-end"
                        :src="src"
                        alt="Image"
                        aspect-ratio="4/3"
                        @click="closeFullScreenImage"
                    />
                </v-dialog>
            </v-card>
        </v-hover>
    </div>
</template>

<style scoped>

</style>
