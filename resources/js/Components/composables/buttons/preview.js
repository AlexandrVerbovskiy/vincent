import {ref} from "vue";

export default function usePreviewButton(headerTitle) {
    let previewButton = ref({
        title: 'Preview',
        headerModal: `Preview ${headerTitle}`,
        icon: 'mdi mdi-printer-eye',
    });

    return {
        previewButton,
    }
}
