import {ref} from "vue";

export default function useCurrencies() {
    const currencies = ref([]);

    const getCurrencies = async () => {
        let response = await axios.get('api/currencies');

        if (response.data){
            currencies.value = response.data;
        }
    };

    return {
        currencies,
        getCurrencies,
    }
}
