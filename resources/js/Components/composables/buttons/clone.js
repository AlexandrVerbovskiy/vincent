import {ref} from "vue";

export default function useCloneButton(headerTitle) {
    let cloneButton = ref({
        title: 'Clone',
        headerModal: `Clone ${headerTitle}`,
        icon: 'mdi mdi-content-duplicate',
    });

    return {
        cloneButton,
    }
}
