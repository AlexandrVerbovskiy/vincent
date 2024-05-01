import {getCurrentInstance, ref, watch} from 'vue';

export default function useModelValue(props) {
    const modalValue = ref(props.modelValue);

    const instance = getCurrentInstance();

    const emits = (event, ...args) => {
        if (instance && instance.emit) {
            instance.emit(event, ...args);
        }
    };

    watch(modalValue, (newValue) => {
        emits('update:modelValue', newValue);
    }, {immediate: true, deep: true});

    watch(() => props.modelValue, (newValue) => {
        modalValue.value = newValue;
    });

    return modalValue;
}
