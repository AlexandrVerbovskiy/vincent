import {ref} from "vue";
import useIcons from "@/Components/composables/icons.js";
const { icons } = useIcons();

export default function useCreateButton(headerTitle, icon) {
    let createButton = ref({
        title: `Create ${headerTitle}`,
        headerModal: `Create ${headerTitle}`,
        icon: icons.value[icon],
    });

    return {
        createButton,
    }
}
