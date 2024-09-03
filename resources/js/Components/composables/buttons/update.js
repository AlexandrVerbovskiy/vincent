import {ref} from "vue";

export default function useUpdateButton(headerTitle) {
    let updateButton = ref({
        title: 'Update',
        headerModal: `Update ${headerTitle}`,
        icon: 'mdi mdi-text-box-edit-outline',
    });

    return {
        updateButton,
    }
}
