import {ref} from "vue";

export default function useCommodities() {
    const commodities = ref([]);

    const getCommodities = async () => {
        let response = await axios.get('api/commodities', );

        if (response.data){
            commodities.value = response.data;
        }
    };

    return {
        commodities,
        getCommodities,
    }
}
