<script setup>
import {inject, onMounted, ref, watch} from "vue";
import UAttachmentImage from "@/Components/UComponent/Attachments/UAttachmentImage.vue";

const loadFromServer = inject("loadFromServer");

const props = defineProps({
    modelValue: [Array, Object],
    itemId: Number,
    formError: Boolean,
    errors: {
        type: [String, Object],
        default: '',
    },
    attachments: {
        type: [Array, Object, null],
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
];

const deleteAttachment = (index) => {
    if (typeof props.attachments === "object"){
        if(typeof props.attachments.length !== 'undefined'){
            props.attachments.splice(index, 1);
        }else {
            delete props.attachments[index]
        }
    }
}
</script>

<template>
    <div>
        <label class="form-input-label"> Quality (Photos) </label>
        <v-file-input
            class="nifty-autocomplete col-sm-12 mb-3"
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

        <div class="d-flex" style="justify-content: flex-start;flex-wrap: wrap;">
            <div
                v-for="(attachment, index) in props.attachments"
                class="flex-row mb-2 pl-2"
            >
                <UAttachmentImage
                    @delete:item="deleteAttachment"
                    :index="index"
                    :model-id="props.itemId"
                    :src="attachment"
                />
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
