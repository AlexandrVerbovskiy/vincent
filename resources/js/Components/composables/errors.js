import {ref, watch} from 'vue';

export default function useErrors(props,modalValue) {

    const errorMessage = ref(null);

    watch(modalValue, () => {
        errorMessage.value = null;
    });

    watch(() => props.error, (error) => {
        errorMessage.value = error;
    })

    return errorMessage;
}
