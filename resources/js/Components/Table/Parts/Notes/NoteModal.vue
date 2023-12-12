<script setup>
import {ref} from "vue";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";

const props = defineProps({
    note: {
        type: Object,
    },
    attachments: Object,
});

const dialog = ref(false);

const prepareLink = (rawLink) => {
    let fileName = rawLink.substring(rawLink.lastIndexOf("/") + 1);
    let pathWithoutFile = rawLink.substring(0, rawLink.lastIndexOf("/"));
    let pathSegments = pathWithoutFile.split("/");
    let id = pathSegments[pathSegments.length - 1];
    let model = pathSegments[pathSegments.length - 2];
    return `download/file?model=${model}&id=${id}&file_name=${fileName}`;
}

const getFileName = (path) => {
    let urlParts = path.split("/");

    return urlParts[urlParts.length - 1];
}
</script>

<template>
    <div class="text-center">
        <v-dialog
            v-model="dialog"
            width="40%"
        >
            <template v-slot:activator="{ props }">
                <OperationButton
                    v-bind="props"
                    icon="mdi mdi-note-text-outline"
                >
                    <slot></slot>
                </OperationButton>
            </template>

            <v-card class="p-2">
                <v-card-title> Internal Note</v-card-title>
                <v-card-text>
                    <div class="d-inline-flex row g-3" style="width: 100%">
                        <div class="col-sm-4">
                            <label class="form-input-label">Company number</label>
                            <input
                                :value="props.note.company_number"
                                type="text" class="form-control"
                                readonly
                            >
                        </div>
                        <div class="col-sm-4">
                            <label class="form-input-label">Taxation number</label>
                            <input
                                :value="props.note.taxation_number"
                                type="text" class="form-control"
                                readonly
                            >
                        </div>
                        <div class="col-sm-4">
                            <label class="form-input-label">Authority number</label>
                            <input
                                :value="props.note.authority_number"
                                type="text" class="form-control"
                                readonly
                            >
                        </div>

                        <div class="col-sm-16 min-h-50">
                            <label class="form-input-label">Other Note</label>
                            <textarea
                                :value="props.note.other_note"
                                maxlength="10000"
                                type="text"
                                class="form-control min-h-180 h-180"
                                style="min-height: 180px"
                                readonly
                            ></textarea>
                        </div>

                        <div class="col-sm-16">
                            <div v-for="attachment in props.attachments" class="d-flex flex-row">
                                <a :href="prepareLink(attachment.path)">
                                    {{ getFileName(attachment.path) }} </a>
                            </div>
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
