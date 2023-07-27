import {ref} from "vue";

export default function useCountries() {
    const countries = ref([]);

    const getCountries = async (country_id) => {
        let response = await axios.get('/countries');
        countries.value = response.data;
    };

    return {
        countries,
        getCountries
    }
}
