import {ref} from "vue";

export default function useModels() {
    const models = ref({});

    const getModels = async (params) => {
        let path = `/api/models?names=${params.join(',')}`;

        let response = await axios.get(path);

        if (response.data) {
            models.value = response.data;
        }
    };

    return {
        models,
        getModels,
    }
}
