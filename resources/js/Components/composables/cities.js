import {ref} from "vue";

export default function useCities() {
    const cities = ref([]);

    const getCitiesByCountry = async (country_id) => {
        let response = await axios.get('api/cities/', {params: {country_id: country_id}});

        if (response.data){
            cities.value = response.data;
        }
    };

    return {
        cities,
        getCitiesByCountry
    }
}
