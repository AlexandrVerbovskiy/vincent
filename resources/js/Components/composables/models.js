import {ref} from "vue";

export default function useModels() {
    const model = ref([]);

    const getOne = async (id, modelName) => {
        let path = `/${modelName}/show/${id}`;

        let response = await axios.get(path);
        return response.data;
    };

    return {
        model,
        getOne
    }
}
