<script setup>

import {router} from "@inertiajs/vue3";
import {ref} from "vue";

const emits = defineEmits([
    'delete:item'
])

const props = defineProps({
    src: [String],
    index: Number,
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
            >
                <v-img
                    class="expand-transition-end"
                    max-width="200"
                    max-height="200"
                    width="200"
                    height="200"
                    :src="src"
                    :lazy-src="src"
                    aspect-ratio="4/3"
                    cover
                >
                    <v-expand-x-transition>
                        <button
                            v-if="isHovering"
                            class="mdi mdi-trash-can-outline"
                            style="width: 40px;height: 40px;background-color: #d4ecf0;border-radius: 5px"
                            @click.prevent="deleteFile(src)"
                        />
                    </v-expand-x-transition>
                </v-img>
            </v-card>
        </v-hover>
    </div>
</template>

<style scoped>

</style>
