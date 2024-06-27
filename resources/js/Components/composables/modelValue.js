import {getCurrentInstance, ref, watch} from 'vue';

export default function useModelValue(props, template = null) {

    const modalValue = ref();

    if (Array.isArray(template)) {
        const result = {};

        template.forEach(key => {
            if (key && typeof key === 'string') {
                result[key] = props.modelValue[key] || null;
            }
        });

        modalValue.value = result;
    }else {
        modalValue.value = props.modelValue
    }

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
