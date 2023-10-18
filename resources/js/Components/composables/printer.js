import {ref} from "vue";

export default function usePrinter() {

    const doPrint = async (link) => {
        let response = await axios.get(link);

        if (response.status === 200) {
            let link = response.data.link;

            window.open(link, '_blank');
        }
    };

    return {
        doPrint
    }
}
