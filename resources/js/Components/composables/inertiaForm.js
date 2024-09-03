import {useForm} from "@inertiajs/vue3";

export default function useInertiaForm() {

    const isCreateBaseOn = (props, renderItem) => {
        let createFrom = props.createFrom;

        if (createFrom) {
            renderItem[`${createFrom}_id`] = props.item.id;
        }

        return renderItem;
    }

    const switchItem = (props, item) => {
        let renderItem;

        if (!props.item && !item) {
            return false;
        }

        if (props.item) {
            renderItem = props.item
        }

        if (item) {
            renderItem = item
        }

        return renderItem;
    }

    const prepare = (item, props, form, onPrepare) => {
        let renderItem = switchItem(props, item);
        renderItem = isCreateBaseOn(props, renderItem);
        return onPrepare(renderItem);
    }

    const get = (form) => {
        return useForm(form);
    }

    return {
        prepare,
        get,
    }
}
