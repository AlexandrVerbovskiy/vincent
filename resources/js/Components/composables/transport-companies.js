import {ref} from "vue";

export default function useTransportCompanies() {
    const companies = ref([]);

    const getTransportCompanies = async () => {
        let response = await axios.get('api/transport-companies', );

        if (response.data){
            companies.value = response.data;
        }
    };

    return {
        companies,
        getTransportCompanies,
    }
}
