<script setup>
import {ref} from "vue";

const props = defineProps({
    attachments: {
        type: Object,
        required: true,
    },
});

const dialog = ref(false);

const getFileName = (path) => {
    let urlParts = path.split("/");

    return urlParts[urlParts.length - 1];
}

const prepareAttachmentLink = (path) => {
    let fileName = path.substring(path.lastIndexOf("/") + 1);

    let pathWithoutFile = path.substring(0, path.lastIndexOf("/"));

    let pathSegments = pathWithoutFile.split("/");

    let id = pathSegments[pathSegments.length - 1];

    let model = pathSegments[pathSegments.length - 2];

    return `download/file?model=${model}&id=${id}&file_name=${fileName}`;
}
</script>

<template>
    <div class="text-center">
        <v-dialog
            v-model="dialog"
            width="40%"
        >
            <template v-slot:activator="{ props }">
                <button
                    v-bind="props"
                    style="font-size: 22px;"
                    class="mdi mdi-file-multiple hover-item"
                ></button>
            </template>

            <v-card class="p-2">
                <v-card-title> Attachments </v-card-title>
                <v-card-text>
                    <div class="col-sm-16 d-flex flex-column">
                        <div v-for="attachment in props.attachments" class="d-flex flex-row mb-2">
                            <a :href="prepareAttachmentLink(attachment.path)">
                                {{ getFileName(attachment.path) }} </a>
                        </div>
                    </div>
                </v-card-text>
                <v-card-actions
                    class="info-modal-footer"
                >
                    <button type="button" @click="dialog = false" class="btn btn-primary">Close</button>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>

<style scoped>

</style>
