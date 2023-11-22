<script setup>
import {router} from "@inertiajs/vue3";
import {inject, ref, watch} from "vue";

const loadFromServer = inject("loadFromServer");

const props = defineProps({
    modelValue: Array,
    itemId: Number,
    formError: Boolean,
    errors: {
        type: [String, Object],
        default: '',
    },
    attachments: {
        type: [Array, null],
        default: [],
    },
})

const emits = defineEmits([
    'update:modelValue',
    'update:formError'
])

const allowedTypes = [
    'image/' // Images any type starting with 'image/'
];
const attachments = ref([]);
const validateError = ref(false);

watch(attachments, () => {
    emits('update:modelValue', attachments.value);
})

watch(validateError, () => {
    emits('update:formError', validateError.value);
})
const deleteFile = (fileName) => {

    if (confirm("Are you sure you want to Delete")) {
        router.delete(`/delete/sale-order/quality-photo/${props.itemId}`, {
            data: {
                file_name: fileName,
            },
            onSuccess: () => {
                const indexToDelete = props.attachments.findIndex(item => item === fileName);

                if (indexToDelete !== -1) {
                    props.attachments.splice(indexToDelete, 1);
                }

                loadFromServer();
            }
        });

    }
}

const rules = [
    value => {
        if (value.length && value[0].size > 15000000) {
            validateError.value = true;
            return 'Attachment should be less than 15 MB!';
        }

        if (value.length && allowedTypes.some(type => value[0].type.startsWith(type)) === false) {
            validateError.value = true;
            return 'Invalid file type';
        }

        validateError.value = false;
        return true;
    },
]
</script>

<template>
    <div>
        <label class="form-input-label"> Quality (Photos) </label>
        <v-file-input
            class="nifty-autocomplete"
            v-model="attachments"
            :rules="rules"
            accept=".zip,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,image/*"
            multiple
            variant="outlined"
            prepend-icon="mdi-camera"
            counter
            show-size
        >
            <template v-slot:selection="{ fileNames }">
                <template v-for="(fileName, index) in fileNames" :key="fileName">
                    <v-chip
                        v-if="index < 1"
                        color="blue-accent-4"
                        label
                        size="small"
                        class="me-2"
                    >
                        {{ fileName }}
                    </v-chip>

                    <span class="ml-auto" v-else-if="index === 2">
                      +{{ attachments.length - 1 }} File(s)
                    </span>
                </template>
            </template>
        </v-file-input>

        <div class="col-sm-16 d-flex">
            <div v-for="attachment in props.attachments" class="d-flex flex-row mb-2">
                <div class="ml-4">
                    <v-badge
                        color="error"
                        overlap
                    >
                        <template v-slot:badge>
                            <v-icon @click="deleteFile(attachment)">mdi-close</v-icon>
                        </template>

                        <v-img
                            :width="200"
                            aspect-ratio="4/3"
                            cover
                            :src="attachment"
                        ></v-img>
                    </v-badge>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
