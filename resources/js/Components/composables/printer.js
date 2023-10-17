import {ref} from "vue";

export default function usePrinter() {

    const doPrint = async (link) => {
        let response = await axios.get(link);

        if (response.status === 200) {
            const blob = new Blob([response.data],{ type: "application/pdf" });

            const url = window.URL.createObjectURL(blob);

            const printWindow = window.open(url);

            printWindow.onload = () => {
                printWindow.print();

            };
        }
    };

    return {
        doPrint
    }
}
