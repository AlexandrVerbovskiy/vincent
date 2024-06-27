import {inject, ref} from "vue";

export default function useForms(props,form) {
    const loadFromServer = inject("loadFromServer");
    const routes = inject('routes');

    const dialog = ref(false);
    const loading = ref(true);

    const submit = () => {
        switch (props.action) {
            case 'create':
                return post();
            case 'update':
                return put();
        }
    }

    const post = () => {
        form.post(route(routes.store), {
            onSuccess: () => {
                form.reset();
                dialog.value = false;
                loadFromServer();
            }
        });
    };

    const put = () => {
        form.post(route(routes.update, {id: props.item.id}), {
            onSuccess: () => {
                dialog.value = false;
                loadFromServer();
            }
        });
    };

    const close = () => {
        form.errors = {};
        form.reset();
        dialog.value = false;
        loading.value = true;
    }

    return {
        dialog,
        close,
        submit,
        loading,
    }
}
