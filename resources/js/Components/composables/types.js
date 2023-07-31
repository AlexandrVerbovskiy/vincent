import {ref} from "vue";

export default function useTypes() {
    const types = ref([]);

    const getTypes = async () => {
        let response = await axios.get('/types');

        if (response.data){
            types.value = response.data;
        }
    };

    return {
        types,
        getTypes,
    }
}
