import {ref} from "vue";

export default function useTypes() {
    const types = ref([]);

    const getTypes = async (expectedTypes) => {
        if (expectedTypes){
            let typesString = expectedTypes.join(',');
            let urlWithParameters = `api/types?types=${encodeURIComponent(typesString)}`;

            let response = await axios.get(urlWithParameters);

            if (response.data){
                types.value = response.data;
            }
        }
    };

    return {
        types,
        getTypes,
    }
}
